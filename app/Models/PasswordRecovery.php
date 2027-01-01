<?php
/**
 * The open recovery link of an account (S1-BE-14): the password_recoveries
 * table. One row per user, so a newer link replaces the older one.
 *
 * The token is only in the email; the table holds its hash, so whoever reads
 * the database can't use a link. The token is long and random, so a fast hash
 * is enough, and the row can be found by it.
 */
class PasswordRecovery extends Model
{
    /** How long a link works, counted from requested_at. */
    public const LINK_MINUTES = 60;

    /**
     * An account gets a new link at the earliest this long after the one
     * still open. Once that one is used or ended, its row is gone and the
     * next request isn't held back.
     */
    private const WAIT_MINUTES = 2;

    /**
     * Opens a new link for the account that uses this email. Nothing happens
     * for an unknown email, a Suspended account or a request that came too
     * soon, which leaves the earlier link working.
     *
     * @param string $email already lowercase (Validator)
     * @return array{email: string, full_name: string, token: string}|null
     *     whom to send the link to, or null when nothing is sent
     */
    public function request(string $email): ?array
    {
        $users = new User();
        $userId = $users->findIdByEmail($email);

        if ($userId === null) {
            return null;
        }

        return $this->inTransaction(function () use ($users, $userId): ?array {
            $user = $users->lock($userId);

            if ($user === null || (int) $user['is_active'] !== 1 || $this->wasJustRequested($userId)) {
                return null;
            }

            $token = bin2hex(random_bytes(32));
            $tokenHash = self::hash($token);

            $statement = $this->db->prepare(
                'INSERT INTO password_recoveries (user_id, token_hash, requested_at) VALUES (?, ?, NOW())
                 ON DUPLICATE KEY UPDATE token_hash = ?, requested_at = NOW()'
            );
            $statement->execute([$userId, $tokenHash, $tokenHash]);

            return ['email' => $user['email'], 'full_name' => $user['full_name'], 'token' => $token];
        });
    }

    /**
     * Whether the link works now: not used, replaced or expired, and its
     * account is not Suspended.
     */
    public function isUsable(string $token): bool
    {
        return $this->findUserId($token) !== null;
    }

    /**
     * Saves the new password and uses up the link, in one transaction. The
     * password is already validated by the controller (D-Q13).
     *
     * @return bool false if the link doesn't work (any more): of two forms
     *              sent at once with one link, only the first succeeds
     */
    public function complete(string $token, string $password): bool
    {
        $userId = $this->findUserId($token);

        if ($userId === null) {
            return false;
        }

        // Hashed before the transaction, as in User::create().
        $passwordHash = password_hash($password, User::PASSWORD_ALGO, User::PASSWORD_OPTIONS);

        return $this->inTransaction(function () use ($userId, $token, $passwordHash): bool {
            $users = new User();

            // Under the lock everything is checked again.
            if ((int) ($users->lock($userId)['is_active'] ?? 0) !== 1) {
                return false;
            }

            $statement = $this->db->prepare(
                'DELETE FROM password_recoveries
                 WHERE user_id = ? AND token_hash = ? AND requested_at > NOW() - INTERVAL ? MINUTE'
            );
            $statement->execute([$userId, self::hash($token), self::LINK_MINUTES]);

            if ($statement->rowCount() !== 1) {
                return false;
            }

            $users->updatePasswordHash($userId, $passwordHash);

            return true;
        });
    }

    /**
     * Ends an open link, inside the transaction of User::updateAccount() or
     * User::setActive(), which has locked the account.
     */
    public function deleteForUser(int $userId): void
    {
        $statement = $this->db->prepare('DELETE FROM password_recoveries WHERE user_id = ?');
        $statement->execute([$userId]);
    }

    /** The user of a link that works now, or null. */
    private function findUserId(string $token): ?int
    {
        $statement = $this->db->prepare(
            'SELECT r.user_id
             FROM password_recoveries r
             JOIN users u ON u.user_id = r.user_id
             WHERE r.token_hash = ? AND r.requested_at > NOW() - INTERVAL ? MINUTE AND u.is_active = 1'
        );
        $statement->execute([self::hash($token), self::LINK_MINUTES]);
        $userId = $statement->fetchColumn();

        return $userId === false ? null : (int) $userId;
    }

    /** Whether the account got a link less than WAIT_MINUTES ago. */
    private function wasJustRequested(int $userId): bool
    {
        $statement = $this->db->prepare(
            'SELECT 1 FROM password_recoveries WHERE user_id = ? AND requested_at > NOW() - INTERVAL ? MINUTE'
        );
        $statement->execute([$userId, self::WAIT_MINUTES]);

        return $statement->fetchColumn() !== false;
    }

    private static function hash(string $token): string
    {
        return hash('sha256', $token);
    }
}
