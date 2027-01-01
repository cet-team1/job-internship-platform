<?php
/**
 * User accounts: the users table (S1-BE-7).
 */
class User extends Model
{
    public const ROLE_ADMIN = 'admin';
    public const ROLE_COMPANY = 'company';
    public const ROLE_STUDENT = 'student';

    /** Every role, in the order the admin's lists and choices show them. */
    public const ROLES = [self::ROLE_STUDENT, self::ROLE_COMPANY, self::ROLE_ADMIN];

    /**
     * How every password is hashed (Section 9.2): registration, an admin
     * creating a user, an admin setting a new password and a password
     * recovery all call
     * password_hash($password, User::PASSWORD_ALGO, User::PASSWORD_OPTIONS).
     *
     * Both are fixed rather than left to PHP. bcrypt is what the 72-byte limit
     * of the D-Q13 policy is about. The default cost is 10 on PHP 8.2 and 12
     * from PHP 8.4, and every hash must cost the same as Auth::DUMMY_HASH, or
     * the login time would tell which emails have an account.
     */
    public const PASSWORD_ALGO = PASSWORD_BCRYPT;
    public const PASSWORD_OPTIONS = ['cost' => 12];

    /** MySQL and MariaDB error code of a duplicate UNIQUE key. */
    private const DUPLICATE_KEY = 1062;

    /** MySQL and MariaDB error code of a row that a foreign key still uses. */
    private const ROW_REFERENCED = 1451;

    /**
     * Creates an account and its profile in one transaction (FR1,
     * Registration, Admin users): a student gets an empty students row, a
     * company a companies row, an admin no profile. The values are already
     * validated by the controller.
     *
     * @param string                                    $email   already lowercase (Validator)
     * @param array{company_name: string, city: string}|array{} $profile
     *     required for a company: its registration fields; ignored for a
     *     student or an admin
     * @return int|null the new user_id, or null if the email is already in
     *                  use, even when two requests race
     * @throws LogicException for a company without company_name or city
     */
    public function create(
        string $role,
        string $fullName,
        string $email,
        ?string $phone,
        string $password,
        array $profile = []
    ): ?int {
        // Checked before anything is written: a caller's mistake, not user input.
        if ($role === self::ROLE_COMPANY
            && (!is_string($profile['company_name'] ?? null) || !is_string($profile['city'] ?? null))) {
            throw new LogicException('A company account needs company_name and city in $profile.');
        }

        // Hashed before the transaction: bcrypt is slow on purpose, and the
        // transaction should hold its locks as briefly as possible.
        $passwordHash = password_hash($password, self::PASSWORD_ALGO, self::PASSWORD_OPTIONS);

        $this->db->beginTransaction();

        try {
            $statement = $this->db->prepare(
                'INSERT INTO users (full_name, email, password_hash, role, phone)
                 VALUES (?, ?, ?, ?, ?)'
            );
            $statement->execute([$fullName, $email, $passwordHash, $role, $phone]);
            $userId = (int) $this->db->lastInsertId();

            match ($role) {
                self::ROLE_STUDENT => (new Student())->create($userId),
                self::ROLE_COMPANY => (new Company())->create($userId, $profile['company_name'], $profile['city']),
                self::ROLE_ADMIN   => null,
            };

            $this->db->commit();
        } catch (Throwable $error) {
            if ($this->db->inTransaction()) {
                try {
                    $this->db->rollBack();
                } catch (PDOException) {
                    // E.g. the connection is lost. The original error is the
                    // one to report, and the server rolls back an unfinished
                    // transaction itself when its connection ends.
                }
            }

            // A new account's only UNIQUE value that can already exist is
            // its email.
            if ($error instanceof PDOException && ($error->errorInfo[1] ?? null) === self::DUPLICATE_KEY) {
                return null;
            }

            throw $error;
        }

        return $userId;
    }

    /**
     * Whether an account uses this email, so the form can say so next to the
     * other field errors (FR1). create() still catches a duplicate.
     *
     * @param string   $email         already lowercase (Validator)
     * @param int|null $exceptUserId  the account being edited, whose own
     *                                email doesn't count (Manage Users)
     */
    public function emailExists(string $email, ?int $exceptUserId = null): bool
    {
        $statement = $this->db->prepare('SELECT 1 FROM users WHERE email = ? AND user_id <> ?');
        $statement->execute([$email, $exceptUserId ?? 0]);

        return $statement->fetchColumn() !== false;
    }

    /**
     * Manage Users (FR3): every account, or those of one role, newest first.
     * A company account also carries its company_name.
     *
     * @param string|null $role  one of ROLES, checked by the controller; null = all
     * @param mixed       $page  the raw ?page= value
     * @return array{items: list<array<string, mixed>>, pagination: Pagination}
     */
    public function paginateAll(?string $role, mixed $page): array
    {
        $where = $role === null ? '' : 'WHERE u.role = ?';
        $filter = $role === null ? [] : [$role];

        $count = $this->db->prepare("SELECT COUNT(*) FROM users u $where");
        $count->execute($filter);
        $pagination = new Pagination((int) $count->fetchColumn(), $page);

        $statement = $this->db->prepare(
            "SELECT u.user_id, u.full_name, u.email, u.role, u.is_active, u.created_at, c.company_name
             FROM users u
             LEFT JOIN companies c ON c.user_id = u.user_id
             $where
             ORDER BY u.user_id DESC
             LIMIT ? OFFSET ?"
        );

        $position = 1;
        foreach ($filter as $value) {
            $statement->bindValue($position++, $value);
        }
        $statement->bindValue($position++, $pagination->limit(), PDO::PARAM_INT);
        $statement->bindValue($position, $pagination->offset(), PDO::PARAM_INT);
        $statement->execute();

        return ['items' => $statement->fetchAll(), 'pagination' => $pagination];
    }

