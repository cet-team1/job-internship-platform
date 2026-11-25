<?php
/**
 * The login form (FR2).
 *
 * @var array<string, string|null> $values entered values, never the password
 * @var array<string, string>      $errors field name => message
 * @var string|null                $error  message for the whole form
 */
?>
<h1><?= escape(trans('auth.login_title')) ?></h1>

<?php if ($error !== null): ?>
<p class="form-error" role="alert"><?= escape($error) ?></p>
<?php endif; ?>

<form method="post" action="<?= escape(url('/login')) ?>">
    <?= csrfField() ?>

    <p class="form-field">
        <label for="email"><?= escape(trans('auth.email')) ?></label>
        <input type="email" id="email" name="email" value="<?= escape($values['email'] ?? '') ?>"
               maxlength="255" autocomplete="email" required
               <?= isset($errors['email']) ? 'aria-invalid="true" aria-describedby="email-error"' : '' ?>>
<?php if (isset($errors['email'])): ?>
        <span class="field-error" id="email-error"><?= escape($errors['email']) ?></span>
<?php endif; ?>
    </p>

    <p class="form-field">
        <label for="password"><?= escape(trans('auth.password')) ?></label>
        <input type="password" id="password" name="password" autocomplete="current-password" required
               <?= isset($errors['password']) ? 'aria-invalid="true" aria-describedby="password-error"' : '' ?>>
<?php if (isset($errors['password'])): ?>
        <span class="field-error" id="password-error"><?= escape($errors['password']) ?></span>
<?php endif; ?>
    </p>

    <p><button type="submit"><?= escape(trans('auth.login_submit')) ?></button></p>
</form>
