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
 * @var bool|null         $band      Home only: the page opens on the light-blue
 *                                   band with the hero (Home hero), drawn
 *                                   from $links and $search
 */

// What app.js, api.js and validation.js say themselves.
$sharedStrings = ['common.cancel', 'common.confirm', 'common.fix_errors', 'common.loading', 'common.request_failed'];

$strings = [];
foreach ([...$sharedStrings, ...($jsStrings ?? [])] as $key) {
    $strings[$key] = trans($key);
}

// A logged-in user has the side menu and the top bar (Side menu).
$isLoggedIn = Auth::user() !== null;
$hasBand = ($band ?? false) === true;

// The same below the header in both layouts.
$page = View::partial('partials/flash')
    . '<main id="main" class="container" tabindex="-1">' . $content . '</main>'
    . View::partial('partials/footer');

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
<?php if ($isLoggedIn): ?>
    <div class="shell">
<?= View::partial('partials/header') ?>
        <div class="shell-main">
            <div class="topbar">
                <div class="container topbar-bar">
<?= View::partial('partials/header-tools') ?>
                </div>
            </div>
<?php if ($hasBand): ?>
            <div class="band"><?= View::partial('partials/home-band', ['links' => $links, 'search' => $search]) ?></div>
<?php endif; ?>
<?= $page ?>
        </div>
    </div>
<?php elseif ($hasBand): ?>
    <div class="band">
<?= View::partial('partials/header') ?>
<?= View::partial('partials/home-band', ['links' => $links, 'search' => $search]) ?>
    </div>
<?= $page ?>
<?php else: ?>
<?= View::partial('partials/header') ?>
<?= $page ?>
<?php endif; ?>
</body>
</html>
