<?php
/**
 * Student dashboard (Pages): the number of applications per status and of
 * Saved Jobs, the latest applications and the student's pages. Counts and
 * links only; the tiles are not links, as My Applications has no filter.
 *
 * @var string                     $title
 * @var array<string, int>         $counts       status => number, all five
 * @var int                        $savedCount
 * @var list<array<string, mixed>> $applications the latest, as StudentController prepares them
 */

$tiles = [];
foreach ($counts as $status => $count) {
    $tiles[] = ['count' => $count, 'label' => trans("status.$status"), 'status' => $status];
}
$tiles[] = ['count' => $savedCount, 'label' => trans('nav.saved_jobs')];

$links = [
    ['/student/applications', 'nav.student_applications'],
    ['/student/saved', 'nav.saved_jobs'],
    ['/student/profile', 'nav.student_profile'],
];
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
        <h2 class="section-title" id="dashboard-latest"><?= escape(trans('student.dashboard.latest')) ?></h2>
<?php if ($applications !== []): ?>
        <a href="<?= escape(url('/student/applications')) ?>"><?= escape(trans('common.view_all')) ?></a>
<?php endif; ?>
    </div>
<?php if ($applications === []): ?>
    <p><?= escape(trans('student.applications.none')) ?></p>
<?php else: ?>
<?= View::partial('partials/application-table', ['applications' => $applications]) ?>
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
