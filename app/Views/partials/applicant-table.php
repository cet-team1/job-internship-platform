<?php
/**
 * The applications to a company's posts as a table (FR9): View Applicants
 * and the Company dashboard. On phones each row is a card (Phone tables). A
 * Closed post is marked next to its title, apart from the status (D-Q27).
 *
 * @var list<array<string, mixed>> $applicants as ApplicantController::present() prepares them
 */

$columns = [
    'applicant' => trans('company.applicants.column_applicant'),
    'email'     => trans('auth.email'),
    'post'      => trans('common.post'),
    'applied'   => trans('common.applied_on'),
    'status'    => trans('common.status'),
];
?>
<table class="table">
    <thead>
        <tr>
<?php foreach ($columns as $label): ?>
            <th scope="col"><?= escape($label) ?></th>
<?php endforeach; ?>
        </tr>
    </thead>
    <tbody>
<?php foreach ($applicants as $applicant): ?>
        <tr>
            <td data-label="<?= escape($columns['applicant']) ?>">
                <a href="<?= escape($applicant['url']) ?>" dir="auto"><?= escape($applicant['full_name']) ?></a>
            </td>
            <td data-label="<?= escape($columns['email']) ?>"><span dir="ltr"><?= escape($applicant['email']) ?></span></td>
            <td data-label="<?= escape($columns['post']) ?>">
                <span dir="auto"><?= escape($applicant['title']) ?></span>
<?php if ($applicant['closed']): ?>
                <span class="badge"><?= escape(trans('post_status.closed')) ?></span>
<?php endif; ?>
            </td>
            <td data-label="<?= escape($columns['applied']) ?>"><?= escape($applicant['applied']) ?></td>
            <td data-label="<?= escape($columns['status']) ?>"><?= View::partial('partials/status-badge', ['status' => $applicant['status']]) ?></td>
        </tr>
<?php endforeach; ?>
    </tbody>
</table>
