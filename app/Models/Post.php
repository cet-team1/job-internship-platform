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

    /** The text of a LIKE pattern that matches $text literally. */
    private static function escapeLike(string $text): string
    {
        $escape = self::LIKE_ESCAPE;

        return strtr($text, [$escape => $escape . $escape, '%' => "$escape%", '_' => "{$escape}_"]);
    }
}
