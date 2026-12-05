<?php
/**
 * Manage Companies (FR3): every company with its contact person, number of
 * posts and account status, newest first, 10 per page. Companies are added
 * as users (Manage Users).
 *
 * @var string                     $title
 * @var list<array<string, mixed>> $companies  as AdminCompanyController@index prepares them
 * @var Pagination                 $pagination
 */

$columns = [
    'company' => trans('admin.companies.column_company'),
    'city'    => trans('auth.city'),
    'contact' => trans('company.profile.contact_heading'),
    'email'   => trans('auth.email'),
    'posts'   => trans('admin.companies.column_posts'),
    'status'  => trans('common.status'),
];
?>
<div class="page-head">
    <div class="page-head-text">
        <h1><?= escape($title) ?></h1>
    </div>
</div>

<?php if ($pagination->toArray()['total'] === 0): ?>
<p><?= escape(trans('admin.companies.none')) ?></p>
<?php elseif ($companies === []): ?>
<p><?= escape(trans('admin.companies.page_empty')) ?></p>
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
<?php foreach ($companies as $company): ?>
        <tr>
            <td data-label="<?= escape($columns['company']) ?>"><a href="<?= escape($company['url']) ?>" dir="auto"><?= escape($company['company_name']) ?></a></td>
            <td data-label="<?= escape($columns['city']) ?>"><?= escape($company['city']) ?></td>
            <td data-label="<?= escape($columns['contact']) ?>"><span dir="auto"><?= escape($company['full_name']) ?></span></td>
            <td data-label="<?= escape($columns['email']) ?>"><span dir="ltr"><?= escape($company['email']) ?></span></td>
            <td data-label="<?= escape($columns['posts']) ?>"><?= escape($company['post_count']) ?></td>
            <td data-label="<?= escape($columns['status']) ?>"><?= View::partial('partials/account-badge', ['active' => $company['active']]) ?></td>
        </tr>
<?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

<?= View::partial('partials/pagination', ['pagination' => $pagination, 'path' => '/admin/companies']) ?>
