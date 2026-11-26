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
