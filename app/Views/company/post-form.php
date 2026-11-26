<?php
/**
 * The add and edit form of a post (FR6). Type, category and location come
 * from the fixed lists (D-Q9, D-Q23b); the deadline is today or later
 * (Deadline edits). There is no status field (Edit Closed, Reopen).
 *
 * @var string                      $title
 * @var string                      $action path the form posts to
 * @var string                      $submit label of the submit button
 * @var array<string, string|array> $fields the controller's field list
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
    'title'       => 'company.posts.field_title',
    'type'        => 'company.posts.field_type',
    'category_id' => 'company.posts.field_category',
    'location'    => 'company.posts.field_location',
    'deadline'    => 'company.posts.field_deadline',
    'description' => 'company.posts.field_description',
];
?>
<h1><?= escape($title) ?></h1>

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
        <a class="button button-secondary" href="<?= escape(url('/company/posts')) ?>"><?= escape(trans('common.cancel')) ?></a>
    </p>
</form>
