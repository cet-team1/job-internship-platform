<?php
/**
 * One applicant (FR9, D-Q21): the student's name, the post, the status and
 * its form, then what the application sent (partials/application-details).
 *
 * @var array<string, mixed> $application as ApplicantController::details() prepares it
 * @var list<string>         $statuses    Application::STATUSES
 */
?>
<article class="post-details">
    <header class="post-details-header">
        <h1 dir="auto"><?= escape($application['full_name']) ?></h1>
        <p class="post-company">
            <a href="<?= escape($application['post_url']) ?>" dir="auto"><?= escape($application['title']) ?></a>
        </p>
        <p class="badge-row">
            <?= View::partial('partials/status-badge', ['status' => $application['status'], 'id' => 'application-status']) ?>
<?php if ($application['closed']): ?>
            <span class="badge"><?= escape(trans('post_status.closed')) ?></span>
<?php endif; ?>
        </p>

        <?= View::partial('partials/status-form', [
            'path'     => $application['status_path'],
            'status'   => $application['status'],
            'statuses' => $statuses,
        ]) ?>
    </header>

    <?= View::partial('partials/application-details', ['application' => $application]) ?>
</article>
