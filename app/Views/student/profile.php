<?php
/**
 * Profile & CV Management: the student edits their name, phone, university,
 * major, skills and bio (FR4), and uploads, downloads, sets the Default CV
 * of and deletes their CVs (FR5, D-Q18). Delete asks first (Confirmation).
 *
 * @var string                      $title
 * @var array<string, string|array> $fields  the profile form's field list
 * @var string                      $rules   Validator::clientRules() JSON
 * @var array<string, string|null>  $values  entered or stored values
 * @var array<string, string>       $errors  field name => message
 * @var array<string, array>        $cvFiles the upload form's file field
 * @var string                      $cvRules Validator::clientRules() JSON
 * @var string|null                 $cvError message of a refused upload
 * @var list<array<string, mixed>>  $cvs     a page of Cv::paginateForStudent()
 * @var Pagination                  $pagination
 */

$labels = [
    'full_name'  => 'auth.full_name',
    'phone'      => 'auth.phone',
    'university' => 'student.profile.university',
    'major'      => 'student.profile.major',
    'skills'     => 'student.profile.skills',
    'bio'        => 'student.profile.bio',
];

$autocomplete = [
    'full_name' => 'name',
    'phone'     => 'tel',
];

$columns = [
    'file'     => trans('student.cvs.column_file'),
    'uploaded' => trans('student.cvs.column_uploaded'),
    'default'  => trans('student.cvs.column_default'),
    'actions'  => trans('student.cvs.column_actions'),
];
?>
<div class="page-head">
    <div class="page-head-text">
        <h1><?= escape($title) ?></h1>
    </div>
</div>

<section class="card" aria-labelledby="profile-heading">
    <h2 id="profile-heading"><?= escape(trans('student.profile.heading')) ?></h2>

    <form method="post" action="<?= escape(url('/student/profile')) ?>" novalidate data-rules="<?= escape($rules) ?>">
        <?= csrfField() ?>

<?php foreach ($fields as $name => $rule): ?>
        <?= View::partial('partials/field', [
            'name'         => $name,
            'label'        => trans($labels[$name]),
            'rule'         => $rule,
            'value'        => $values[$name] ?? null,
            'error'        => $errors[$name] ?? null,
            'autocomplete' => $autocomplete[$name] ?? null,
        ]) ?>
<?php endforeach; ?>

        <p><button type="submit" class="button button-primary"><?= escape(trans('student.profile.save')) ?></button></p>
    </form>
</section>

<section class="card" aria-labelledby="cvs-heading">
    <h2 id="cvs-heading"><?= escape(trans('student.cvs.heading')) ?></h2>

    <form class="field-row" method="post" action="<?= escape(url('/student/cvs/upload')) ?>" enctype="multipart/form-data" novalidate data-rules="<?= escape($cvRules) ?>">
        <?= csrfField() ?>

        <?= View::partial('partials/field', [
            'name'  => 'cv',
            'label' => trans('student.cvs.field'),
            'rule'  => $cvFiles['cv'],
            'error' => $cvError,
            'hint'  => trans('student.cvs.hint'),
        ]) ?>

        <button type="submit" class="button button-primary"><?= escape(trans('student.cvs.upload')) ?></button>
    </form>

<?php if ($pagination->toArray()['total'] === 0): ?>
    <p><?= escape(trans('student.cvs.none')) ?></p>
<?php elseif ($cvs !== []): ?>
    <table class="table">
        <thead>
            <tr>
<?php foreach ($columns as $label): ?>
                <th scope="col"><?= escape($label) ?></th>
<?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
<?php foreach ($cvs as $cv): ?>
            <tr>
                <td data-label="<?= escape($columns['file']) ?>">
                    <a href="<?= escape(url("/cvs/{$cv['cv_id']}")) ?>" dir="auto"><?= escape($cv['file_name']) ?></a>
                </td>
                <td data-label="<?= escape($columns['uploaded']) ?>"><?= escape(formatDate($cv['uploaded_at'], true)) ?></td>
                <td data-label="<?= escape($columns['default']) ?>">
<?php if ((int) $cv['is_default'] === 1): ?>
                    <span class="badge"><?= escape(trans('student.cvs.default')) ?></span>
<?php else: ?>
                    <form method="post" action="<?= escape(url("/student/cvs/{$cv['cv_id']}/default")) ?>">
                        <?= csrfField() ?>
                        <button class="button button-secondary"><?= escape(trans('student.cvs.set_default')) ?></button>
                    </form>
<?php endif; ?>
                </td>
                <td data-label="<?= escape($columns['actions']) ?>">
                    <form method="post" action="<?= escape(url("/student/cvs/{$cv['cv_id']}/delete")) ?>" data-confirm="<?= escape(trans('student.cvs.confirm_delete')) ?>">
                        <?= csrfField() ?>
                        <button class="button button-danger"><?= escape(trans('student.cvs.delete')) ?></button>
                    </form>
                </td>
            </tr>
<?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

    <?= View::partial('partials/pagination', ['pagination' => $pagination, 'path' => '/student/profile']) ?>
</section>
