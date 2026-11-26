<?php
/**
 * One post in a list of posts (FR7). posts.js copies the same markup from a
 * <template> and fills its [data-field] elements, so a card from PHP and one
 * from JavaScript look the same.
 *
 * @var array<string, string|null> $post         as PostController prepares it; url is
 *                                               null while the details page is not built
 * @var int|null                   $headingLevel 2 (default) or 3, under a section heading
 */

$heading = ($headingLevel ?? 2) === 3 ? 'h3' : 'h2';
?>
<article class="card post-card">
    <<?= $heading ?> class="post-title" dir="auto">
<?php if ($post['url'] !== null): ?>
        <a data-field="title" href="<?= escape($post['url']) ?>"><?= escape($post['title']) ?></a>
<?php else: ?>
        <span data-field="title"><?= escape($post['title']) ?></span>
<?php endif; ?>
    </<?= $heading ?>>
    <p class="post-company" dir="auto" data-field="company_name"><?= escape($post['company_name']) ?></p>
    <ul class="post-meta">
        <li data-field="type"><?= escape($post['type']) ?></li>
        <li data-field="category"><?= escape($post['category']) ?></li>
        <li data-field="location"><?= escape($post['location']) ?></li>
    </ul>
    <p class="post-deadline" data-field="deadline"><?= escape($post['deadline']) ?></p>
</article>
