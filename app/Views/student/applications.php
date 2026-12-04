<?php
/**
 * My Applications & Status (FR9): the student's applications, newest first,
 * 10 per page. Each title opens the application with its Timeline.
 *
 * @var string                     $title
 * @var list<array<string, mixed>> $applications as StudentController prepares them
 * @var Pagination                 $pagination
 */

$total = $pagination->toArray()['total'];
?>
<div class="page-head">
    <div class="page-head-text">
        <h1><?= escape($title) ?></h1>
    </div>
</div>

<?php if ($total === 0): ?>
<p><?= escape(trans('student.applications.none')) ?></p>
<p><a class="button button-primary" href="<?= escape(url('/posts')) ?>"><?= escape(trans('nav.browse')) ?></a></p>
<?php elseif ($applications === []): ?>
<p><?= escape(trans('student.applications.page_empty')) ?></p>
<?php else: ?>
<?= View::partial('partials/application-table', ['applications' => $applications]) ?>
<?php endif; ?>

<?= View::partial('partials/pagination', ['pagination' => $pagination, 'path' => '/student/applications']) ?>
