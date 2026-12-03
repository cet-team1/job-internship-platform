<?php
/**
 * The brand and the menu of the role (Menus, Brand). A guest gets a header
 * across the top, with the tools in it; a logged-in user gets a side menu,
 * and the layout puts the tools in the top bar of the main column (Side
 * menu). Below about 1100 px the side menu is a header too.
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
$isGuest = $user === null;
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

// The briefcase on its tile (Brand tile), then the full app name.
$brand = '<span class="brand-mark">' . View::partial('partials/icon', ['name' => 'briefcase']) . '</span>'
    . '<span class="brand-name">' . escape(trans('common.app_name')) . '</span>';
?>
<header class="site-header<?= $isGuest ? '' : ' side-header' ?>">
    <div class="header-bar<?= $isGuest ? ' container' : '' ?>">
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
<?php if ($isGuest): ?>
        <?= View::partial('partials/header-tools') ?>
<?php endif; ?>
    </div>
<?php if ($menu !== []): ?>
    <nav class="site-menu" id="site-menu" aria-label="<?= escape(trans('nav.menu')) ?>">
        <ul<?= $isGuest ? ' class="container"' : '' ?>>
<?php foreach ($menu as [$itemPath, $label]): ?>
            <li><a href="<?= escape(url($itemPath)) ?>"<?php if ($itemPath === $currentItem): ?> aria-current="<?= $itemPath === $path ? 'page' : 'true' ?>"<?php endif; ?>><?= escape(trans($label)) ?></a></li>
<?php endforeach; ?>
        </ul>
    </nav>
<?php endif; ?>
</header>
