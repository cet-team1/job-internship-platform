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
     * The company's own profile fields (FR4). The contact person's name and
     * phone are in the users row, which Auth::user() already holds.
     *
     * @return array{company_name: string, description: ?string, website: ?string, city: string, logo_path: ?string}|null
     */
    public function findById(int $companyId): ?array
    {
        $statement = $this->db->prepare(
            'SELECT company_name, description, website, city, logo_path FROM companies WHERE company_id = ?'
        );
        $statement->execute([$companyId]);

        return $statement->fetch() ?: null;
    }

    /**
     * Manage Companies (FR3): every company with its account and number of
     * posts, Closed ones too, newest first.
     *
     * @param mixed $page the raw ?page= value
     * @return array{items: list<array<string, mixed>>, pagination: Pagination}
     */
    public function paginateAll(mixed $page): array
    {
        $pagination = new Pagination((int) $this->db->query('SELECT COUNT(*) FROM companies')->fetchColumn(), $page);

        $statement = $this->db->prepare(
            'SELECT c.company_id, c.company_name, c.city, u.user_id, u.full_name, u.email, u.is_active,
                    (SELECT COUNT(*) FROM jobs j WHERE j.company_id = c.company_id) AS post_count
             FROM companies c
             JOIN users u ON u.user_id = c.user_id
             ORDER BY c.company_id DESC
             LIMIT ? OFFSET ?'
        );
        $statement->bindValue(1, $pagination->limit(), PDO::PARAM_INT);
        $statement->bindValue(2, $pagination->offset(), PDO::PARAM_INT);
        $statement->execute();

        return ['items' => $statement->fetchAll(), 'pagination' => $pagination];
    }

    /**
     * The admin's company page (FR3): the findById() fields and the account
     * with its contact person.
     *
     * @return array<string, mixed>|null
     */
    public function findWithAccount(int $companyId): ?array
    {
        $statement = $this->db->prepare(
            'SELECT c.company_id, c.company_name, c.description, c.website, c.city, c.logo_path,
                    u.user_id, u.full_name, u.email, u.phone, u.is_active
             FROM companies c
             JOIN users u ON u.user_id = c.user_id
             WHERE c.company_id = ?'
        );
        $statement->execute([$companyId]);

        return $statement->fetch() ?: null;
    }

    /**
     * Saves the Company Profile form (FR4): the contact person's name and
     * phone in users, the rest in companies, in one transaction so the form
     * is saved whole or not at all. The values are already validated by the
     * controller; an empty optional field is null.
     *
     * @param array{full_name: string, phone: ?string, company_name: string, description: ?string, website: ?string, city: string} $values
     * @param string|null $logo the stored name of a new logo, or null to keep the current one
     * @return string|null the replaced logo's stored name, for the caller to
     *                     delete after this returns (File cleanup), or null
     */
    public function updateProfile(int $companyId, int $userId, array $values, ?string $logo): ?string
    {
        $this->db->beginTransaction();

        try {
            $oldLogo = null;

            if ($logo !== null) {
                // Locked, so two saves at once can't both miss the same old file.
                $statement = $this->db->prepare('SELECT logo_path FROM companies WHERE company_id = ? FOR UPDATE');
                $statement->execute([$companyId]);
                $oldLogo = $statement->fetchColumn() ?: null;
            }

            (new User())->updateContact($userId, $values['full_name'], $values['phone']);

            $statement = $this->db->prepare(
                'UPDATE companies
                 SET company_name = ?, description = ?, website = ?, city = ?, logo_path = COALESCE(?, logo_path)
                 WHERE company_id = ?'
            );
            $statement->execute([
                $values['company_name'], $values['description'], $values['website'], $values['city'], $logo, $companyId,
            ]);

            $this->db->commit();
        } catch (Throwable $error) {
            $this->rollBackQuietly();
            throw $error;
        }

        return $oldLogo;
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

    /**
     * Rolls back an open transaction after an error. The original error is
     * the one to report, so a failing rollback is ignored; the server rolls
     * back an unfinished transaction when its connection ends.
     */
    private function rollBackQuietly(): void
    {
        if ($this->db->inTransaction()) {
            try {
                $this->db->rollBack();
            } catch (PDOException) {
                // See above.
            }
        }
    }
}
