<?php
/**
 * Admin Dashboard (FR12, Admin dashboard): tiles for users, posts and
 * applications, each section starting with its total, and Quick links.
 * Counts and links only; the tiles are not links.
 *
 * @var string $title
 * @var array{all: int, student: int, company: int, admin: int, suspended: int} $users  admins included
 * @var array{all: int, open: int, closed: int} $posts  Closed includes Expired posts and those of Suspended companies (D-Q27)
 * @var array<string, int> $applications  status => number, all five
 * @var int $applicationTotal
 * @var list<array{0: string, 1: string}> $links  path, label key; only built pages
 */

$sections = [
    'users' => [
        ['count' => $users['all'], 'label' => trans('admin.dashboard.all_users')],
        ['count' => $users[User::ROLE_STUDENT], 'label' => trans('admin.dashboard.students')],
        ['count' => $users[User::ROLE_COMPANY], 'label' => trans('admin.dashboard.companies')],
        ['count' => $users[User::ROLE_ADMIN], 'label' => trans('admin.dashboard.admins')],
        ['count' => $users['suspended'], 'label' => trans('admin.dashboard.suspended')],
    ],
    'posts' => [
        ['count' => $posts['all'], 'label' => trans('admin.dashboard.all_posts')],
        ['count' => $posts['open'], 'label' => trans('common.open_posts')],
        ['count' => $posts['closed'], 'label' => trans('common.closed_posts')],
    ],
    'applications' => [
        ['count' => $applicationTotal, 'label' => trans('admin.dashboard.all_applications')],
    ],
];
foreach ($applications as $status => $count) {
    $sections['applications'][] = ['count' => $count, 'label' => trans("status.$status"), 'status' => $status];
}
?>
<div class="page-head">
    <div class="page-head-text">
        <h1><?= escape($title) ?></h1>
    </div>
</div>

<?php foreach ($sections as $name => $tiles): ?>
<section aria-labelledby="dashboard-<?= escape($name) ?>">
    <h2 class="section-title" id="dashboard-<?= escape($name) ?>"><?= escape(trans("admin.dashboard.$name")) ?></h2>
<?= View::partial('partials/stat-tiles', ['tiles' => $tiles]) ?>
<?php if ($name === 'posts'): ?>
    <p class="field-hint"><?= escape(trans('admin.dashboard.closed_note')) ?></p>
<?php endif; ?>
</section>

<?php endforeach; ?>
<section aria-labelledby="dashboard-links">
    <h2 class="section-title" id="dashboard-links"><?= escape(trans('common.quick_links')) ?></h2>
    <div class="button-row">
<?php foreach ($links as [$path, $labelKey]): ?>
        <a class="button button-secondary" href="<?= escape(url($path)) ?>"><?= escape(trans($labelKey)) ?></a>
<?php endforeach; ?>
    </div>
</section>
