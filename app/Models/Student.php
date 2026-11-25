<?php
/**
 * Student profiles: the students table (FR1, FR4).
 */
class Student extends Model
{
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
