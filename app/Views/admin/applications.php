<?php
/**
 * Manage Applications (FR12, D-Q20): every application, newest first, 10 per
 * page, without a filter. The applicant's name opens the application page. A
 * Closed post is marked next to its title, apart from the status (D-Q27).
 *
 * @var string                     $title
 * @var list<array<string, mixed>> $applications as AdminApplicationController@index prepares them
 * @var Pagination                 $pagination
 */

$columns = [
    'applicant' => trans('common.applicant'),
    'post'      => trans('common.post'),
    'company'   => trans('admin.companies.column_company'),
    'applied'   => trans('common.applied_on'),
    'status'    => trans('common.status'),
];
?>
<div class="page-head">
    <div class="page-head-text">
        <h1><?= escape($title) ?></h1>
    </div>
</div>

<?php if ($pagination->toArray()['total'] === 0): ?>
<p><?= escape(trans('admin.applications.none')) ?></p>
<?php elseif ($applications === []): ?>
<p><?= escape(trans('admin.applications.page_empty')) ?></p>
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
<?php foreach ($applications as $application): ?>
        <tr>
            <td data-label="<?= escape($columns['applicant']) ?>"><a href="<?= escape($application['url']) ?>" dir="auto"><?= escape($application['full_name']) ?></a></td>
            <td data-label="<?= escape($columns['post']) ?>">
                <span dir="auto"><?= escape($application['title']) ?></span>
<?php if ($application['closed']): ?>
                <span class="badge"><?= escape(trans('post_status.closed')) ?></span>
<?php endif; ?>
            </td>
            <td data-label="<?= escape($columns['company']) ?>"><span dir="auto"><?= escape($application['company_name']) ?></span></td>
            <td data-label="<?= escape($columns['applied']) ?>"><?= escape($application['applied']) ?></td>
            <td data-label="<?= escape($columns['status']) ?>"><?= View::partial('partials/status-badge', ['status' => $application['status']]) ?></td>
        </tr>
<?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

<?= View::partial('partials/pagination', ['pagination' => $pagination, 'path' => '/admin/applications']) ?>
