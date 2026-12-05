<?php
/**
 * Manage Job Posts (FR6): the company's own posts, Closed ones too. Close and
 * Delete ask first (Confirmation); there is no Reopen (Reopen).
 *
 * @var string                     $title
 * @var list<array<string, mixed>> $posts as CompanyPostController@index prepares them
 * @var Pagination                 $pagination
 */

$columns = [
    'title'    => trans('common.posts.field_title'),
    'type'     => trans('common.posts.field_type'),
    'location' => trans('common.posts.field_location'),
    'deadline' => trans('common.posts.field_deadline'),
    'status'   => trans('company.posts.column_status'),
    'actions'  => trans('company.posts.column_actions'),
];
?>
<div class="page-head">
    <div class="page-head-text">
        <h1><?= escape($title) ?></h1>
    </div>
    <div class="page-actions">
        <a class="button button-primary" href="<?= escape(url('/company/posts/create')) ?>"><?= View::partial('partials/icon', ['name' => 'plus']) ?> <?= escape(trans('company.posts.add')) ?></a>
    </div>
</div>

<?php if ($pagination->toArray()['total'] === 0): ?>
<p><?= escape(trans('company.posts.none')) ?></p>
<?php elseif ($posts !== []): ?>
<table class="table posts-table">
    <thead>
        <tr>
<?php foreach ($columns as $label): ?>
            <th scope="col"><?= escape($label) ?></th>
<?php endforeach; ?>
        </tr>
    </thead>
    <tbody>
<?php foreach ($posts as $post): ?>
        <tr>
            <td data-label="<?= escape($columns['title']) ?>">
<?php if ($post['url'] !== null): ?>
                <a href="<?= escape($post['url']) ?>" dir="auto"><?= escape($post['title']) ?></a>
<?php else: ?>
                <span dir="auto"><?= escape($post['title']) ?></span>
<?php endif; ?>
            </td>
            <td data-label="<?= escape($columns['type']) ?>"><?= escape($post['type']) ?></td>
            <td data-label="<?= escape($columns['location']) ?>"><?= escape($post['location']) ?></td>
            <td data-label="<?= escape($columns['deadline']) ?>"><?= escape($post['deadline']) ?></td>
            <td data-label="<?= escape($columns['status']) ?>">
<?php if ($post['is_closed']): ?>
                <span class="badge"><?= escape(trans('post_status.closed')) ?></span>
<?php else: ?>
                <span class="badge badge-open"><?= escape(trans('post_status.open')) ?></span>
<?php endif; ?>
            </td>
            <td data-label="<?= escape($columns['actions']) ?>">
                <div class="button-row table-actions">
                    <a class="button button-secondary" href="<?= escape(url("/company/posts/{$post['id']}/edit")) ?>"><?= escape(trans('company.posts.edit')) ?></a>
                    <a class="button button-secondary" href="<?= escape(url('/company/applicants', ['post' => $post['id']])) ?>"><?= escape(trans('company.posts.applicants')) ?></a>
<?php if ($post['can_close']): ?>
                    <form method="post" action="<?= escape(url("/company/posts/{$post['id']}/close")) ?>" data-confirm="<?= escape(trans('company.posts.confirm_close')) ?>">
                        <?= csrfField() ?>
                        <button class="button button-secondary"><?= escape(trans('common.posts.close')) ?></button>
                    </form>
<?php endif; ?>
                    <form method="post" action="<?= escape(url("/company/posts/{$post['id']}/delete")) ?>" data-confirm="<?= escape(trans('common.posts.confirm_delete')) ?>">
                        <?= csrfField() ?>
                        <button class="button button-danger"><?= escape(trans('common.posts.delete')) ?></button>
                    </form>
                </div>
            </td>
        </tr>
<?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

<?= View::partial('partials/pagination', ['pagination' => $pagination, 'path' => '/company/posts']) ?>