    /**
     * The Admin dashboard's user counts (FR12, Admin dashboard): the accounts
     * of each role, admins included, and how many of all of them are
     * Suspended. One query, so the numbers always add up.
     *
     * @return array{student: int, company: int, admin: int, suspended: int}
     */
    public function countAll(): array
    {
        $statement = $this->db->query(
            'SELECT role, COUNT(*) AS total, SUM(is_active = 0) AS suspended FROM users GROUP BY role'
        );

        $counts = array_fill_keys(self::ROLES, 0) + ['suspended' => 0];
        foreach ($statement->fetchAll() as $row) {
            $counts[$row['role']] = (int) $row['total'];
            $counts['suspended'] += (int) $row['suspended'];
        }

        return $counts;
    }

    /**
     * The admin's edit of an account (FR3, Passwords). The values are already
     * validated by the controller; the role never changes (Admin users). With
     * a new email or password, an open recovery link stops working in the
     * same transaction (Recovery links).
     *
     * @param string      $email    already lowercase (Validator)
     * @param string|null $password a new password (D-Q13), or null to keep the current one
     * @return bool false if another account uses the email, even when two
     *              requests race
     */
    public function updateAccount(int $userId, string $fullName, string $email, ?string $phone, ?string $password): bool
    {
        $columns = 'full_name = ?, email = ?, phone = ?';
        $values = [$fullName, $email, $phone];

        // Hashed before the transaction, as in create().
        if ($password !== null) {
            $columns .= ', password_hash = ?';
            $values[] = password_hash($password, self::PASSWORD_ALGO, self::PASSWORD_OPTIONS);
        }

        $values[] = $userId;

        try {
            $this->inTransaction(function () use ($userId, $email, $password, $columns, $values): void {
                $current = $this->lock($userId);
                $this->db->prepare("UPDATE users SET $columns WHERE user_id = ?")->execute($values);

                if ($password !== null || ($current['email'] ?? null) !== $email) {
                    (new PasswordRecovery())->deleteForUser($userId);
                }
            });
        } catch (PDOException $error) {
            if (($error->errorInfo[1] ?? null) === self::DUPLICATE_KEY) {
                return false;
            }

            throw $error;
        }

        return true;
    }

    /**
     * Suspends or activates an account (D-Q5, D-Q5b). A second suspend or
     * activate changes nothing. The controller has already refused the
     * admin's own account; suspending another admin is refused here when no
     * other active admin would be left (lock-out rule). Suspending also ends
     * an open recovery link, so activating doesn't bring it back (Recovery
     * links).
     *
     * @return bool false only when that refusal happened
     */
    public function setActive(int $userId, bool $active): bool
    {
        return $this->inTransaction(function () use ($userId, $active): bool {
            if (!$active && $this->roleOf($userId) === self::ROLE_ADMIN && !$this->otherActiveAdminExists($userId)) {
                return false;
            }

            $statement = $this->db->prepare('UPDATE users SET is_active = ? WHERE user_id = ?');
            $statement->execute([$active ? 1 : 0, $userId]);

            // The UPDATE has locked the account. lock() before the admin check
            // would let two admins who suspend each other block one another.
            if (!$active) {
                (new PasswordRecovery())->deleteForUser($userId);
            }

            return true;
        });
    }

    /**
     * Deletes an account and, through CASCADE, its profile, unused CVs and
     * Saved Jobs (Section 6). The controller has already checked the D-Q8
     * rules (Application::existsForStudent(), Post::existsForCompany()) and
     * refused the admin's own account.
     *
     * @return array{cvs: list<string>, logo: ?string}|null the stored names of
     *     the files to delete after this returns (File cleanup), or null when
     *     nothing was deleted: an unknown ID, an application or post added
     *     since the controller's check, or the last active admin
     */
    public function delete(int $userId): ?array
    {
        try {
            return $this->inTransaction(function () use ($userId): ?array {
                $role = $this->roleOf($userId);
                $files = ['cvs' => [], 'logo' => null];

                if ($role === null || ($role === self::ROLE_ADMIN && !$this->otherActiveAdminExists($userId))) {
                    return null;
                }

                // Each locks the profile row that Cv and Company lock before
                // they add a file, so no file is added after it was listed.
                if ($role === self::ROLE_STUDENT) {
                    $this->db->prepare('SELECT student_id FROM students WHERE user_id = ? FOR UPDATE')->execute([$userId]);

                    $statement = $this->db->prepare(
                        'SELECT cv.stored_name
                         FROM cvs cv
                         JOIN students s ON s.student_id = cv.student_id
                         WHERE s.user_id = ?'
                    );
                    $statement->execute([$userId]);
                    $files['cvs'] = $statement->fetchAll(PDO::FETCH_COLUMN);
                } elseif ($role === self::ROLE_COMPANY) {
                    $statement = $this->db->prepare('SELECT logo_path FROM companies WHERE user_id = ? FOR UPDATE');
                    $statement->execute([$userId]);
                    $files['logo'] = $statement->fetchColumn() ?: null;
                }

                $statement = $this->db->prepare('DELETE FROM users WHERE user_id = ?');
                $statement->execute([$userId]);

                return $statement->rowCount() === 1 ? $files : null;
            });
        } catch (PDOException $error) {
            // applications.student_id and jobs.company_id are RESTRICT (D-Q8).
            if (($error->errorInfo[1] ?? null) === self::ROW_REFERENCED) {
                return null;
            }

            throw $error;
        }
    }

