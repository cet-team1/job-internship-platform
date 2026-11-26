<?php
/**
 * Student profiles: the students table (FR1, FR4).
 */
class Student extends Model
{
    /**
     * The empty profile of a new student account (FR1, Registration); the
     * student fills it in later (FR4). Called by User::create() inside its
     * transaction.
     *
     * @return int the new student_id
     */
    public function create(int $userId): int
    {
        $statement = $this->db->prepare('INSERT INTO students (user_id) VALUES (?)');
        $statement->execute([$userId]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * The student_id of a user's profile, for ownership checks (Section 9.6).
     */
    public function findIdByUserId(int $userId): ?int
    {
        $statement = $this->db->prepare('SELECT student_id FROM students WHERE user_id = ?');
        $statement->execute([$userId]);
        $studentId = $statement->fetchColumn();

        return $studentId === false ? null : (int) $studentId;
    }
}
