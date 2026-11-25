<?php
/**
 * The shared layout of every page.
 *
 * @var string      $content finished HTML of the view
 * @var string|null $title   plain text, optional
 */
?>
<!DOCTYPE html>
<html lang="<?= escape(Lang::current()) ?>" dir="<?= escape(Lang::dir()) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= escape(Csrf::token()) ?>">
    <title><?= escape(isset($title) ? $title . ' | ' . trans('common.app_name') : trans('common.app_name')) ?></title>
</head>
<body>
    <main>
<?php foreach (Session::takeFlash() as $flash): ?>
        <p class="flash flash-<?= escape($flash['type']) ?>" role="<?= $flash['type'] === Session::FLASH_ERROR ? 'alert' : 'status' ?>"><?= escape($flash['message']) ?></p>
<?php endforeach; ?>
        <?= $content ?>
    </main>
</body>
</html>
