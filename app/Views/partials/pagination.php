<?php
/**
 * The page links below a list (Section 9.11).
 *
 * @var Pagination                $pagination
 * @var string                    $path  of the list, e.g. '/posts'
 * @var array<string, mixed>|null $query the filters to keep
 */

$page = $pagination->page();
$lastPage = $pagination->totalPages();

// A page past the end (an old link, a deleted row) still needs the way back.
if ($lastPage === 0 || ($lastPage === 1 && $page === 1)) {
    return;
}

// The first, the last and the pages around the current one.
$around = range(max(1, min($page, $lastPage) - 1), min($page + 1, $lastPage));
$numbers = array_unique([1, ...$around, $lastPage]);

$pageUrl = static fn (int $number): string => url($path, [...($query ?? []), 'page' => $number]);

$arrow = static function (string $name, int $number) use ($pageUrl): void {
    $label = trans("common.{$name}_page");
    ?>
        <li><a href="<?= escape($pageUrl($number)) ?>" aria-label="<?= escape($label) ?>" data-tooltip="<?= escape($label) ?>"><?= View::partial('partials/icon', ['name' => $name]) ?></a></li>
    <?php
};

$previousNumber = 0;
?>
<nav class="pagination" aria-label="<?= escape(trans('common.pages')) ?>">
    <ul>
<?php if ($page > 1): ?>
<?php $arrow('previous', min($page - 1, $lastPage)); ?>
<?php endif; ?>
<?php foreach ($numbers as $number): ?>
<?php if ($number === $previousNumber + 2): ?>
        <li><a href="<?= escape($pageUrl($number - 1)) ?>"><?= escape($number - 1) ?></a></li>
<?php elseif ($number > $previousNumber + 2): ?>
        <li>…</li>
<?php endif; ?>
<?php if ($number === $page): ?>
        <li><span aria-current="page"><?= escape($number) ?></span></li>
<?php else: ?>
        <li><a href="<?= escape($pageUrl($number)) ?>"><?= escape($number) ?></a></li>
<?php endif; ?>
<?php $previousNumber = $number; ?>
<?php endforeach; ?>
<?php if ($page < $lastPage): ?>
<?php $arrow('next', $page + 1); ?>
<?php endif; ?>
    </ul>
</nav>
