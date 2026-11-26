<?php
/**
 * Company profiles: the companies table (FR1, FR4).
 */
class Company extends Model
{
    /**
     * The profile of a new company account with the registration fields
     * (FR1, Registration); description, website and logo come later (FR4).
     * Called by User::create() inside its transaction.
     *
     * @param string $city a key of cities(), checked by the controller
     * @return int the new company_id
     */
    public function create(int $userId, string $companyName, string $city): int
    {
        $statement = $this->db->prepare(
            'INSERT INTO companies (user_id, company_name, city) VALUES (?, ?, ?)'
        );
        $statement->execute([$userId, $companyName, $city]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * The company_id of a user's profile, for ownership checks (Section 9.6).
     */
    public function findIdByUserId(int $userId): ?int
    {
        $statement = $this->db->prepare('SELECT company_id FROM companies WHERE user_id = ?');
        $statement->execute([$userId]);
        $companyId = $statement->fetchColumn();

        return $companyId === false ? null : (int) $companyId;
    }
}
