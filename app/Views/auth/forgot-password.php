<?php
/**
 * Password recovery, the first step (S1-BE-14): asks for a link by email. A
 * link that doesn't work comes back here with a flash message.
 *
 * @var array<string, string|array>  $fields the controller's field list
 * @var string                       $rules  Validator::clientRules() JSON
 * @var array<string, string|null>   $values entered values
 * @var array<string, string>        $errors field name => message
 */
?>
<div class="page-head">
    <div class="page-head-text">
        <h1><?= escape(trans('auth.recovery_title')) ?></h1>
        <p class="page-lead"><?= escape(trans('auth.recovery_text')) ?></p>
    </div>
</div>

<div class="card form-card">
    <form method="post" action="<?= escape(url('/forgot-password')) ?>" novalidate data-rules="<?= escape($rules) ?>">
        <?= csrfField() ?>

        <?= View::partial('partials/field', [
            'name'         => 'email',
            'label'        => trans('auth.email'),
            'rule'         => $fields['email'],
            'value'        => $values['email'] ?? null,
            'error'        => $errors['email'] ?? null,
            'autocomplete' => 'email',
        ]) ?>

        <p><button type="submit" class="button button-primary"><?= escape(trans('auth.recovery_submit')) ?></button></p>
    </form>
</div>
