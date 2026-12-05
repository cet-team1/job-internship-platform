<?php
/**
 * Student registration (FR1, Registration). University, major, skills and
 * bio come later on the profile (FR4).
 *
 * @var array<string, string|array> $fields the controller's field list
 * @var string                      $rules  Validator::clientRules() JSON
 * @var array<string, string|null>  $values entered values, never the passwords
 * @var array<string, string>       $errors field name => message
 */
?>
<div class="page-head">
    <div class="page-head-text">
        <h1><?= escape(trans('auth.register_student_title')) ?></h1>
        <p class="page-lead"><?= escape(trans('auth.register_student_text')) ?></p>
    </div>
</div>

<div class="card form-card">
    <form method="post" action="<?= escape(url('/register/student')) ?>" novalidate data-rules="<?= escape($rules) ?>">
        <?= csrfField() ?>

        <?= View::partial('partials/field', [
            'name'         => 'full_name',
            'label'        => trans('auth.full_name'),
            'rule'         => $fields['full_name'],
            'value'        => $values['full_name'] ?? null,
            'error'        => $errors['full_name'] ?? null,
            'autocomplete' => 'name',
        ]) ?>

        <?= View::partial('partials/field', [
            'name'         => 'email',
            'label'        => trans('auth.email'),
            'rule'         => $fields['email'],
            'value'        => $values['email'] ?? null,
            'error'        => $errors['email'] ?? null,
            'autocomplete' => 'email',
        ]) ?>

        <?= View::partial('partials/field', [
            'name'         => 'phone',
            'label'        => trans('auth.phone'),
            'rule'         => $fields['phone'],
            'value'        => $values['phone'] ?? null,
            'error'        => $errors['phone'] ?? null,
            'autocomplete' => 'tel',
        ]) ?>

        <?= View::partial('partials/field', [
            'name'         => 'password',
            'label'        => trans('auth.password'),
            'rule'         => $fields['password'],
            'error'        => $errors['password'] ?? null,
            'autocomplete' => 'new-password',
        ]) ?>

        <?= View::partial('partials/field', [
            'name'         => 'password_confirm',
            'label'        => trans('auth.password_confirm'),
            'rule'         => $fields['password_confirm'],
            'error'        => $errors['password_confirm'] ?? null,
            'autocomplete' => 'new-password',
        ]) ?>

        <p><button type="submit" class="button button-primary"><?= escape(trans('auth.register_submit')) ?></button></p>
    </form>
</div>

<p><?= escape(trans('auth.have_account')) ?> <a href="<?= escape(url('/login')) ?>"><?= escape(trans('nav.login')) ?></a></p>
