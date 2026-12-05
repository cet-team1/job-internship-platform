<?php
/**
 * Manage Users (FR3): every account, newest first, 10 per page, optionally
 * of one role. The filter is a plain GET form, so it works without
 * JavaScript. A company account also shows its company name.
 *
 * @var string                     $title
 * @var string|null                $role       the filtered role, or null
 * @var array<string, string>      $roles      role => translated name
 * @var list<array<string, mixed>> $users      as AdminUserController@index prepares them
 * @var Pagination                 $pagination
 */

$columns = [
    'name'    => trans('admin.users.column_name'),
    'email'   => trans('auth.email'),
    'role'    => trans('admin.users.column_role'),
    'status'  => trans('common.status'),
    'created' => trans('admin.users.column_created'),
];
?>
<div class="page-head">
    <div class="page-head-text">
        <h1><?= escape($title) ?></h1>
    </div>
    <div class="page-actions">
        <a class="button button-primary" href="<?= escape(url('/admin/users/create')) ?>"><?= View::partial('partials/icon', ['name' => 'plus']) ?> <?= escape(trans('admin.users.add')) ?></a>
    </div>
</div>

<form class="field-row" method="get" action="<?= escape(url('/admin/users')) ?>">
    <div class="field">
        <label class="field-label" for="filter-role"><?= escape($columns['role']) ?></label>
        <select class="field-control" id="filter-role" name="role">
            <option value=""><?= escape(trans('admin.users.all_roles')) ?></option>
<?php foreach ($roles as $value => $label): ?>
            <option value="<?= escape($value) ?>"<?= $value === $role ? ' selected' : '' ?>><?= escape($label) ?></option>
<?php endforeach; ?>
        </select>
    </div>
    <button class="button button-secondary"><?= escape(trans('admin.users.filter')) ?></button>
</form>

<?php if ($pagination->toArray()['total'] === 0): ?>
<p><?= escape(trans('admin.users.none_filter')) ?></p>
<?php elseif ($users === []): ?>
<p><?= escape(trans('admin.users.page_empty')) ?></p>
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
<?php foreach ($users as $user): ?>
        <tr>
            <td data-label="<?= escape($columns['name']) ?>">
                <a href="<?= escape($user['url']) ?>" dir="auto"><?= escape($user['full_name']) ?></a>
<?php if ($user['company_name'] !== null): ?>
                <span class="table-note" dir="auto"><?= escape($user['company_name']) ?></span>
<?php endif; ?>
            </td>
            <td data-label="<?= escape($columns['email']) ?>"><span dir="ltr"><?= escape($user['email']) ?></span></td>
            <td data-label="<?= escape($columns['role']) ?>"><?= escape($user['role']) ?></td>
            <td data-label="<?= escape($columns['status']) ?>"><?= View::partial('partials/account-badge', ['active' => $user['active']]) ?></td>
            <td data-label="<?= escape($columns['created']) ?>"><?= escape($user['created']) ?></td>
        </tr>
<?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

<?= View::partial('partials/pagination', [
    'pagination' => $pagination,
    'path'       => '/admin/users',
    'query'      => $role === null ? null : ['role' => $role],
]) ?>
