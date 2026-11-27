<?php
/**
 * A student's CV files: the cvs table (FR5). The files themselves are kept by
 * Upload in storage/cvs/, outside the web path (Section 9.7).
 *
 * Each student has at most one Default CV (D-Q18). Every method that changes
 * it first locks the student's row, so two requests of the same student run
 * one after the other and never leave two defaults or none.
 */
class Cv extends Model
{
    /** MySQL and MariaDB error code of a row that a foreign key still uses. */
    private const ROW_IS_REFERENCED = 1451;

    /**
     * The student's CVs for Profile & CV Management, newest first.
     *
     * @param mixed $page the raw ?page= value
     * @return array{items: list<array{cv_id: int, file_name: string, uploaded_at: string, is_default: int}>, pagination: Pagination}
     */
    public function paginateForStudent(int $studentId, mixed $page): array
    {
        $count = $this->db->prepare('SELECT COUNT(*) FROM cvs WHERE student_id = ?');
        $count->execute([$studentId]);
        $pagination = new Pagination((int) $count->fetchColumn(), $page);

        $statement = $this->db->prepare(
            'SELECT cv_id, file_name, uploaded_at, is_default
             FROM cvs
             WHERE student_id = ?
             ORDER BY uploaded_at DESC, cv_id DESC
             LIMIT ? OFFSET ?'
        );
        $statement->bindValue(1, $studentId, PDO::PARAM_INT);
        $statement->bindValue(2, $pagination->limit(), PDO::PARAM_INT);
        $statement->bindValue(3, $pagination->offset(), PDO::PARAM_INT);
        $statement->execute();

        return ['items' => $statement->fetchAll(), 'pagination' => $pagination];
    }

    /**
     * All of the student's CVs for the apply form's choice, newest first
     * (FR8). The Default CV is the one pre-selected (D-Q18).
     *
     * @return list<array{cv_id: int, file_name: string, is_default: int}>
     */
    public function allForStudent(int $studentId): array
    {
        $statement = $this->db->prepare(
            'SELECT cv_id, file_name, is_default
             FROM cvs
             WHERE student_id = ?
             ORDER BY uploaded_at DESC, cv_id DESC'
        );
        $statement->execute([$studentId]);

        return $statement->fetchAll();
    }

    /**
     * One CV, for the ownership checks (Section 9.6, D-Q16) and the download.
     *
     * @return array{cv_id: int, student_id: int, file_name: string, stored_name: string, is_default: int}|null
     */
    public function findById(int $cvId): ?array
    {
        $statement = $this->db->prepare(
            'SELECT cv_id, student_id, file_name, stored_name, is_default FROM cvs WHERE cv_id = ?'
        );
        $statement->execute([$cvId]);

        return $statement->fetch() ?: null;
    }

    /**
     * Adds an uploaded CV. The student's first CV becomes the Default CV
     * (D-Q18).
     *
     * @param string $fileName   the original name, display only
     * @param string $storedName the random name from Upload::store()
     * @return int the new cv_id
     */
    public function create(int $studentId, string $fileName, string $storedName): int
    {
        return $this->inTransaction(function () use ($studentId, $fileName, $storedName): int {
            $this->lockStudent($studentId);

            $hasDefault = $this->db->prepare('SELECT 1 FROM cvs WHERE student_id = ? AND is_default = 1');
            $hasDefault->execute([$studentId]);
            $isDefault = $hasDefault->fetchColumn() === false ? 1 : 0;

            $statement = $this->db->prepare(
                'INSERT INTO cvs (student_id, file_name, stored_name, is_default) VALUES (?, ?, ?, ?)'
            );
            $statement->execute([$studentId, $fileName, $storedName, $isDefault]);

            return (int) $this->db->lastInsertId();
        });
    }

    /**
     * Makes one of the student's CVs the Default CV and clears the old one,
     * in one transaction (D-Q18). The controller has checked the owner.
     */
    public function setDefault(int $studentId, int $cvId): void
    {
        $this->inTransaction(function () use ($studentId, $cvId): void {
            $this->lockStudent($studentId);

            // One statement, so there is never a moment with two defaults.
            $statement = $this->db->prepare(
                'UPDATE cvs SET is_default = CASE WHEN cv_id = ? THEN 1 ELSE 0 END WHERE student_id = ?'
            );
            $statement->execute([$cvId, $studentId]);
        });
    }

    /**
     * Deletes an unused CV row. If it was the Default CV, the most recent
     * remaining CV becomes the default in the same transaction (D-Q18). The
     * caller deletes the file afterwards (File cleanup).
     *
     * @return string|null the stored_name of the deleted file, or null if
     *                     nothing was deleted: an unknown ID, or a CV that an
     *                     application uses (D-Q8), also when the application
     *                     was made after the controller's check
     */
    public function delete(int $studentId, int $cvId): ?string
    {
        try {
            return $this->inTransaction(function () use ($studentId, $cvId): ?string {
                $this->lockStudent($studentId);

                $cv = $this->findById($cvId);

                if ($cv === null || (int) $cv['student_id'] !== $studentId) {
                    return null;
                }

                $statement = $this->db->prepare('DELETE FROM cvs WHERE cv_id = ?');
                $statement->execute([$cvId]);

                if ((int) $cv['is_default'] === 1) {
                    $statement = $this->db->prepare(
                        'UPDATE cvs SET is_default = 1
                         WHERE student_id = ?
                         ORDER BY uploaded_at DESC, cv_id DESC
                         LIMIT 1'
                    );
                    $statement->execute([$studentId]);
                }

                return $cv['stored_name'];
            });
        } catch (PDOException $error) {
            // applications.cv_id is RESTRICT (D-Q8).
            if (($error->errorInfo[1] ?? null) === self::ROW_IS_REFERENCED) {
                return null;
            }

            throw $error;
        }
    }

    /**
     * Locks the student's row until the transaction ends, so the CV changes
     * of one student never overlap.
     */
    private function lockStudent(int $studentId): void
    {
        $statement = $this->db->prepare('SELECT student_id FROM students WHERE student_id = ? FOR UPDATE');
        $statement->execute([$studentId]);
    }

    /**
     * Runs $work in a transaction: commits its result, or rolls back and
     * rethrows.
     *
     * @template T
     * @param callable(): T $work
     * @return T
     */
    private function inTransaction(callable $work): mixed
    {
        $this->db->beginTransaction();

        try {
            $result = $work();
            $this->db->commit();

            return $result;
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
}
