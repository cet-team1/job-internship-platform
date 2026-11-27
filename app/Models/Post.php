<?php
/**
 * Posts: the jobs table (FR6, FR7). The code calls them Post; the table keeps
 * its S2 name (Contracts).
 */
class Post extends Model
{
    public const TYPE_JOB = 'job';
    public const TYPE_INTERNSHIP = 'internship';
    public const TYPES = [self::TYPE_JOB, self::TYPE_INTERNSHIP];

    public const STATUS_OPEN = 'open';
    public const STATUS_CLOSED = 'closed';
    public const STATUSES = [self::STATUS_OPEN, self::STATUS_CLOSED];

    /** Escape character of the title search; see search(). */
    private const LIKE_ESCAPE = '!';

    /** MySQL and MariaDB error code of a row that a foreign key still uses. */
    private const ROW_REFERENCED = 1451;

    /**
     * The columns a company (#18) or the admin (#23) writes with create() and
     * update(). status and company_id are not among them: editing never
     * reopens a post or moves it to another company (Edit Closed, Reopen).
     */
    private const EDITABLE_COLUMNS = ['title', 'description', 'type', 'category_id', 'location', 'deadline'];

    /**
     * A post with its company, the company's user row (for closedSql()) and
     * its category: the FROM part of every query that shows posts.
     */
    private const FROM_POSTS = 'FROM jobs j
             JOIN companies c ON c.company_id = j.company_id
             JOIN users cu ON cu.user_id = c.user_id
             JOIN categories cat ON cat.category_id = j.category_id';

    /** The columns of a post in a list of posts (Browse, Home). */
    private const LIST_COLUMNS = 'j.job_id, j.title, j.type, j.location, j.deadline, c.company_name,
                    cat.name AS category_name, cat.name_ar AS category_name_ar';

    /**
     * The one "is closed" check (D-Q27, Suspended company), as a SQL
     * condition: the post was closed, its deadline day has passed, or its
     * company's account is Suspended. None of these changes jobs.status.
     *
     * Other models select it as post_closed, e.g.
     * Post::closedSql('j', 'cu') . ' AS post_closed'.
     *
     * @param string $job         alias of the jobs table
     * @param string $companyUser alias of the users row of the post's company
     */
    public static function closedSql(string $job = 'j', string $companyUser = 'cu'): string
    {
        foreach ([$job, $companyUser] as $alias) {
            // The aliases go into the SQL as they are, so only plain names.
            if (preg_match('/^[a-z_][a-z0-9_]*$/D', $alias) !== 1) {
                throw new InvalidArgumentException("Invalid table alias: $alias");
            }
        }

        return "($job.status = '" . self::STATUS_CLOSED . "'"
            . " OR $job.deadline < CURDATE()"
            . " OR $companyUser.is_active = 0)";
    }

