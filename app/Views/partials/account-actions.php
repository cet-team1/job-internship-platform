<?php
/**
 * An account's Suspend or Activate and Delete buttons (FR3, D-Q5b), on the
 * admin's user page and company page. Suspend and Delete ask first; Activate
 * doesn't (Confirmation). The admin's own account shows a note instead; the
 * server refuses it either way.
 *
 * @var int         $userId
 * @var bool        $active
 * @var bool        $isSelf
 * @var string|null $from   AdminUserController::FROM_COMPANY on the company page
 */

$from ??= null;

$hidden = static function () use ($from): string {
    return csrfField() . ($from === null ? '' : '<input type="hidden" name="from" value="' . escape($from) . '">');
};
?>
<?php if ($isSelf): ?>
<p class="field-hint"><?= escape(trans('admin.users.self')) ?></p>
<?php else: ?>
<div class="button-row">
<?php if ($active): ?>
    <form method="post" action="<?= escape(url("/admin/users/$userId/suspend")) ?>" data-confirm="<?= escape(trans('admin.users.confirm_suspend')) ?>">
        <?= $hidden() ?>
        <button class="button button-secondary"><?= escape(trans('admin.users.suspend')) ?></button>
    </form>
<?php else: ?>
    <form method="post" action="<?= escape(url("/admin/users/$userId/activate")) ?>">
        <?= $hidden() ?>
        <button class="button button-secondary"><?= escape(trans('admin.users.activate')) ?></button>
    </form>
<?php endif; ?>
    <form method="post" action="<?= escape(url("/admin/users/$userId/delete")) ?>" data-confirm="<?= escape(trans('admin.users.confirm_delete')) ?>">
        <?= $hidden() ?>
        <button class="button button-danger"><?= escape(trans('admin.users.delete')) ?></button>
    </form>
</div>
<?php endif; ?>
