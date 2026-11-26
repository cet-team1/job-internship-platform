<?php
/**
 * Profile & CV Management (FR4): the student edits their name, phone,
 * university, major, skills and bio. The CVs (FR5) join this page in #13.
 *
 * @var string                      $title
 * @var array<string, string|array> $fields the controller's field list
 * @var string                      $rules  Validator::clientRules() JSON
 * @var array<string, string|null>  $values entered or stored values
 * @var array<string, string>       $errors field name => message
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
?>
<h1><?= escape($title) ?></h1>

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
