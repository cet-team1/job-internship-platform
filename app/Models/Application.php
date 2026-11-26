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
            if ($this->db->inTransaction()) {
                try {
                    $this->db->rollBack();
                } catch (PDOException) {
                    // The original error is the one to report; the server
                    // rolls back an unfinished transaction when its
                    // connection ends.
                }
            }

            // The only UNIQUE key a new application can hit is (job_id, student_id).
            if ($error instanceof PDOException && ($error->errorInfo[1] ?? null) === self::DUPLICATE_KEY) {
                return null;
            }

            throw $error;
        }

        return $applicationId;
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
}
