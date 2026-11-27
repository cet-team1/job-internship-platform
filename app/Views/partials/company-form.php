<?php
/**
 * The Company Profile form (FR4, D-Q14): the company's name, city, website,
 * description and logo, and its contact person's name and phone. Company
 * Profile and the admin's company page (FR3) print it the same way, with the
 * data of CompanyController::formData(). An empty logo field keeps the
 * current logo.
 *
 * @var string                      $action    the form's URL path
 * @var array<string, string|array> $fields    the profile form's field list
 * @var array<string, array>        $logoFiles the form's file field
 * @var string                      $rules     Validator::clientRules() JSON
 * @var array<string, string|null>  $values    entered or stored values
 * @var array<string, string>       $errors    field name => message
 * @var array<string, string>       $cities    city key => name (D-Q23b)
 * @var array{url: string, alt: string}|null $logo the stored logo
 */

$labels = [
    'company_name' => 'auth.company_name',
    'city'         => 'auth.city',
    'website'      => 'company.profile.website',
    'description'  => 'company.profile.description',
    'full_name'    => 'auth.full_name',
    'phone'        => 'auth.phone',
];

$autocomplete = [
    'company_name' => 'organization',
    'website'      => 'url',
    'full_name'    => 'name',
    'phone'        => 'tel',
];
?>
<form method="post" action="<?= escape(url($action)) ?>" enctype="multipart/form-data" novalidate data-rules="<?= escape($rules) ?>">
    <?= csrfField() ?>

    <fieldset class="form-group">
        <legend class="form-group-title"><?= escape(trans('company.profile.company_heading')) ?></legend>

<?php foreach (['company_name', 'city', 'website', 'description'] as $name): ?>
        <?= View::partial('partials/field', [
            'name'         => $name,
            'label'        => trans($labels[$name]),
            'rule'         => $fields[$name],
            'value'        => $values[$name] ?? null,
            'error'        => $errors[$name] ?? null,
            'options'      => $name === 'city' ? $cities : null,
            'autocomplete' => $autocomplete[$name] ?? null,
        ]) ?>
<?php endforeach; ?>

        <div class="logo-preview">
            <p class="field-label"><?= escape(trans('company.profile.current_logo')) ?></p>
<?php if ($logo === null): ?>
            <p><?= escape(trans('company.profile.no_logo')) ?></p>
<?php else: ?>
            <img class="logo-image" src="<?= escape($logo['url']) ?>" alt="<?= escape($logo['alt']) ?>">
<?php endif; ?>
        </div>

        <?= View::partial('partials/field', [
            'name'  => 'logo',
            'label' => trans('company.profile.logo'),
            'rule'  => $logoFiles['logo'],
            'error' => $errors['logo'] ?? null,
            'hint'  => trans('company.profile.logo_hint'),
        ]) ?>
    </fieldset>

    <fieldset class="form-group">
        <legend class="form-group-title"><?= escape(trans('company.profile.contact_heading')) ?></legend>

<?php foreach (['full_name', 'phone'] as $name): ?>
        <?= View::partial('partials/field', [
            'name'         => $name,
            'label'        => trans($labels[$name]),
            'rule'         => $fields[$name],
            'value'        => $values[$name] ?? null,
            'error'        => $errors[$name] ?? null,
            'autocomplete' => $autocomplete[$name] ?? null,
        ]) ?>
<?php endforeach; ?>
    </fieldset>

    <p><button type="submit" class="button button-primary"><?= escape(trans('company.profile.save')) ?></button></p>
</form>
