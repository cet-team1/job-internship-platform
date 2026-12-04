<?php
/**
 * One application (FR9): the post, its status, the CV and cover letter that
 * were sent, and the Timeline, oldest first. The Timeline is shown to the
 * student only, without who made each change (Section 16). data-type gives
 * the type chip its colour and icon, as on the post cards.
 *
 * @var array<string, mixed>                                              $application as StudentController@application prepares it
 * @var list<array{status: string, changed_at: string, datetime: string}> $timeline
 */
?>
<article class="post-details" data-type="<?= escape($application['type_value']) ?>">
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
            <dd>
                <span class="post-type">
                    <?= View::partial('partials/icon', ['name' => 'briefcase']) ?>
                    <?= View::partial('partials/icon', ['name' => 'cap']) ?>
                    <?= escape($application['type']) ?>
                </span>
            </dd>
        </div>
        <div>
            <dt><?= escape(trans('common.applied_on')) ?></dt>
            <dd><?= escape($application['applied']) ?></dd>
        </div>
        <div>
            <dt><?= escape(trans('student.apply.cv')) ?></dt>
            <dd class="post-fact"><?= View::partial('partials/icon', ['name' => 'file']) ?> <a href="<?= escape($application['cv_url']) ?>" dir="auto"><?= escape($application['cv_name']) ?></a></dd>
        </div>
    </dl>

    <p><a class="button button-secondary" href="<?= escape($application['post_url']) ?>"><?= escape(trans('student.applications.view_post')) ?></a></p>

    <section class="card" aria-labelledby="application-cover-letter">
        <h2 id="application-cover-letter"><?= escape(trans('student.apply.cover_letter')) ?></h2>
<?php if ($application['cover_letter'] === null): ?>
        <p><?= escape(trans('common.no_cover_letter')) ?></p>
<?php else: ?>
        <p class="post-description" dir="auto"><?= escape($application['cover_letter']) ?></p>
<?php endif; ?>
    </section>

    <section aria-labelledby="application-timeline">
        <h2 id="application-timeline"><?= escape(trans('student.applications.timeline')) ?></h2>
        <ol class="timeline">
<?php foreach ($timeline as $step): ?>
            <li>
                <?= View::partial('partials/status-badge', ['status' => $step['status']]) ?>
                <time datetime="<?= escape(str_replace(' ', 'T', $step['datetime'])) ?>"><?= escape($step['changed_at']) ?></time>
            </li>
<?php endforeach; ?>
        </ol>
    </section>
</article>
