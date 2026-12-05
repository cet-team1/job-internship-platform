<?php
/**
 * Company dashboard (Pages): the number of Open and Closed posts and of
 * applications per status, the latest applicants and links. Counts and
 * links only; the tiles are not links.
 *
 * @var string                       $title
 * @var array{open: int, closed: int} $postCounts  Closed includes Expired (D-Q27)
 * @var array<string, int>           $counts      status => number, all five
 * @var list<array<string, mixed>>   $applicants  the latest, as ApplicantController::present() prepares them
 * @var list<array{0: string, 1: string}> $links  path, label key; only built pages
 */

$tiles = [
    ['count' => $postCounts['open'], 'label' => trans('common.open_posts')],
    ['count' => $postCounts['closed'], 'label' => trans('common.closed_posts')],
];
foreach ($counts as $status => $count) {
    $tiles[] = ['count' => $count, 'label' => trans("status.$status"), 'status' => $status];
}
?>
<div class="page-head">
    <div class="page-head-text">
        <h1><?= escape($title) ?></h1>
    </div>
</div>

<section aria-labelledby="dashboard-overview">
    <h2 class="section-title" id="dashboard-overview"><?= escape(trans('common.overview')) ?></h2>
<?= View::partial('partials/stat-tiles', ['tiles' => $tiles]) ?>
</section>

<section aria-labelledby="dashboard-latest">
    <div class="section-head">
        <h2 class="section-title" id="dashboard-latest"><?= escape(trans('company.dashboard.latest')) ?></h2>
<?php if ($applicants !== []): ?>
        <a href="<?= escape(url('/company/applicants')) ?>"><?= escape(trans('common.view_all')) ?></a>
<?php endif; ?>
    </div>
<?php if ($applicants === []): ?>
    <p><?= escape(trans('company.applicants.none')) ?></p>
<?php else: ?>
<?= View::partial('partials/applicant-table', ['applicants' => $applicants]) ?>
<?php endif; ?>
</section>

<section aria-labelledby="dashboard-links">
    <h2 class="section-title" id="dashboard-links"><?= escape(trans('common.quick_links')) ?></h2>
    <div class="button-row">
<?php foreach ($links as [$path, $labelKey]): ?>
        <a class="button button-secondary" href="<?= escape(url($path)) ?>"><?= escape(trans($labelKey)) ?></a>
<?php endforeach; ?>
    </div>
</section>
