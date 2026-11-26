<?php
/**
 * Paging of every list (Section 9.11, Section 16).
 *
 * Bind limit() and offset() as PDO::PARAM_INT: the connection uses real
 * prepared statements, which reject a quoted LIMIT.
 */
final class Pagination
{
    public const PER_PAGE = 10;

    private int $total;

    private int $page;

    /**
     * @param int   $total rows in the whole list
     * @param mixed $page  the raw ?page= value; anything invalid means page 1
     */
    public function __construct(int $total, mixed $page)
    {
        $number = filter_var($page, FILTER_VALIDATE_INT, [
            // The upper bound keeps offset() from overflowing.
            'options' => ['min_range' => 1, 'max_range' => intdiv(PHP_INT_MAX, self::PER_PAGE)],
        ]);

        $this->total = $total;
        $this->page = $number === false ? 1 : $number;
    }

    public function page(): int
    {
        return $this->page;
    }

    public function limit(): int
    {
        return self::PER_PAGE;
    }

    /** Past the last page this points behind the rows: an empty list, no error. */
    public function offset(): int
    {
        return ($this->page - 1) * self::PER_PAGE;
    }

    public function totalPages(): int
    {
        return (int) ceil($this->total / self::PER_PAGE);
    }

    /** @return array{page: int, per_page: int, total: int, total_pages: int} */
    public function toArray(): array
    {
        return [
            'page'        => $this->page,
            'per_page'    => self::PER_PAGE,
            'total'       => $this->total,
            'total_pages' => $this->totalPages(),
        ];
    }
}
