<?php
/**
 * One form field: label, control, hint and error (JS check, Optional fields).
 *
 * A controller keeps its field list in one place and shows a refused form
 * again without a redirect:
 *
 *   $validator = Validator::check($_POST, $fields, $options);
 *
 *   flash(Session::FLASH_ERROR, trans('common.fix_errors'));
 *   View::render('student/profile', [
 *       'scripts' => ['validation'],
 *       'fields'  => $fields,
 *       'rules'   => Validator::clientRules($fields),
 *       'values'  => $validator->values(),
 *       'errors'  => $validator->errors(),
 *   ]);
 *
 * The form tag (with enctype="multipart/form-data" if it sends a file) and a
 * field, whose rule comes from the same list:
 *
 *   <form method="post" novalidate data-rules="<?= escape($rules) ?>">
 *   <?= View::partial('partials/field', ['name' => 'bio', 'rule' => $fields['bio'], ...]) ?>
 *
 * @var string                    $name
 * @var string                    $label
 * @var string|array              $rule    what the field list says: a FIELD_RULES
 *                                         key or a rule array; for a file the
 *                                         array given to clientRules()
 * @var string|int|null           $value   never printed for passwords and files
 * @var string|null               $error   translated message
 * @var array<string|int, string> $options value => label, for type option
 * @var string|null               $hint
 * @var string|null               $autocomplete
 * @var string|null               $id      if the name is on the page twice
 */

$isFile = is_array($rule) && isset($rule['kind']);
$rule = $isFile ? ['type' => 'file'] + $rule : Validator::rule($rule);
$type = $rule['type'] ?? null;
$isSecret = in_array($type, Validator::SECRET_TYPES, true);

// No maxlength: it would cut a pasted text without a word.
[$element, $inputType, $direction] = match (true) {
    $type === 'option'            => ['select', null, null],
    !empty($rule['multiline'])    => ['textarea', null, 'auto'],
    $type === 'file'              => ['input', 'file', null],
    $type === 'date_from_today'   => ['input', 'date', null],
    $type === 'email'             => ['input', 'email', 'ltr'],
    $type === 'phone'             => ['input', 'tel', 'ltr'],
    $type === 'url'               => ['input', 'url', 'ltr'],
    $isSecret                     => ['input', 'password', 'ltr'],
    default                       => ['input', 'text', 'auto'],
};

$id ??= "field-$name";
$value = $isSecret || $isFile ? null : ($value ?? null);
$error ??= null;
$isRequired = !empty($rule['required']);

$hints = $type === 'password' ? [trans('validation.password')] : [];
if (isset($hint)) {
    $hints[] = $hint;
}

$attributes = [
    'class'            => 'field-control',
    'id'               => $id,
    'name'             => $name,
    'type'             => $inputType,
    'value'            => $element === 'input' ? $value : null,
    'accept'           => $isFile ? '.' . implode(',.', array_keys(Upload::KINDS[$rule['kind']]['types'])) : null,
    'dir'              => $direction,
    // Lets style.css see that a field is empty.
    'placeholder'      => $direction === 'auto' ? ' ' : null,
    'rows'             => $element === 'textarea' ? 5 : null,
    'autocomplete'     => $autocomplete ?? null,
    'aria-describedby' => ($hints === [] ? '' : "$id-hint ") . "$id-error",
    'aria-invalid'     => $error === null ? null : 'true',
];

$attributeText = $isRequired ? ' required' : '';
foreach ($attributes as $attribute => $attributeValue) {
    if ($attributeValue !== null) {
        $attributeText .= " $attribute=\"" . escape($attributeValue) . '"';
    }
}
?>
<div class="field">
    <label class="field-label" for="<?= escape($id) ?>">
        <?= escape($label) ?>
<?php if (!$isRequired && $type !== 'password_confirm'): ?>
        <span class="field-optional"><?= escape(trans('common.optional')) ?></span>
<?php endif; ?>
    </label>
<?php if ($element === 'select'): ?>
    <select<?= $attributeText ?>>
        <option value=""><?= escape(trans('common.choose')) ?></option>
<?php foreach ($options ?? [] as $optionValue => $optionLabel): ?>
        <option value="<?= escape($optionValue) ?>"<?= (string) $optionValue === (string) $value ? ' selected' : '' ?>><?= escape($optionLabel) ?></option>
<?php endforeach; ?>
    </select>
<?php elseif ($element === 'textarea'): ?>
    <?php /* The browser drops the first line break, so the value keeps its own. */ ?>
    <textarea<?= $attributeText ?>>
<?= escape($value) ?></textarea>
<?php else: ?>
    <input<?= $attributeText ?>>
<?php endif; ?>
<?php if ($hints !== []): ?>
    <p class="field-hint" id="<?= escape("$id-hint") ?>"><?= escape(implode(' ', $hints)) ?></p>
<?php endif; ?>
    <p class="field-error" id="<?= escape("$id-error") ?>"><?= escape($error) ?></p>
</div>
