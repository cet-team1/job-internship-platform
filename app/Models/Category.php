<?php
/**
 * Categories: the fixed seeded list (D-Q9); there is no category CRUD.
 */
class Category extends Model
{
    /** @return list<array{category_id: int, name: string, name_ar: string}> */
    public function all(): array
    {
        return $this->db->query('SELECT category_id, name, name_ar FROM categories ORDER BY category_id')->fetchAll();
    }

    /**
     * The name in the interface language: categories.name or name_ar (D-Q24).
     *
     * @param string $name    categories.name
     * @param string $nameAr  categories.name_ar
     */
    public static function displayName(string $name, string $nameAr): string
    {
        return Lang::current() === 'ar' ? $nameAr : $name;
    }
}
