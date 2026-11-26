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
     * How every password is hashed (Section 9.2): registration, an admin
     * creating a user, and an admin setting a new password all call
     * password_hash($password, User::PASSWORD_ALGO, User::PASSWORD_OPTIONS).
     *
     * Both are fixed rather than left to PHP. bcrypt is what the 72-byte limit
     * of the D-Q13 policy is about. The default cost is 10 on PHP 8.2 and 12
     * from PHP 8.4, and every hash must cost the same as Auth::DUMMY_HASH, or
     * the login time would tell which emails have an account.
     */
    public const PASSWORD_ALGO = PASSWORD_BCRYPT;
    public const PASSWORD_OPTIONS = ['cost' => 12];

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
