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
}
