<?php
/**
 * Count tiles of a dashboard (Pages) on one panel: each count with its label.
 * A tile with a status carries that status's colour as a dot (Badges). Where
 * the statuses appear, a status bar above the tiles shows their mix; it is
 * decoration only, as the tiles say the numbers in words. Not links.
 *
 * @var list<array{count: int, label: string, status?: string}> $tiles
 */

$statusTiles = array_filter($tiles, static fn (array $tile): bool => isset($tile['status']));
$statusClass = static fn (string $status): string => str_replace('_', '-', $status);

// One part per status that has applications, as wide as its share.
$barParts = '';
foreach ($statusTiles as $tile) {
    if ($tile['count'] > 0) {
        $barParts .= '<span class="status-bar-' . escape($statusClass($tile['status'])) . '" style="flex-grow: ' . (int) $tile['count'] . '"></span>';
    }
}
?>
<div class="stat-panel">
<?php if ($statusTiles !== []): ?>
    <div class="status-bar<?= $barParts === '' ? ' status-bar-empty' : '' ?>" aria-hidden="true"><?= $barParts ?></div>
<?php endif; ?>
    <ul class="stat-tiles">
<?php foreach ($tiles as $tile): ?>
        <li class="stat-tile<?= isset($tile['status']) ? ' stat-tile-' . escape($statusClass($tile['status'])) : '' ?>">
            <span class="stat-number"><?= (int) $tile['count'] ?></span>
            <span class="stat-label"><?= escape($tile['label']) ?></span>
        </li>
<?php endforeach; ?>
    </ul>
</div>
