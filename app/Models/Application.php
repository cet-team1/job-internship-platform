<?php
/**
 * Applications: the applications and application_status_history tables
 * (FR8, FR9). No other model writes either table, so the two never drift
 * apart (Section 6 rule 4). The methods are listed in Section 16; each is
 * written with the feature that uses it.
 */
class Application extends Model
{
    public const STATUS_SUBMITTED = 'submitted';
    public const STATUS_UNDER_REVIEW = 'under_review';
    public const STATUS_INTERVIEW = 'interview';
    public const STATUS_ACCEPTED = 'accepted';
    public const STATUS_REJECTED = 'rejected';
    public const STATUSES = [
        self::STATUS_SUBMITTED,
        self::STATUS_UNDER_REVIEW,
        self::STATUS_INTERVIEW,
        self::STATUS_ACCEPTED,
        self::STATUS_REJECTED,
    ];

    /** MySQL and MariaDB error code of a duplicate UNIQUE key. */
    private const DUPLICATE_KEY = 1062;

    /**
     * A student applies to a post (FR8): the application with status
     * Submitted and the first Timeline row NULL -> Submitted, by the student,
     * in one transaction (D-Q7). The controller has checked that the post is
     * not Closed and that the CV is the student's.
     *
     * @param string|null $coverLetter null or empty for none (D-Q22)
     * @return int|null the new application_id, or null if the student already
     *                  applied to the post, even when two requests race
     */
    public function create(int $jobId, int $studentId, int $cvId, ?string $coverLetter): ?int
    {
        $this->db->beginTransaction();

        try {
            $statement = $this->db->prepare(
                'INSERT INTO applications (job_id, student_id, cv_id, cover_letter, status)
                 VALUES (?, ?, ?, ?, ?)'
            );
            $statement->execute([$jobId, $studentId, $cvId, $coverLetter === '' ? null : $coverLetter, self::STATUS_SUBMITTED]);
            $applicationId = (int) $this->db->lastInsertId();

            // changed_by is the student's user ID, read here so the signature
            // stays as Section 16 lists it.
            $statement = $this->db->prepare(
                'INSERT INTO application_status_history (application_id, old_status, new_status, changed_by)
                 SELECT ?, NULL, ?, user_id FROM students WHERE student_id = ?'
            );
            $statement->execute([$applicationId, self::STATUS_SUBMITTED, $studentId]);

            $this->db->commit();
        } catch (Throwable $error) {
            $this->rollBackQuietly();

            // The only UNIQUE key a new application can hit is (job_id, student_id).
            if ($error instanceof PDOException && ($error->errorInfo[1] ?? null) === self::DUPLICATE_KEY) {
                return null;
            }

            throw $error;
        }

        return $applicationId;
    }

    /**
     * A company or the admin sets an application's status (FR9, D-Q6): any
     * status at any time, whatever state the post is in. The status and its
     * Timeline row are written in one transaction (Section 6 rule 4); the
     * row is locked first, so two changes run one after the other. The
     * controller has checked the status and who may change it.
     *
     * @param int $changedBy the users.user_id of the company user or admin
     * @return string|null the old status, or null when nothing changed: the
     *                     same status again (no Timeline row, no email) or an
     *                     unknown ID
     */
    public function changeStatus(int $applicationId, string $newStatus, int $changedBy): ?string
    {
        $this->db->beginTransaction();

        try {
            $statement = $this->db->prepare('SELECT status FROM applications WHERE application_id = ? FOR UPDATE');
            $statement->execute([$applicationId]);
            $oldStatus = $statement->fetchColumn();

            if ($oldStatus === false || $oldStatus === $newStatus) {
                $this->db->commit();
                return null;
            }

            $statement = $this->db->prepare('UPDATE applications SET status = ? WHERE application_id = ?');
            $statement->execute([$newStatus, $applicationId]);

            $statement = $this->db->prepare(
                'INSERT INTO application_status_history (application_id, old_status, new_status, changed_by)
                 VALUES (?, ?, ?, ?)'
            );
            $statement->execute([$applicationId, $oldStatus, $newStatus, $changedBy]);

            $this->db->commit();
        } catch (Throwable $error) {
            $this->rollBackQuietly();
            throw $error;
        }

        return $oldStatus;
    }

