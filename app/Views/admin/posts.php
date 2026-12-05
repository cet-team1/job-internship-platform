<?php
/**
 * Manage Job Posts for the admin (FR6, D-Q20): every company's posts, Closed
 * ones too, newest first, 10 per page, without a filter. The title opens the
 * post page, which holds the actions (Admin posts).
 *
 * @var string                     $title
 * @var list<array<string, mixed>> $posts as AdminPostController@index prepares them
 * @var Pagination                 $pagination
 */

$columns = [
    'title'    => trans('common.posts.field_title'),
    'company'  => trans('admin.companies.column_company'),
    'type'     => trans('common.posts.field_type'),
    'deadline' => trans('common.posts.field_deadline'),
    'status'   => trans('common.status'),
];
?>
<div class="page-head">
    <div class="page-head-text">
        <h1><?= escape($title) ?></h1>
    </div>
</div>

<?php if ($pagination->toArray()['total'] === 0): ?>
<p><?= escape(trans('admin.posts.none')) ?></p>
<?php elseif ($posts === []): ?>
<p><?= escape(trans('admin.posts.page_empty')) ?></p>
<?php else: ?>
<table class="table">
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
            <td data-label="<?= escape($columns['title']) ?>"><a href="<?= escape($post['url']) ?>" dir="auto"><?= escape($post['title']) ?></a></td>
            <td data-label="<?= escape($columns['company']) ?>"><span dir="auto"><?= escape($post['company_name']) ?></span></td>
            <td data-label="<?= escape($columns['type']) ?>"><?= escape($post['type']) ?></td>
            <td data-label="<?= escape($columns['deadline']) ?>"><?= escape($post['deadline']) ?></td>
            <td data-label="<?= escape($columns['status']) ?>">
<?php if ($post['is_closed']): ?>
                <span class="badge"><?= escape(trans('post_status.closed')) ?></span>
<?php else: ?>
                <span class="badge badge-open"><?= escape(trans('post_status.open')) ?></span>
<?php endif; ?>
            </td>
        </tr>
<?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

<?= View::partial('partials/pagination', ['pagination' => $pagination, 'path' => '/admin/posts']) ?>
