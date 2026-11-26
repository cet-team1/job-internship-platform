<?php
/**
 * User accounts: the users table (S1-BE-7).
 */
class User extends Model
{
    public const ROLE_ADMIN = 'admin';
    public const ROLE_COMPANY = 'company';
    public const ROLE_STUDENT = 'student';

    /**
     * How every password is hashed (Section 9.2): registration, an admin
     * creating a user, and an admin setting a new password all call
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
     * @param string $email already lowercase (Validator)
     */
    public function emailExists(string $email): bool
    {
        $statement = $this->db->prepare('SELECT 1 FROM users WHERE email = ?');
        $statement->execute([$email]);

        return $statement->fetchColumn() !== false;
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
     * Without password_hash, which only the login needs.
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
     * The account for a login attempt (FR2), the only query that reads
     * password_hash. Emails are stored lowercase (Field rules).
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
}
