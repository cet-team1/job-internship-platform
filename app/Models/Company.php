<?php
/**
 * Company profiles: the companies table (FR1, FR4).
 */
class Company extends Model
{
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
