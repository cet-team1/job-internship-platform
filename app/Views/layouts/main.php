<?php
/**
 * The shared layout of every page, error pages included: it must not need the
 * database, the session or the router, which may be what failed.
 *
 * Data every view may pass:
 *
 * @var string            $content   finished HTML of the view
 * @var string|null       $title     plain text
 * @var list<string>|null $scripts   the files in assets/js the page needs,
 *                                   e.g. ['validation', 'api']; app.js is
 *                                   always loaded
 * @var list<string>|null $jsStrings translation keys the page's JavaScript
 *                                   reads with App.t()
 */

// What app.js, api.js and validation.js say themselves.
$sharedStrings = ['common.cancel', 'common.confirm', 'common.fix_errors', 'common.request_failed'];

$strings = [];
foreach ([...$sharedStrings, ...($jsStrings ?? [])] as $key) {
    $strings[$key] = trans($key);
}

// JSON_HEX_TAG: no "</script>" in a string can end the element below.
$appData = json_encode(
    ['baseUrl' => BASE_URL, 'strings' => $strings],
    JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG
);
?>
<!DOCTYPE html>
<html lang="<?= escape(Lang::current()) ?>" dir="<?= escape(Lang::dir()) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= escape(Csrf::token()) ?>">
    <title><?= escape(isset($title) ? $title . ' | ' . trans('common.app_name') : trans('common.app_name')) ?></title>
    <?php /* Before the page is drawn: style.css hides what needs JavaScript. */ ?>
    <script>document.documentElement.classList.add('js');</script>
    <link rel="icon" type="image/svg+xml" href="<?= escape(asset('img/icon.svg')) ?>">
    <link rel="stylesheet" href="<?= escape(asset('css/style.css')) ?>">
    <script type="application/json" id="app-data"><?= $appData ?></script>
<?php foreach (array_unique(['app', ...($scripts ?? [])]) as $script): ?>
    <script defer src="<?= escape(asset("js/$script.js")) ?>"></script>
<?php endforeach; ?>
</head>
<body>
    <a class="skip-link" href="#main"><?= escape(trans('common.skip_to_content')) ?></a>
<?= View::partial('partials/header') ?>
<?= View::partial('partials/flash') ?>
    <main id="main" class="container" tabindex="-1">
<?= $content ?>
    </main>
<?= View::partial('partials/footer') ?>
</body>
</html>
