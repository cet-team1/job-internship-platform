<?php
/**
 * The form of a post (FR6): Manage Job Posts (add and edit) and the admin's
 * post page (D-Q20) print it the same way, with the data of
 * CompanyPostController::formData(). Type, category and location come from
 * the fixed lists (D-Q9, D-Q23b); the deadline is today or later (Deadline
 * edits). There is no status field (Edit Closed, Reopen).
 *
 * @var string                      $action path the form posts to
 * @var string                      $submit label of the submit button
 * @var string                      $cancel path of the Cancel link
 * @var array<string, string|array> $fields the post form's field list
 * @var string                      $rules  Validator::clientRules() JSON
 * @var array<string, string|null>  $values entered or stored values
 * @var array<string, string>       $errors field name => message
 * @var array<string, string>       $types      value => label
 * @var array<int, string>          $categories ID => name
 * @var array<string, string>       $cities     key => name
 */

$options = [
    'type'        => $types,
    'category_id' => $categories,
    'location'    => $cities,
];

$labels = [
    'title'       => 'common.posts.field_title',
    'type'        => 'common.posts.field_type',
    'category_id' => 'common.posts.field_category',
    'location'    => 'common.posts.field_location',
    'deadline'    => 'common.posts.field_deadline',
    'description' => 'common.posts.field_description',
];
?>
<form method="post" action="<?= escape(url($action)) ?>" novalidate data-rules="<?= escape($rules) ?>">
    <?= csrfField() ?>

<?php foreach ($fields as $name => $rule): ?>
    <?= View::partial('partials/field', [
        'name'    => $name,
        'label'   => trans($labels[$name]),
        'rule'    => $rule,
        'value'   => $values[$name] ?? null,
        'error'   => $errors[$name] ?? null,
        'options' => $options[$name] ?? [],
    ]) ?>
<?php endforeach; ?>

    <p class="button-row">
        <button type="submit" class="button button-primary"><?= escape($submit) ?></button>
        <a class="button button-secondary" href="<?= escape(url($cancel)) ?>"><?= escape(trans('common.cancel')) ?></a>
    </p>
</form>
