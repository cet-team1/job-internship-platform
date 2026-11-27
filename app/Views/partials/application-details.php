<?php
/**
 * What an application sent (FR9, D-Q21): the date, the CV, the student's
 * contact details and profile, and the cover letter. The company's applicant
 * page and the admin's application page (D-Q20) print it the same way. No
 * Timeline: only the student sees it (Section 16).
 *
 * @var array<string, mixed> $application as ApplicantController::details() prepares it
 */

$notProvided = trans('common.not_provided');

$profile = [
    'student.profile.university' => $application['university'],
    'student.profile.major'      => $application['major'],
    'student.profile.skills'     => $application['skills'],
    'common.bio'                 => $application['bio'],
];
?>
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

<h2><?= escape(trans('common.contact')) ?></h2>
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

<h2><?= escape(trans('common.profile')) ?></h2>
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
