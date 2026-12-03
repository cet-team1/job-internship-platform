<?php
/**
 * One post in a list of posts (FR7): a ticket with a type stripe, the type
 * chip and the deadline, the title (the whole card opens the post), the
 * company, then the category and the location. posts.js copies the same
 * markup from a <template>, fills its [data-field] elements and sets
 * data-type, so a card from PHP and one from JavaScript look the same. The
 * icons sit beside the [data-field] elements, as filling them replaces their
 * content.
 *
 * Saved Jobs (FR10) adds three keys to $post: closed (the Open or Closed
 * badge, D-Q27), saved_on and unsave_path (the row at the bottom). Browse and
 * Home leave them out.
 *
 * @var array<string, mixed> $post         as PostController prepares it; url is
 *                                         null while the details page is not built
 * @var int|null             $headingLevel 2 (default) or 3, under a section heading
 */

$heading = ($headingLevel ?? 2) === 3 ? 'h3' : 'h2';
?>
<article class="card post-card" data-type="<?= escape($post['type_value']) ?>">
    <div class="post-card-top">
        <span class="post-type">
            <?= View::partial('partials/icon', ['name' => 'briefcase']) ?>
            <?= View::partial('partials/icon', ['name' => 'cap']) ?>
            <span data-field="type"><?= escape($post['type']) ?></span>
        </span>
        <span class="post-deadline">
            <?= View::partial('partials/icon', ['name' => 'calendar']) ?>
            <span data-field="deadline"><?= escape($post['deadline']) ?></span>
        </span>
    </div>
    <<?= $heading ?> class="post-title" dir="auto">
<?php if ($post['url'] !== null): ?>
        <a data-field="title" href="<?= escape($post['url']) ?>"><?= escape($post['title']) ?></a>
<?php else: ?>
        <span data-field="title"><?= escape($post['title']) ?></span>
<?php endif; ?>
    </<?= $heading ?>>
    <p class="post-company" dir="auto" data-field="company_name"><?= escape($post['company_name']) ?></p>
<?php if (isset($post['closed'])): ?>
    <p class="post-badge"><span class="badge<?= $post['closed'] ? '' : ' badge-open' ?>"><?= escape(trans($post['closed'] ? 'post_status.closed' : 'post_status.open')) ?></span></p>
<?php endif; ?>
    <ul class="post-meta">
        <li>
            <?= View::partial('partials/icon', ['name' => 'tag']) ?>
            <span data-field="category"><?= escape($post['category']) ?></span>
        </li>
        <li>
            <?= View::partial('partials/icon', ['name' => 'pin']) ?>
            <span data-field="location"><?= escape($post['location']) ?></span>
        </li>
    </ul>
<?php if (isset($post['saved_on'])): ?>
    <div class="post-card-footer">
        <p class="post-saved-on"><?= escape($post['saved_on']) ?></p>
        <button class="button button-secondary" type="button" hidden data-unsave-path="<?= escape($post['unsave_path']) ?>" data-remove-card><?= escape(trans('student.saved.unsave')) ?></button>
    </div>
<?php endif; ?>
</article>
