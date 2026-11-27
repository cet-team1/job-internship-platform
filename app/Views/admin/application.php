<?php
/**
 * One application for the admin (FR12, D-Q20): the same content as the
 * company's applicant page (D-Q21), plus the company and Delete, which asks
 * first (Confirmation). The status form uses the company's API and code path
 * (D-Q6). No Timeline: only the student sees it (Section 16).
 *
 * @var array<string, mixed>          $application as ApplicantController::details() prepares it
 * @var array{name: string, url: string} $company
 * @var string                        $deletePath
 * @var list<string>                  $statuses    Application::STATUSES
 */
?>
<article class="post-details">
    <header class="post-details-header">
        <h1 dir="auto"><?= escape($application['full_name']) ?></h1>
        <p class="post-company">
            <a href="<?= escape($application['post_url']) ?>" dir="auto"><?= escape($application['title']) ?></a>
            ·
            <a href="<?= escape($company['url']) ?>" dir="auto"><?= escape($company['name']) ?></a>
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

        <div class="post-actions">
            <form method="post" action="<?= escape(url($deletePath)) ?>" data-confirm="<?= escape(trans('admin.applications.confirm_delete')) ?>">
                <?= csrfField() ?>
                <button class="button button-danger"><?= escape(trans('admin.applications.delete')) ?></button>
            </form>
        </div>
    </header>

    <?= View::partial('partials/application-details', ['application' => $application]) ?>
</article>
