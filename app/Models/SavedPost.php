<?php
/**
 * Saved Jobs (FR10): the saved_jobs table. A student saves a post to come
 * back to it later; each post is saved once per student (D-Q19).
 *
 * The controller has checked the post (unknown, or Closed for save()); the
 * model trusts its arguments (Saved Jobs).
 */
class SavedPost extends Model
{
    /**
     * Saves a post. Saving it again changes nothing, also when two requests
     * race: the UNIQUE (student_id, job_id) key keeps one row and its date.
     */
    public function save(int $studentId, int $jobId): void
    {
        $statement = $this->db->prepare(
            'INSERT INTO saved_jobs (student_id, job_id) VALUES (?, ?)
             ON DUPLICATE KEY UPDATE saved_id = saved_id'
        );
        $statement->execute([$studentId, $jobId]);
    }

    /** Removes a saved post, Closed or not; nothing happens if it wasn't saved. */
    public function unsave(int $studentId, int $jobId): void
    {
        $statement = $this->db->prepare('DELETE FROM saved_jobs WHERE student_id = ? AND job_id = ?');
        $statement->execute([$studentId, $jobId]);
    }

    /** Post details: whether to show Save or Unsave. */
    public function isSaved(int $studentId, int $jobId): bool
    {
        $statement = $this->db->prepare('SELECT 1 FROM saved_jobs WHERE student_id = ? AND job_id = ?');
        $statement->execute([$studentId, $jobId]);

        return $statement->fetchColumn() !== false;
    }

    /** The Student dashboard's Saved Jobs count, Closed posts included. */
    public function countForStudent(int $studentId): int
    {
        $statement = $this->db->prepare('SELECT COUNT(*) FROM saved_jobs WHERE student_id = ?');
        $statement->execute([$studentId]);

        return (int) $statement->fetchColumn();
    }

    /**
     * The Saved Jobs page: the student's saved posts, Closed ones too, marked
     * by post_closed (D-Q27); newest saved first.
     *
     * @param mixed $page the raw ?page= value
     * @return array{items: list<array<string, mixed>>, pagination: Pagination}
     */
    public function paginateForStudent(int $studentId, mixed $page): array
    {
        $pagination = new Pagination($this->countForStudent($studentId), $page);

        $statement = $this->db->prepare(
            'SELECT j.job_id, j.title, j.type, j.location, j.deadline, c.company_name,
                    cat.name AS category_name, cat.name_ar AS category_name_ar,
                    ' . Post::closedSql('j', 'cu') . ' AS post_closed, s.saved_at
             FROM saved_jobs s
             JOIN jobs j ON j.job_id = s.job_id
             JOIN companies c ON c.company_id = j.company_id
             JOIN users cu ON cu.user_id = c.user_id
             JOIN categories cat ON cat.category_id = j.category_id
             WHERE s.student_id = ?
             ORDER BY s.saved_at DESC, s.saved_id DESC
             LIMIT ? OFFSET ?'
        );
        $statement->bindValue(1, $studentId, PDO::PARAM_INT);
        $statement->bindValue(2, $pagination->limit(), PDO::PARAM_INT);
        $statement->bindValue(3, $pagination->offset(), PDO::PARAM_INT);
        $statement->execute();

        return ['items' => $statement->fetchAll(), 'pagination' => $pagination];
    }
}
