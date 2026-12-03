<?php
/**
 * The user's name, the language button and Logout (Language switch): in the
 * guest header, and in the top bar of a logged-in user's main column (Side
 * menu). A page has exactly one, as app.js looks for one .language-form.
 */

$user = Auth::user();

// The button names the other language, in that language.
$otherLanguage = Lang::current() === 'ar' ? 'en' : 'ar';
?>
<div class="header-tools">
<?php if ($user !== null): ?>
    <span class="user-name">
        <?= View::partial('partials/icon', ['name' => 'user']) ?>
        <span dir="auto" title="<?= escape($user['full_name']) ?>"><?= escape($user['full_name']) ?></span>
    </span>
<?php endif; ?>
    <form class="language-form" method="post" action="<?= escape(url('/language')) ?>">
        <?= csrfField() ?>
        <input type="hidden" name="return" value="<?= escape(Router::returnPath()) ?>">
        <button class="header-button" name="language" value="<?= escape($otherLanguage) ?>" lang="<?= escape($otherLanguage) ?>">
            <?= View::partial('partials/icon', ['name' => 'language']) ?>
            <?= escape(Lang::get('common.language_name', [], $otherLanguage)) ?>
        </button>
    </form>
<?php if ($user !== null && Router::isBuilt('/logout', 'POST')): ?>
    <form method="post" action="<?= escape(url('/logout')) ?>">
        <?= csrfField() ?>
        <button class="header-button">
            <?= View::partial('partials/icon', ['name' => 'logout']) ?>
            <?= escape(trans('nav.logout')) ?>
        </button>
    </form>
<?php endif; ?>
</div>
