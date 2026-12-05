<?php
/**
 * Add user (FR3, Admin users): the chosen role's registration fields, in the
 * order of AuthController::REGISTER_FIELDS. A company's full_name is its
 * contact person.
 *
 * @var string                      $title
 * @var string                      $role   one of User::ROLES
 * @var array<string, string|array> $fields the role's field list
 * @var string                      $rules  Validator::clientRules() JSON
 * @var array<string, string|null>  $values entered values, never the passwords
 * @var array<string, string>       $errors field name => message
 * @var array<string, string>       $cities city key => name (D-Q23b)
 */

$labels = [
    'full_name'        => $role === User::ROLE_COMPANY ? 'auth.contact_name' : 'auth.full_name',
    'company_name'     => 'auth.company_name',
    'city'             => 'auth.city',
    'email'            => 'auth.email',
    'phone'            => 'auth.phone',
    'password'         => 'auth.password',
    'password_confirm' => 'auth.password_confirm',
];

// The admin types someone else's details, so the browser shouldn't offer its own.
$autocomplete = [
    'full_name'        => 'off',
    'email'            => 'off',
    'phone'            => 'off',
    'password'         => 'new-password',
    'password_confirm' => 'new-password',
];
?>
<div class="page-head">
    <div class="page-head-text">
        <h1><?= escape($title) ?></h1>
        <p class="page-lead"><?= escape(trans("admin.users.add_{$role}_text")) ?></p>
    </div>
</div>

<div class="card form-card">
    <form method="post" action="<?= escape(url('/admin/users/create')) ?>" novalidate data-rules="<?= escape($rules) ?>">
        <?= csrfField() ?>
        <input type="hidden" name="role" value="<?= escape($role) ?>">

<?php foreach ($fields as $name => $rule): ?>
        <?= View::partial('partials/field', [
            'name'         => $name,
            'label'        => trans($labels[$name]),
            'rule'         => $rule,
            'value'        => $values[$name] ?? null,
            'error'        => $errors[$name] ?? null,
            'options'      => $name === 'city' ? $cities : null,
            'autocomplete' => $autocomplete[$name] ?? null,
        ]) ?>
<?php endforeach; ?>

        <p><button type="submit" class="button button-primary"><?= escape(trans('auth.register_submit')) ?></button></p>
    </form>
</div>