    /**
     * The name and phone a user edits on their own profile (FR4). The values
     * are already validated by the controller.
     */
    public function updateContact(int $userId, string $fullName, ?string $phone): void
    {
        $statement = $this->db->prepare('UPDATE users SET full_name = ?, phone = ? WHERE user_id = ?');
        $statement->execute([$fullName, $phone, $userId]);
    }

    /**
     * Saves the new password of a recovery (S1-BE-14), inside the
     * transaction of PasswordRecovery::complete().
     *
     * @param string $passwordHash made with PASSWORD_ALGO and PASSWORD_OPTIONS
     */
    public function updatePasswordHash(int $userId, string $passwordHash): void
    {
        $statement = $this->db->prepare('UPDATE users SET password_hash = ? WHERE user_id = ?');
        $statement->execute([$passwordHash, $userId]);
    }

    /**
     * Locks an account until the caller's transaction ends. Whoever changes
     * an account's recovery link locks the account first, always by its ID,
     * with this or, in setActive(), with its UPDATE: so changes of one link
     * wait for each other, even while it has no row to lock, and two of them
     * never block each other.
     *
     * @return array{full_name: string, email: string, is_active: int}|null
     */
    public function lock(int $userId): ?array
    {
        $statement = $this->db->prepare('SELECT full_name, email, is_active FROM users WHERE user_id = ? FOR UPDATE');
        $statement->execute([$userId]);

        return $statement->fetch() ?: null;
    }

    /**
     * Without password_hash, which only the login and the session need.
     *
     * @return array<string, mixed>|null
     */
    public function findById(int $userId): ?array
    {
        $statement = $this->db->prepare(
            'SELECT user_id, full_name, email, role, phone, is_active, created_at
             FROM users
             WHERE user_id = ?'
        );
        $statement->execute([$userId]);

        return $statement->fetch() ?: null;
    }

    /**
     * The account of a session: findById() and password_hash, which Auth
     * checks and drops again (Password sessions).
     *
     * @return array<string, mixed>|null
     */
    public function findForSession(int $userId): ?array
    {
        $statement = $this->db->prepare(
            'SELECT user_id, full_name, email, role, phone, is_active, created_at, password_hash
             FROM users
             WHERE user_id = ?'
        );
        $statement->execute([$userId]);

        return $statement->fetch() ?: null;
    }

    /** @param string $email already lowercase (Validator) */
    public function findIdByEmail(string $email): ?int
    {
        $statement = $this->db->prepare('SELECT user_id FROM users WHERE email = ?');
        $statement->execute([$email]);
        $userId = $statement->fetchColumn();

        return $userId === false ? null : (int) $userId;
    }

    /**
     * The account for a login attempt (FR2). Emails are stored lowercase
     * (Field rules).
     *
     * @return array{user_id: int, password_hash: string, is_active: int}|null
     */
    public function findForLogin(string $email): ?array
    {
        $statement = $this->db->prepare(
            'SELECT user_id, password_hash, is_active
             FROM users
             WHERE email = ?'
        );
        $statement->execute([$email]);

        return $statement->fetch() ?: null;
    }

    /** The account's role, or null for an unknown ID. Roles never change. */
    private function roleOf(int $userId): ?string
    {
        $statement = $this->db->prepare('SELECT role FROM users WHERE user_id = ?');
        $statement->execute([$userId]);

        return $statement->fetchColumn() ?: null;
    }

    /**
     * Whether an active admin other than $userId exists (lock-out rule). The
     * active admins stay locked until the transaction ends: if two admins
     * suspend each other at the same moment, the second waits, then sees the
     * first change and is refused, so an active admin is always left.
     */
    private function otherActiveAdminExists(int $userId): bool
    {
        $statement = $this->db->prepare(
            'SELECT user_id FROM users WHERE role = ? AND is_active = 1 ORDER BY user_id FOR UPDATE'
        );
        $statement->execute([self::ROLE_ADMIN]);

        foreach ($statement->fetchAll(PDO::FETCH_COLUMN) as $adminId) {
            if ((int) $adminId !== $userId) {
                return true;
            }
        }

        return false;
    }
}