    /**
     * One application with its post, company and student (Section 16): for
     * the ownership checks, the pages and the emails. The company's address
     * is company_email, the student's is email.
     *
     * @return array<string, mixed>|null null for an unknown ID
     */
    public function findById(int $applicationId): ?array
    {
        $statement = $this->db->prepare(
            'SELECT a.application_id, a.status, a.applied_at, a.cover_letter, a.cv_id, cv.file_name,
                    j.job_id, j.title, j.type, j.deadline, ' . Post::closedSql('j', 'cu') . ' AS post_closed,
                    c.company_id, c.company_name, cu.email AS company_email,
                    s.student_id, su.full_name, su.email, su.phone, s.university, s.major, s.skills, s.bio
             FROM applications a
             JOIN cvs cv ON cv.cv_id = a.cv_id
             JOIN jobs j ON j.job_id = a.job_id
             JOIN companies c ON c.company_id = j.company_id
             JOIN users cu ON cu.user_id = c.user_id
             JOIN students s ON s.student_id = a.student_id
             JOIN users su ON su.user_id = s.user_id
             WHERE a.application_id = ?'
        );
        $statement->execute([$applicationId]);

        return $statement->fetch() ?: null;
    }

    /**
     * The Timeline of one application (FR9): every status change, oldest
     * first. Only the student sees it; changed_by is kept for the record but
     * not shown.
     *
     * @return list<array{old_status: string|null, new_status: string, changed_at: string}>
     */
    public function timeline(int $applicationId): array
    {
        $statement = $this->db->prepare(
            'SELECT old_status, new_status, changed_at
             FROM application_status_history
             WHERE application_id = ?
             ORDER BY changed_at, history_id'
        );
        $statement->execute([$applicationId]);

        return $statement->fetchAll();
    }

    /**
     * My Applications (FR9): the student's applications, newest first.
     * post_closed marks a Closed or Expired post (D-Q27).
     *
     * @param mixed $page the raw ?page= value
     * @return array{items: list<array<string, mixed>>, pagination: Pagination}
     */
    public function paginateForStudent(int $studentId, mixed $page): array
    {
        $count = $this->db->prepare('SELECT COUNT(*) FROM applications WHERE student_id = ?');
        $count->execute([$studentId]);
        $pagination = new Pagination((int) $count->fetchColumn(), $page);

        $statement = $this->db->prepare(self::studentListSql() . ' LIMIT ? OFFSET ?');
        $statement->bindValue(1, $studentId, PDO::PARAM_INT);
        $statement->bindValue(2, $pagination->limit(), PDO::PARAM_INT);
        $statement->bindValue(3, $pagination->offset(), PDO::PARAM_INT);
        $statement->execute();

        return ['items' => $statement->fetchAll(), 'pagination' => $pagination];
    }

