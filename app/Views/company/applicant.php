<?php
/**
 * One applicant (FR9, D-Q21): the student's full profile, the CV and cover
 * letter sent with the application, and the status form. No Timeline: only
 * the student sees it (Section 16). The form is printed hidden and status.js
 * shows it, as the status changes only through Fetch.
 *
 * @var array<string, mixed> $application as ApplicantController@show prepares it
 * @var list<string>         $statuses    Application::STATUSES
 */

$notProvided = trans('company.applicants.not_provided');

$profile = [
    'student.profile.university' => $application['university'],
    'student.profile.major'      => $application['major'],
    'student.profile.skills'     => $application['skills'],
    'company.applicants.bio'     => $application['bio'],
];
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

        <form class="status-form" id="status-form" hidden data-status-path="<?= escape($application['status_path']) ?>">
            <div class="field">
                <label class="field-label" for="status-select"><?= escape(trans('common.status')) ?></label>
                <select class="field-control" id="status-select" name="status">
<?php foreach ($statuses as $status): ?>
                    <option value="<?= escape($status) ?>"<?= $status === $application['status'] ? ' selected' : '' ?>><?= escape(trans("status.$status")) ?></option>
<?php endforeach; ?>
                </select>
            </div>
            <button class="button button-primary"><?= escape(trans('company.applicants.update_status')) ?></button>
        </form>
    </header>

    <dl class="post-facts">
        <div>
            <dt><?= escape(trans('common.applied_on')) ?></dt>
            <dd><?= escape($application['applied']) ?></dd>
        </div>
        <div>
            <dt><?= escape(trans('student.apply.cv')) ?></dt>
            <dd><a href="<?= escape($application['cv_url']) ?>" dir="auto"><?= escape($application['cv_name']) ?></a></dd>
        </div>
    </dl>

    <h2><?= escape(trans('company.applicants.contact')) ?></h2>
    <dl class="post-facts">
        <div>
            <dt><?= escape(trans('auth.email')) ?></dt>
            <dd><a href="mailto:<?= escape($application['email']) ?>" dir="ltr"><?= escape($application['email']) ?></a></dd>
        </div>
        <div>
            <dt><?= escape(trans('auth.phone')) ?></dt>
<?php if ($application['phone'] === null || $application['phone'] === ''): ?>
            <dd><?= escape($notProvided) ?></dd>
<?php else: ?>
            <dd><a href="tel:<?= escape($application['phone']) ?>" dir="ltr"><?= escape($application['phone']) ?></a></dd>
<?php endif; ?>
        </div>
    </dl>

    <h2><?= escape(trans('company.applicants.profile')) ?></h2>
    <dl class="profile-facts">
<?php foreach ($profile as $labelKey => $value): ?>
        <dt><?= escape(trans($labelKey)) ?></dt>
<?php if ($value === null || $value === ''): ?>
        <dd><?= escape($notProvided) ?></dd>
<?php else: ?>
        <dd class="post-description" dir="auto"><?= escape($value) ?></dd>
<?php endif; ?>
<?php endforeach; ?>
    </dl>

    <h2><?= escape(trans('student.apply.cover_letter')) ?></h2>
<?php if ($application['cover_letter'] === null): ?>
    <p><?= escape(trans('common.no_cover_letter')) ?></p>
<?php else: ?>
    <p class="post-description" dir="auto"><?= escape($application['cover_letter']) ?></p>
<?php endif; ?>
</article>
