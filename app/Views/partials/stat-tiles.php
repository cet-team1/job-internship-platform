<?php
/**
 * Count tiles of a dashboard (Pages): a number and its label. A tile with a
 * status carries that status's badge colour (Badges). Not links.
 *
 * @var list<array{count: int, label: string, status?: string}> $tiles
 */
?>
<ul class="stat-tiles">
<?php foreach ($tiles as $tile): ?>
    <li class="stat-tile<?= isset($tile['status']) ? ' stat-tile-' . escape(str_replace('_', '-', $tile['status'])) : '' ?>">
        <span class="stat-number"><?= (int) $tile['count'] ?></span>
        <span class="stat-label"><?= escape($tile['label']) ?></span>
    </li>
<?php endforeach; ?>
</ul>
