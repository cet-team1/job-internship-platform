<?php
/**
 * One account (FR3): its details and actions, a student's profile (read
 * only) or a link to the company page, and the edit form with an optional
 * new password (Passwords). One page for viewing and editing (Section 16).
 *
 * @var string                            $title      the stored full name
 * @var array<string, mixed>              $user       as AdminUserController prepares it
 * @var array<string, string|null>|null   $profile    a student's profile, or null
 * @var string|null                       $companyUrl the company page, or null
 * @var array<string, string|array>       $fields     the account form's field list
 * @var string                            $rules      Validator::clientRules() JSON
 * @var array<string, string|null>        $values     entered or stored values
 * @var array<string, string>             $errors     field name => message
 */

$labels = [
    'full_name'        => $user['role'] === User::ROLE_COMPANY ? 'auth.contact_name' : 'auth.full_name',
    'email'            => 'auth.email',
    'phone'            => 'auth.phone',
    'password'         => 'admin.users.new_password',
    'password_confirm' => 'admin.users.new_password_confirm',
];

$notProvided = trans('common.not_provided');
?>
<article class="post-details">
    <header class="post-details-header">
        <h1 dir="auto"><?= escape($title) ?></h1>
        <p class="badge-row"><?= View::partial('partials/account-badge', ['active' => $user['active']]) ?></p>
        <?= View::partial('partials/account-actions', [
            'userId' => $user['id'],
            'active' => $user['active'],
            'isSelf' => $user['is_self'],
        ]) ?>
    </header>

    <dl class="post-facts">
        <div>
            <dt><?= escape(trans('admin.users.column_role')) ?></dt>
            <dd><?= escape($user['role_label']) ?></dd>
        </div>
        <div>
            <dt><?= escape(trans('auth.email')) ?></dt>
            <dd dir="ltr"><?= escape($user['email']) ?></dd>
        </div>
        <div>
            <dt><?= escape(trans('admin.users.column_created')) ?></dt>
            <dd class="post-fact"><?= View::partial('partials/icon', ['name' => 'calendar']) ?> <?= escape($user['created']) ?></dd>
        </div>
    </dl>

<?php if ($companyUrl !== null): ?>
    <p><a href="<?= escape($companyUrl) ?>"><?= escape(trans('admin.users.view_company')) ?></a></p>
<?php endif; ?>

<?php if ($profile !== null): ?>
    <section class="card" aria-labelledby="user-profile">
        <h2 id="user-profile"><?= escape(trans('common.profile')) ?></h2>
        <dl class="profile-facts">
<?php foreach (['university' => 'student.profile.university', 'major' => 'student.profile.major', 'skills' => 'student.profile.skills', 'bio' => 'common.bio'] as $name => $labelKey): ?>
            <dt><?= escape(trans($labelKey)) ?></dt>
<?php if ($profile[$name] === null || $profile[$name] === ''): ?>
            <dd><?= escape($notProvided) ?></dd>
<?php else: ?>
            <dd class="post-description" dir="auto"><?= escape($profile[$name]) ?></dd>
<?php endif; ?>
<?php endforeach; ?>
        </dl>
    </section>
<?php endif; ?>

    <section class="card form-card" aria-labelledby="user-edit">
        <h2 id="user-edit"><?= escape(trans('admin.users.edit_account')) ?></h2>
        <form method="post" action="<?= escape(url("/admin/users/{$user['id']}")) ?>" novalidate data-rules="<?= escape($rules) ?>">
            <?= csrfField() ?>

<?php foreach ($fields as $name => $rule): ?>
            <?= View::partial('partials/field', [
                'name'         => $name,
                'label'        => trans($labels[$name]),
                'rule'         => $rule,
                'value'        => $values[$name] ?? null,
                'error'        => $errors[$name] ?? null,
                'hint'         => $name === 'password' ? trans('admin.users.new_password_hint') : null,
                'autocomplete' => $name === 'password' || $name === 'password_confirm' ? 'new-password' : 'off',
            ]) ?>
<?php endforeach; ?>

            <p><button type="submit" class="button button-primary"><?= escape(trans('admin.users.save')) ?></button></p>
        </form>
    </section>
</article>
