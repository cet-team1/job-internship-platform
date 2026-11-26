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
     * The student's own profile fields (FR4). The name and phone are in the
     * users row, which Auth::user() already holds.
     *
     * @return array{university: ?string, major: ?string, skills: ?string, bio: ?string}|null
     */
    public function findById(int $studentId): ?array
    {
        $statement = $this->db->prepare(
            'SELECT university, major, skills, bio FROM students WHERE student_id = ?'
        );
        $statement->execute([$studentId]);

        return $statement->fetch() ?: null;
    }

    /**
     * Saves the profile form (FR4): the name and phone in users, the rest in
     * students, in one transaction so the form is saved whole or not at all.
     * The values are already validated by the controller; an empty optional
     * field is null.
     *
     * @param array{full_name: string, phone: ?string, university: ?string, major: ?string, skills: ?string, bio: ?string} $values
     */
    public function updateProfile(int $studentId, int $userId, array $values): void
    {
        $this->db->beginTransaction();

        try {
            (new User())->updateContact($userId, $values['full_name'], $values['phone']);

            $statement = $this->db->prepare(
                'UPDATE students SET university = ?, major = ?, skills = ?, bio = ? WHERE student_id = ?'
            );
            $statement->execute([$values['university'], $values['major'], $values['skills'], $values['bio'], $studentId]);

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

            throw $error;
        }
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
