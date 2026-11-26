<?php
/**
 * The header of every page: brand, user, language button, Logout and the menu
 * of the role (Menus, Brand, Language switch).
 */

$menus = [
    Auth::GUEST => [
        ['/', 'nav.home'],
        ['/posts', 'nav.browse'],
        ['/login', 'nav.login'],
        ['/register', 'nav.register'],
    ],
    User::ROLE_STUDENT => [
        ['/', 'nav.home'],
        ['/posts', 'nav.browse'],
        ['/student', 'nav.student_dashboard'],
        ['/student/saved', 'nav.saved_jobs'],
        ['/student/profile', 'nav.student_profile'],
        ['/student/applications', 'nav.student_applications'],
    ],
    User::ROLE_COMPANY => [
        ['/company', 'nav.company_dashboard'],
        ['/company/profile', 'nav.company_profile'],
        ['/company/posts', 'nav.manage_posts'],
        ['/company/applicants', 'nav.applicants'],
    ],
    User::ROLE_ADMIN => [
        ['/admin', 'nav.admin_dashboard'],
        ['/admin/users', 'nav.manage_users'],
        ['/admin/companies', 'nav.manage_companies'],
        ['/admin/posts', 'nav.manage_posts'],
        ['/admin/applications', 'nav.manage_applications'],
    ],
];

$user = Auth::user();
$menu = $menus[$user['role'] ?? Auth::GUEST];
$path = (string) Router::path();

// The current item is the longest one the path starts with: a post's own page
// belongs to the list of posts.
$currentItem = '';
foreach ($menu as [$itemPath]) {
    $isStart = $itemPath === $path || ($itemPath !== '/' && str_starts_with($path, "$itemPath/"));

    if ($isStart && strlen($itemPath) > strlen($currentItem)) {
        $currentItem = $itemPath;
    }
}

$menu = array_filter($menu, static fn (array $item): bool => Router::isBuilt($item[0]));

// The button names the other language, in that language.
$otherLanguage = Lang::current() === 'ar' ? 'en' : 'ar';

$brand = View::partial('partials/icon', ['name' => 'briefcase'])
    . '<span>' . escape(trans('common.app_name')) . '</span>';
?>
<header class="site-header">
    <div class="container header-bar">
<?php if (Router::isBuilt('/')): ?>
        <a class="brand" href="<?= escape(url('/')) ?>"><?= $brand ?></a>
<?php else: ?>
        <span class="brand"><?= $brand ?></span>
<?php endif; ?>
<?php if ($menu !== []): ?>
        <button type="button" class="header-button menu-toggle" aria-expanded="false" aria-controls="site-menu">
            <?= View::partial('partials/icon', ['name' => 'menu']) ?>
            <?= escape(trans('nav.menu')) ?>
        </button>
<?php endif; ?>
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
    </div>
<?php if ($menu !== []): ?>
    <nav class="site-menu" id="site-menu" aria-label="<?= escape(trans('nav.menu')) ?>">
        <ul class="container">
<?php foreach ($menu as [$itemPath, $label]): ?>
            <li><a href="<?= escape(url($itemPath)) ?>"<?php if ($itemPath === $currentItem): ?> aria-current="<?= $itemPath === $path ? 'page' : 'true' ?>"<?php endif; ?>><?= escape(trans($label)) ?></a></li>
<?php endforeach; ?>
        </ul>
    </nav>
<?php endif; ?>
</header>
