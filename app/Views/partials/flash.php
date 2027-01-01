<?php
/**
 * The message area of every page (FR13, Flash). The layout takes the queued
 * messages after the view is rendered, so a form that comes back with errors
 * shows its message without a redirect:
 *
 *   flash(Session::FLASH_ERROR, trans('common.fix_errors'));
 *   View::render('auth/login', ['errors' => $validator->errors(), ...]);
 *
 * App.showMessage() copies the templates, so its messages look the same.
 */

$showMessage = static function (string $type, string $text): void {
    // The icon of each type has the type's name.
    ?>
    <div class="flash flash-<?= escape($type) ?>" role="<?= $type === Session::FLASH_ERROR ? 'alert' : 'status' ?>">
        <?= View::partial('partials/icon', ['name' => $type]) ?>
        <p class="flash-text"><?= escape($text) ?></p>
        <button type="button" class="icon-button flash-close" aria-label="<?= escape(trans('common.close')) ?>" data-tooltip="<?= escape(trans('common.close')) ?>"><?= View::partial('partials/icon', ['name' => 'close']) ?></button>
    </div>
    <?php
};
?>
<div class="flash-area container" id="flash-area" aria-live="polite">
<?php foreach (Session::takeFlash() as $flash): ?>
    <?php $showMessage($flash['type'], $flash['message']); ?>
<?php endforeach; ?>
</div>
<?php foreach ([Session::FLASH_SUCCESS, Session::FLASH_WARNING, Session::FLASH_ERROR] as $type): ?>
<template id="flash-<?= escape($type) ?>"><?php $showMessage($type, ''); ?></template>
<?php endforeach; ?>
