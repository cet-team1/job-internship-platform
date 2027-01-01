<?php
/**
 * Base class for every model in app/Models (S1-AR-2).
 *
 * Models hold all SQL. Every query that includes a value uses a prepared
 * statement on $this->db (S1-SEC-2, Section 9.1).
 */
abstract class Model
{
    /** The shared connection from Database::getConnection(). */
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Runs $work in a transaction: commits its result, or rolls back and
     * rethrows.
     *
     * @template T
     * @param callable(): T $work
     * @return T
     */
    protected function inTransaction(callable $work): mixed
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