    /**
     * The Student dashboard's latest applications: the same rows as
     * paginateForStudent(), at most $limit of them.
     *
     * @return list<array<string, mixed>>
     */
    public function latestForStudent(int $studentId, int $limit): array
    {
        $statement = $this->db->prepare(self::studentListSql() . ' LIMIT ?');
        $statement->bindValue(1, $studentId, PDO::PARAM_INT);
        $statement->bindValue(2, $limit, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }

    /**
     * The number of applications per status, always all five keys: of one
     * student, of one company's posts, or of everything (the dashboards).
     *
     * @return array<string, int> status => count, in the order of STATUSES
     */
    public function countByStatus(?int $studentId = null, ?int $companyId = null): array
    {
        if ($studentId !== null && $companyId !== null) {
            throw new InvalidArgumentException('Pass a student ID or a company ID, not both.');
        }

        $sql = 'SELECT a.status, COUNT(*) AS total FROM applications a';
        $params = [];

        if ($studentId !== null) {
            $sql .= ' WHERE a.student_id = ?';
            $params[] = $studentId;
        } elseif ($companyId !== null) {
            $sql .= ' JOIN jobs j ON j.job_id = a.job_id WHERE j.company_id = ?';
            $params[] = $companyId;
        }

        $statement = $this->db->prepare($sql . ' GROUP BY a.status');
        $statement->execute($params);

        $counts = array_fill_keys(self::STATUSES, 0);
        foreach ($statement->fetchAll() as $row) {
            $counts[$row['status']] = (int) $row['total'];
        }

        return $counts;
    }

    /**
     * Whether the student already applied to the post: Post details shows
     * that instead of Apply (#11).
     */
    public function hasApplied(int $jobId, int $studentId): bool
    {
        $statement = $this->db->prepare('SELECT 1 FROM applications WHERE job_id = ? AND student_id = ?');
        $statement->execute([$jobId, $studentId]);

        return $statement->fetchColumn() !== false;
    }

    /**
     * Whether a post has applications, so it can't be deleted and is closed
     * instead (D-Q8).
     */
    public function existsForPost(int $jobId): bool
    {
        $statement = $this->db->prepare('SELECT 1 FROM applications WHERE job_id = ? LIMIT 1');
        $statement->execute([$jobId]);

        return $statement->fetchColumn() !== false;
    }

    /**
     * Whether a student has applied to anything, so the account can't be
     * deleted; it is suspended instead (D-Q8, FR3).
     */
    public function existsForStudent(int $studentId): bool
    {
        $statement = $this->db->prepare('SELECT 1 FROM applications WHERE student_id = ? LIMIT 1');
        $statement->execute([$studentId]);

        return $statement->fetchColumn() !== false;
    }

    /**
     * Whether an application uses a CV, so it can't be deleted (D-Q8, FR5).
     */
    public function isCvUsed(int $cvId): bool
    {
        $statement = $this->db->prepare('SELECT 1 FROM applications WHERE cv_id = ? LIMIT 1');
        $statement->execute([$cvId]);

        return $statement->fetchColumn() !== false;
    }

    /**
     * Whether a company received an application with this CV on one of its
     * posts, so it may download the CV (D-Q16).
     */
    public function companyReceivedCv(int $companyId, int $cvId): bool
    {
        $statement = $this->db->prepare(
            'SELECT 1
             FROM applications a
             JOIN jobs j ON j.job_id = a.job_id
             WHERE a.cv_id = ? AND j.company_id = ?
             LIMIT 1'
        );
        $statement->execute([$cvId, $companyId]);

        return $statement->fetchColumn() !== false;
    }

    /**
     * View Applicants (FR9, D-Q21): the applications to one company's posts,
     * or to one of them, newest first. The controller has checked that the
     * post is the company's; the query filters by both IDs anyway.
     *
     * @param mixed $page the raw ?page= value
     * @return array{items: list<array<string, mixed>>, pagination: Pagination}
     */
    public function paginateForCompany(int $companyId, ?int $jobId, mixed $page): array
    {
        $where = 'WHERE j.company_id = ?' . ($jobId === null ? '' : ' AND j.job_id = ?');
        $params = $jobId === null ? [$companyId] : [$companyId, $jobId];

        $count = $this->db->prepare("SELECT COUNT(*) FROM applications a JOIN jobs j ON j.job_id = a.job_id $where");
        $count->execute($params);
        $pagination = new Pagination((int) $count->fetchColumn(), $page);

        $statement = $this->db->prepare(self::companyListSql($where) . ' LIMIT ? OFFSET ?');
        $position = 1;
        foreach ($params as $value) {
            $statement->bindValue($position++, $value, PDO::PARAM_INT);
        }
        $statement->bindValue($position++, $pagination->limit(), PDO::PARAM_INT);
        $statement->bindValue($position, $pagination->offset(), PDO::PARAM_INT);
        $statement->execute();

        return ['items' => $statement->fetchAll(), 'pagination' => $pagination];
    }

    /**
     * The Company dashboard's latest applicants: the same rows as
     * paginateForCompany() without a post filter, at most $limit of them.
     *
     * @return list<array<string, mixed>>
     */
    public function latestForCompany(int $companyId, int $limit): array
    {
        $statement = $this->db->prepare(self::companyListSql('WHERE j.company_id = ?') . ' LIMIT ?');
        $statement->bindValue(1, $companyId, PDO::PARAM_INT);
        $statement->bindValue(2, $limit, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }

    /**
     * Manage Applications (FR12, D-Q20): every application, newest first,
     * with its post, company and student. post_closed marks a Closed post
     * (D-Q27).
     *
     * @param mixed $page the raw ?page= value
     * @return array{items: list<array<string, mixed>>, pagination: Pagination}
     */
    public function paginateAll(mixed $page): array
    {
        $count = $this->db->query('SELECT COUNT(*) FROM applications');
        $pagination = new Pagination((int) $count->fetchColumn(), $page);

        $statement = $this->db->prepare(
            'SELECT a.application_id, a.status, a.applied_at, j.job_id, j.title, c.company_name,
                    ' . Post::closedSql('j', 'cu') . ' AS post_closed, su.full_name
             FROM applications a
             JOIN jobs j ON j.job_id = a.job_id
             JOIN companies c ON c.company_id = j.company_id
             JOIN users cu ON cu.user_id = c.user_id
             JOIN students s ON s.student_id = a.student_id
             JOIN users su ON su.user_id = s.user_id
             ORDER BY a.applied_at DESC, a.application_id DESC
             LIMIT ? OFFSET ?'
        );
        $statement->bindValue(1, $pagination->limit(), PDO::PARAM_INT);
        $statement->bindValue(2, $pagination->offset(), PDO::PARAM_INT);
        $statement->execute();

        return ['items' => $statement->fetchAll(), 'pagination' => $pagination];
    }

    /**
     * Deletes an application (D-Q20): the admin only. Its Timeline rows go
     * with it (CASCADE, Section 6); the post and the CV it used can then be
     * deleted if nothing else uses them.
     *
     * @return bool true if a row was deleted
     */
    public function delete(int $applicationId): bool
    {
        $statement = $this->db->prepare('DELETE FROM applications WHERE application_id = ?');
        $statement->execute([$applicationId]);

        return $statement->rowCount() === 1;
    }

    /**
     * Rolls back an open transaction after an error. The original error is
     * the one to report, so a failing rollback is ignored; the server rolls
     * back an unfinished transaction when its connection ends.
     */
    private function rollBackQuietly(): void
    {
        if ($this->db->inTransaction()) {
            try {
                $this->db->rollBack();
            } catch (PDOException) {
                // See above.
            }
        }
    }

    /**
     * Applications to a company's posts with the post and the student, newest
     * first (Section 16 Order); post_closed marks a Closed post (D-Q27). The
     * caller gives the WHERE part, whose values are bound, and adds LIMIT.
     */
    private static function companyListSql(string $where): string
    {
        return 'SELECT a.application_id, a.status, a.applied_at, j.job_id, j.title,
                       ' . Post::closedSql('j', 'cu') . " AS post_closed, su.full_name, su.email
                FROM applications a
                JOIN jobs j ON j.job_id = a.job_id
                JOIN companies c ON c.company_id = j.company_id
                JOIN users cu ON cu.user_id = c.user_id
                JOIN students s ON s.student_id = a.student_id
                JOIN users su ON su.user_id = s.user_id
                $where
                ORDER BY a.applied_at DESC, a.application_id DESC";
    }

    /**
     * One student's applications with their post and company, newest first
     * (Section 16 Order); the caller adds LIMIT. Its one parameter is the
     * student_id.
     */
    private static function studentListSql(): string
    {
        return 'SELECT a.application_id, a.status, a.applied_at, j.job_id, j.title, j.type, c.company_name,
                       ' . Post::closedSql('j', 'cu') . ' AS post_closed
                FROM applications a
                JOIN jobs j ON j.job_id = a.job_id
                JOIN companies c ON c.company_id = j.company_id
                JOIN users cu ON cu.user_id = c.user_id
                WHERE a.student_id = ?
                ORDER BY a.applied_at DESC, a.application_id DESC';
    }
}
