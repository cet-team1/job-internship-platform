<?php
/**
 * The login form (FR2). A failed or Suspended login comes back here with a
 * flash message; field errors come from the Validator.
 *
 * @var array<string, string|array>  $fields the controller's field list
 * @var string                       $rules  Validator::clientRules() JSON
 * @var array<string, string|null>   $values entered values, never the password
 * @var array<string, string>        $errors field name => message
 */
?>
<div class="page-head">
    <div class="page-head-text">
        <h1><?= escape(trans('auth.login_title')) ?></h1>
    </div>
</div>

<div class="card form-card">
    <form method="post" action="<?= escape(url('/login')) ?>" novalidate data-rules="<?= escape($rules) ?>">
        <?= csrfField() ?>

        <?= View::partial('partials/field', [
            'name'         => 'email',
            'label'        => trans('auth.email'),
            'rule'         => $fields['email'],
            'value'        => $values['email'] ?? null,
            'error'        => $errors['email'] ?? null,
            'autocomplete' => 'email',
        ]) ?>

        <?= View::partial('partials/field', [
            'name'         => 'password',
            'label'        => trans('auth.password'),
            'rule'         => $fields['password'],
            'error'        => $errors['password'] ?? null,
            'autocomplete' => 'current-password',
        ]) ?>

        <p><a href="<?= escape(url('/forgot-password')) ?>"><?= escape(trans('auth.forgot_password')) ?></a></p>

        <p><button type="submit" class="button button-primary"><?= escape(trans('auth.login_submit')) ?></button></p>
    </form>
</div>

<p><?= escape(trans('auth.no_account')) ?> <a href="<?= escape(url('/register')) ?>"><?= escape(trans('nav.register')) ?></a></p>
