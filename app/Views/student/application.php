<?php
/**
 * One application (FR9): the post, its status, the CV and cover letter that
 * were sent, and the Timeline, oldest first. The Timeline is shown to the
 * student only, without who made each change (Section 16).
 *
 * @var array<string, mixed>                                              $application as StudentController@application prepares it
 * @var list<array{status: string, changed_at: string, datetime: string}> $timeline
 */
?>
<article class="post-details">
    <header class="post-details-header">
        <h1 dir="auto"><?= escape($application['title']) ?></h1>
        <p class="post-company" dir="auto"><?= escape($application['company_name']) ?></p>
        <p class="badge-row">
            <?= View::partial('partials/status-badge', ['status' => $application['status']]) ?>
<?php if ($application['closed']): ?>
            <span class="badge"><?= escape(trans('post_status.closed')) ?></span>
<?php endif; ?>
        </p>
    </header>

    <dl class="post-facts">
        <div>
            <dt><?= escape(trans('public.browse.type')) ?></dt>
            <dd><?= escape($application['type']) ?></dd>
        </div>
        <div>
            <dt><?= escape(trans('student.applications.applied')) ?></dt>
            <dd><?= escape($application['applied']) ?></dd>
        </div>
        <div>
            <dt><?= escape(trans('student.apply.cv')) ?></dt>
            <dd><a href="<?= escape($application['cv_url']) ?>" dir="auto"><?= escape($application['cv_name']) ?></a></dd>
        </div>
    </dl>

    <p><a class="button button-secondary" href="<?= escape($application['post_url']) ?>"><?= escape(trans('student.applications.view_post')) ?></a></p>

    <h2><?= escape(trans('student.apply.cover_letter')) ?></h2>
<?php if ($application['cover_letter'] === null): ?>
    <p><?= escape(trans('student.applications.no_cover_letter')) ?></p>
<?php else: ?>
    <p class="post-description" dir="auto"><?= escape($application['cover_letter']) ?></p>
<?php endif; ?>

    <h2><?= escape(trans('student.applications.timeline')) ?></h2>
    <ol class="timeline">
<?php foreach ($timeline as $step): ?>
        <li>
            <?= View::partial('partials/status-badge', ['status' => $step['status']]) ?>
            <time datetime="<?= escape(str_replace(' ', 'T', $step['datetime'])) ?>"><?= escape($step['changed_at']) ?></time>
        </li>
<?php endforeach; ?>
    </ol>
</article>
