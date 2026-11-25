<?php
/**
 * User accounts: the users table (S1-BE-7).
 */
class User extends Model
{
    public const ROLE_ADMIN = 'admin';
    public const ROLE_COMPANY = 'company';
    public const ROLE_STUDENT = 'student';

    /**
     * Without password_hash, which only the login needs.
     *
     * @return array<string, mixed>|null
     */
    public function findById(int $userId): ?array
    {
        $statement = $this->db->prepare(
            'SELECT user_id, full_name, email, role, phone, is_active, created_at
             FROM users
             WHERE user_id = ?'
        );
        $statement->execute([$userId]);

        return $statement->fetch() ?: null;
    }

    /**
     * The account for a login attempt (FR2), the only query that reads
     * password_hash. Emails are stored lowercase (Field rules).
     *
     * @return array{user_id: int, password_hash: string, is_active: int}|null
     */
    public function findForLogin(string $email): ?array
    {
        $statement = $this->db->prepare(
            'SELECT user_id, password_hash, is_active
             FROM users
             WHERE email = ?'
        );
        $statement->execute([$email]);

        return $statement->fetch() ?: null;
    }
}