    /**
     * Browse Jobs / Internships (FR7): the posts that are not Closed, newest
     * first. The controller has checked the filters; null means no filter.
     *
     * @param array{q: ?string, type: ?string, category_id: ?int, location: ?string} $filters
     * @param mixed $page the raw ?page= value
     * @return array{items: list<array<string, mixed>>, pagination: Pagination}
     */
    public function search(array $filters, mixed $page): array
    {
        $where = ['NOT ' . self::closedSql('j', 'cu')];
        $params = [];

        if ($filters['q'] !== null) {
            // Title search: LIKE '%q%' matches any part of the title, in both
            // languages. The user's % and _ are escaped, and so is the escape
            // character; ESCAPE names it, because the default (\) depends on
            // the server's SQL mode.
            $where[] = "j.title LIKE ? ESCAPE '" . self::LIKE_ESCAPE . "'";
            $params[] = '%' . self::escapeLike($filters['q']) . '%';
        }

        foreach (['type' => 'j.type', 'category_id' => 'j.category_id', 'location' => 'j.location'] as $key => $column) {
            if ($filters[$key] !== null) {
                $where[] = "$column = ?";
                $params[] = $filters[$key];
            }
        }

        $from = self::FROM_POSTS;
        $whereSql = 'WHERE ' . implode(' AND ', $where);

        $count = $this->db->prepare("SELECT COUNT(*) $from $whereSql");
        $count->execute($params);
        $pagination = new Pagination((int) $count->fetchColumn(), $page);

        $statement = $this->db->prepare(
            'SELECT ' . self::LIST_COLUMNS . "
             $from
             $whereSql
             ORDER BY j.job_id DESC
             LIMIT ? OFFSET ?"
        );

        $position = 1;
        foreach ($params as $value) {
            $statement->bindValue($position++, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $statement->bindValue($position++, $pagination->limit(), PDO::PARAM_INT);
        $statement->bindValue($position, $pagination->offset(), PDO::PARAM_INT);
        $statement->execute();

        return ['items' => $statement->fetchAll(), 'pagination' => $pagination];
    }

    /**
     * Home (Pages): the newest posts that are not Closed, the same rows and
     * order as search() without filters, and no Pagination.
     *
     * @return list<array<string, mixed>>
     */
    public function latest(int $limit): array
    {
        $statement = $this->db->prepare(
            'SELECT ' . self::LIST_COLUMNS . '
             ' . self::FROM_POSTS . '
             WHERE NOT ' . self::closedSql('j', 'cu') . '
             ORDER BY j.job_id DESC
             LIMIT ?'
        );
        $statement->bindValue(1, $limit, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }

    /**
     * One post for its details page (FR7), Closed or not: post_closed tells
     * the page to mark it (D-Q27).
     *
     * @return array<string, mixed>|null null for an unknown ID
     */
    public function findById(int $jobId): ?array
    {
        $statement = $this->db->prepare(
            'SELECT j.job_id, j.title, j.description, j.type, j.location, j.deadline, c.company_name,
                    cat.name AS category_name, cat.name_ar AS category_name_ar,
                    ' . self::closedSql('j', 'cu') . ' AS post_closed
             ' . self::FROM_POSTS . '
             WHERE j.job_id = ?'
        );
        $statement->execute([$jobId]);

        return $statement->fetch() ?: null;
    }

    /**
     * Manage Job Posts (FR6): all of one company's posts, Closed ones too,
     * newest first. post_closed marks Closed and Expired posts (D-Q27).
     *
     * @param mixed $page the raw ?page= value
     * @return array{items: list<array<string, mixed>>, pagination: Pagination}
     */
    public function paginateForCompany(int $companyId, mixed $page): array
    {
        $count = $this->db->prepare('SELECT COUNT(*) FROM jobs WHERE company_id = ?');
        $count->execute([$companyId]);
        $pagination = new Pagination((int) $count->fetchColumn(), $page);

        $statement = $this->db->prepare(
            'SELECT j.job_id, j.title, j.type, j.location, j.deadline, j.status,
                    ' . self::closedSql('j', 'cu') . ' AS post_closed
             ' . self::FROM_POSTS . '
             WHERE j.company_id = ?
             ORDER BY j.job_id DESC
             LIMIT ? OFFSET ?'
        );
        $statement->bindValue(1, $companyId, PDO::PARAM_INT);
        $statement->bindValue(2, $pagination->limit(), PDO::PARAM_INT);
        $statement->bindValue(3, $pagination->offset(), PDO::PARAM_INT);
        $statement->execute();

        return ['items' => $statement->fetchAll(), 'pagination' => $pagination];
    }

    /**
     * The admin's Manage Job Posts (FR6, D-Q20): every company's posts,
     * Closed ones too, newest first. post_closed marks Closed and Expired
     * posts and those of a Suspended company (D-Q27).
     *
     * @param mixed $page the raw ?page= value
     * @return array{items: list<array<string, mixed>>, pagination: Pagination}
     */
    public function paginateAll(mixed $page): array
    {
        $count = $this->db->query('SELECT COUNT(*) FROM jobs');
        $pagination = new Pagination((int) $count->fetchColumn(), $page);

        $statement = $this->db->prepare(
            'SELECT j.job_id, j.title, j.type, j.deadline, c.company_name,
                    ' . self::closedSql('j', 'cu') . ' AS post_closed
             ' . self::FROM_POSTS . '
             ORDER BY j.job_id DESC
             LIMIT ? OFFSET ?'
        );
        $statement->bindValue(1, $pagination->limit(), PDO::PARAM_INT);
        $statement->bindValue(2, $pagination->offset(), PDO::PARAM_INT);
        $statement->execute();

        return ['items' => $statement->fetchAll(), 'pagination' => $pagination];
    }

    /**
     * The Company dashboard's post counts (Pages): Closed counts Closed and
     * Expired posts together (D-Q27).
     *
     * @return array{open: int, closed: int}
     */
    public function countForCompany(int $companyId): array
    {
        return $this->countOpenClosed($companyId);
    }

    /**
     * The Admin dashboard's post counts (Admin dashboard): every company's
     * posts, counted as in countForCompany().
     *
     * @return array{open: int, closed: int}
     */
    public function countAll(): array
    {
        return $this->countOpenClosed(null);
    }

    /**
     * Open and Closed posts, of one company or of all. Closed is the one
     * D-Q27 check, so Expired posts and those of a Suspended company count
     * as Closed, as Browse hides them.
     *
     * @param int|null $companyId null for all companies
     * @return array{open: int, closed: int}
     */
    private function countOpenClosed(?int $companyId): array
    {
        $statement = $this->db->prepare(
            'SELECT COALESCE(SUM(NOT ' . self::closedSql('j', 'cu') . '), 0) AS open,
                    COALESCE(SUM(' . self::closedSql('j', 'cu') . '), 0) AS closed
             FROM jobs j
             JOIN companies c ON c.company_id = j.company_id
             JOIN users cu ON cu.user_id = c.user_id'
            . ($companyId === null ? '' : ' WHERE j.company_id = ?')
        );
        $statement->execute($companyId === null ? [] : [$companyId]);
        $row = $statement->fetch();

        return ['open' => (int) $row['open'], 'closed' => (int) $row['closed']];
    }

    /**
     * All of one company's posts as job_id => title, newest first, Closed
     * ones too: the post filter of View Applicants (FR9).
     *
     * @return array<int, string>
     */
    public function titlesForCompany(int $companyId): array
    {
        $statement = $this->db->prepare('SELECT job_id, title FROM jobs WHERE company_id = ? ORDER BY job_id DESC');
        $statement->execute([$companyId]);

        return $statement->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    /**
     * One post with its own fields, for the ownership check and the edit form
     * (FR6). The controller compares company_id with the current user's.
     *
     * @return array<string, mixed>|null null for an unknown ID
     */
    public function findForEdit(int $jobId): ?array
    {
        $statement = $this->db->prepare(
            'SELECT j.job_id, j.company_id, j.category_id, j.title, j.description, j.type,
                    j.location, j.deadline, j.status,
                    ' . self::closedSql('j', 'cu') . ' AS post_closed
             ' . self::FROM_POSTS . '
             WHERE j.job_id = ?'
        );
        $statement->execute([$jobId]);

        return $statement->fetch() ?: null;
    }

    /**
     * A new Open post (FR6). The values are validated by the controller;
     * company_id is the current company's, never one from the request.
     *
     * @param array{title: string, description: string, type: string, category_id: int|string, location: string, deadline: string} $values
     * @return int the new job_id
     */
    public function create(int $companyId, array $values): int
    {
        $statement = $this->db->prepare(
            'INSERT INTO jobs (company_id, ' . implode(', ', self::EDITABLE_COLUMNS) . ', status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $statement->execute([$companyId, ...self::editableValues($values), self::STATUS_OPEN]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * Changes a post's own fields (FR6). The status stays as it is, so a
     * Closed post stays Closed (Edit Closed); a new deadline is how an
     * Expired post that is still open gets extended (Deadline edits).
     *
     * @param array{title: string, description: string, type: string, category_id: int|string, location: string, deadline: string} $values
     */
    public function update(int $jobId, array $values): void
    {
        $assignments = implode(', ', array_map(
            static fn (string $column): string => "$column = ?",
            self::EDITABLE_COLUMNS
        ));

        $statement = $this->db->prepare("UPDATE jobs SET $assignments WHERE job_id = ?");
        $statement->execute([...self::editableValues($values), $jobId]);
    }

    /**
     * Closes a post (FR6, D-Q17): it takes no more applications. Only an
     * open post changes; reopening is the admin's (Reopen).
     *
     * @return bool true if the post changed, false if it was already closed
     */
    public function close(int $jobId): bool
    {
        $statement = $this->db->prepare('UPDATE jobs SET status = ? WHERE job_id = ? AND status = ?');
        $statement->execute([self::STATUS_CLOSED, $jobId, self::STATUS_OPEN]);

        return $statement->rowCount() === 1;
    }

    /**
     * Reopens a Closed post (Reopen): only the admin may. Only a closed post
     * changes. An Expired post, or one of a Suspended company, stays Closed
     * (D-Q27) until its deadline is extended or its company activated.
     *
     * @return bool true if the post changed, false if it was already open
     */
    public function reopen(int $jobId): bool
    {
        $statement = $this->db->prepare('UPDATE jobs SET status = ? WHERE job_id = ? AND status = ?');
        $statement->execute([self::STATUS_OPEN, $jobId, self::STATUS_CLOSED]);

        return $statement->rowCount() === 1;
    }

    /**
     * Deletes a post (FR6). Its saved_jobs rows go with it (CASCADE). The
     * controller first asks Application::existsForPost(); the RESTRICT key
     * still refuses an application that arrived since (D-Q8).
     *
     * @return bool true if the post was deleted, false if an application
     *              blocks it or the post no longer exists
     */
    public function delete(int $jobId): bool
    {
        $statement = $this->db->prepare('DELETE FROM jobs WHERE job_id = ?');

        try {
            $statement->execute([$jobId]);
        } catch (PDOException $error) {
            if (($error->errorInfo[1] ?? null) === self::ROW_REFERENCED) {
                return false;
            }

            throw $error;
        }

        return $statement->rowCount() === 1;
    }

    /**
     * Whether a company has any post, Closed ones too, so its account can't
     * be deleted; it is suspended instead (D-Q8, FR3).
     */
    public function existsForCompany(int $companyId): bool
    {
        $statement = $this->db->prepare('SELECT 1 FROM jobs WHERE company_id = ? LIMIT 1');
        $statement->execute([$companyId]);

        return $statement->fetchColumn() !== false;
    }

    /**
     * The values of EDITABLE_COLUMNS, in that order.
     *
     * @param array<string, mixed> $values
     * @return list<mixed>
     */
    private static function editableValues(array $values): array
    {
        return array_map(
            static fn (string $column): mixed => $column === 'category_id' ? (int) $values[$column] : $values[$column],
            self::EDITABLE_COLUMNS
        );
    }

    /** The text of a LIKE pattern that matches $text literally. */
    private static function escapeLike(string $text): string
    {
        $escape = self::LIKE_ESCAPE;

        return strtr($text, [$escape => $escape . $escape, '%' => "$escape%", '_' => "{$escape}_"]);
    }
}
