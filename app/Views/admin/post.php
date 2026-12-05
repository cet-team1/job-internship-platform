<?php
/**
 * One post for the admin (FR6, D-Q20): its Open or Closed badge, its company,
 * Close or Reopen and Delete, then the post form. One page for viewing and
 * editing (Section 16). Close and Delete ask first; Reopen doesn't
 * (Confirmation).
 *
 * @var string               $title the stored title
 * @var array<string, mixed> $post  as AdminPostController prepares it
 * @var array<string, mixed> $form  the data of partials/post-form
 */

$id = $post['id'];
?>
<article class="post-details">
    <header class="post-details-header">
        <h1 dir="auto"><?= escape($title) ?></h1>
        <p class="post-company"><a href="<?= escape($post['company_url']) ?>" dir="auto"><?= escape($post['company_name']) ?></a></p>
        <p class="badge-row">
<?php if ($post['is_closed']): ?>
            <span class="badge"><?= escape(trans('post_status.closed')) ?></span>
<?php else: ?>
            <span class="badge badge-open"><?= escape(trans('post_status.open')) ?></span>
<?php endif; ?>
        </p>
        <div class="post-actions">
<?php if ($post['can_close']): ?>
            <form method="post" action="<?= escape(url("/admin/posts/$id/close")) ?>" data-confirm="<?= escape(trans('admin.posts.confirm_close')) ?>">
                <?= csrfField() ?>
                <button class="button button-secondary"><?= escape(trans('common.posts.close')) ?></button>
            </form>
<?php endif; ?>
<?php if ($post['can_reopen']): ?>
            <form method="post" action="<?= escape(url("/admin/posts/$id/reopen")) ?>">
                <?= csrfField() ?>
                <button class="button button-secondary"><?= escape(trans('admin.posts.reopen')) ?></button>
            </form>
<?php endif; ?>
            <form method="post" action="<?= escape(url("/admin/posts/$id/delete")) ?>" data-confirm="<?= escape(trans('common.posts.confirm_delete')) ?>">
                <?= csrfField() ?>
                <button class="button button-danger"><?= escape(trans('common.posts.delete')) ?></button>
            </form>
        </div>
    </header>

    <section class="card form-card" aria-labelledby="post-edit">
        <h2 id="post-edit"><?= escape(trans('common.posts.edit_title')) ?></h2>
        <?= View::partial('partials/post-form', $form) ?>
    </section>
</article>
