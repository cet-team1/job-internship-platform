<?php
/**
 * Password recovery, the second step (S1-BE-14): the page the emailed link
 * opens. The token stays in the query, so a refused form and the language
 * button keep it.
 *
 * @var string                       $token
 * @var array<string, string|array>  $fields the controller's field list
 * @var string                       $rules  Validator::clientRules() JSON
 * @var array<string, string>        $errors field name => message
 */
?>
<div class="page-head">
    <div class="page-head-text">
        <h1><?= escape(trans('auth.new_password_title')) ?></h1>
    </div>
</div>

<div class="card form-card">
    <form method="post" action="<?= escape(url('/new-password', ['token' => $token])) ?>" novalidate data-rules="<?= escape($rules) ?>">
        <?= csrfField() ?>

        <?= View::partial('partials/field', [
            'name'         => 'password',
            'label'        => trans('common.new_password'),
            'rule'         => $fields['password'],
            'error'        => $errors['password'] ?? null,
            'autocomplete' => 'new-password',
        ]) ?>

        <?= View::partial('partials/field', [
            'name'         => 'password_confirm',
            'label'        => trans('common.new_password_confirm'),
            'rule'         => $fields['password_confirm'],
            'error'        => $errors['password_confirm'] ?? null,
            'autocomplete' => 'new-password',
        ]) ?>

        <p><button type="submit" class="button button-primary"><?= escape(trans('auth.new_password_submit')) ?></button></p>
    </form>
</div>
