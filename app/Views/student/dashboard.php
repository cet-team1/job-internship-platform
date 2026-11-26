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

$links = [
    ['/student/applications', 'nav.student_applications'],
    ['/student/saved', 'nav.saved_jobs'],
    ['/student/profile', 'nav.student_profile'],
];
?>
<h1><?= escape($title) ?></h1>

<section aria-labelledby="dashboard-overview">
    <h2 id="dashboard-overview"><?= escape(trans('student.dashboard.overview')) ?></h2>
    <ul class="stat-tiles">
<?php foreach ($counts as $status => $count): ?>
        <li class="stat-tile stat-tile-<?= escape(str_replace('_', '-', $status)) ?>">
            <span class="stat-number"><?= $count ?></span>
            <span class="stat-label"><?= escape(trans("status.$status")) ?></span>
        </li>
<?php endforeach; ?>
        <li class="stat-tile">
            <span class="stat-number"><?= $savedCount ?></span>
            <span class="stat-label"><?= escape(trans('nav.saved_jobs')) ?></span>
        </li>
    </ul>
</section>

<section aria-labelledby="dashboard-latest">
    <h2 id="dashboard-latest"><?= escape(trans('student.dashboard.latest')) ?></h2>
<?php if ($applications === []): ?>
    <p><?= escape(trans('student.applications.none')) ?></p>
<?php else: ?>
<?= View::partial('partials/application-table', ['applications' => $applications]) ?>
    <p><a href="<?= escape(url('/student/applications')) ?>"><?= escape(trans('student.dashboard.view_all')) ?></a></p>
<?php endif; ?>
</section>

<section aria-labelledby="dashboard-links">
    <h2 id="dashboard-links"><?= escape(trans('student.dashboard.links')) ?></h2>
    <div class="button-row">
<?php foreach ($links as [$path, $labelKey]): ?>
        <a class="button button-secondary" href="<?= escape(url($path)) ?>"><?= escape(trans($labelKey)) ?></a>
<?php endforeach; ?>
    </div>
</section>
