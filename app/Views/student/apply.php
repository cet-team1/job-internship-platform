<?php
/**
 * Apply for Job (FR8): the student chooses one of their CVs, the Default CV
 * pre-selected (D-Q18), and may add a cover letter (D-Q22).
 *
 * @var string                      $title
 * @var array<string, mixed>        $post   id, title, company_name, type,
 *                                          type_value, deadline
 * @var array<string, string|array> $fields the controller's field list
 * @var string                      $rules  Validator::clientRules() JSON
 * @var array<string, string|null>  $values entered values
 * @var array<string, string>       $errors field name => message
 * @var array<int, string>          $cvs    cv_id => label
 */
?>
<div class="page-head">
    <div class="page-head-text">
        <h1><?= escape($title) ?></h1>
    </div>
</div>

<div class="apply">
    <section class="card apply-post" data-type="<?= escape($post['type_value']) ?>" aria-label="<?= escape(trans('common.post')) ?>">
        <p class="apply-post-top">
            <span class="post-type">
                <?= View::partial('partials/icon', ['name' => 'briefcase']) ?>
                <?= View::partial('partials/icon', ['name' => 'cap']) ?>
                <?= escape($post['type']) ?>
            </span>
            <span class="post-deadline">
                <?= View::partial('partials/icon', ['name' => 'calendar']) ?>
                <?= escape($post['deadline']) ?>
            </span>
        </p>
        <h2 class="apply-post-title"><a href="<?= escape(url("/posts/{$post['id']}")) ?>" dir="auto"><?= escape($post['title']) ?></a></h2>
        <p class="post-company" dir="auto"><?= escape($post['company_name']) ?></p>
    </section>

    <div class="card">
        <form method="post" action="<?= escape(url("/posts/{$post['id']}/apply")) ?>" novalidate data-rules="<?= escape($rules) ?>">
            <?= csrfField() ?>

            <?= View::partial('partials/field', [
                'name'    => 'cv_id',
                'label'   => trans('student.apply.cv'),
                'rule'    => $fields['cv_id'],
                'value'   => $values['cv_id'] ?? null,
                'error'   => $errors['cv_id'] ?? null,
                'options' => $cvs,
            ]) ?>

            <?= View::partial('partials/field', [
                'name'  => 'cover_letter',
                'label' => trans('student.apply.cover_letter'),
                'rule'  => $fields['cover_letter'],
                'value' => $values['cover_letter'] ?? null,
                'error' => $errors['cover_letter'] ?? null,
            ]) ?>

            <p class="button-row">
                <button type="submit" class="button button-primary"><?= escape(trans('student.apply.submit')) ?></button>
                <a class="button button-secondary" href="<?= escape(url("/posts/{$post['id']}")) ?>"><?= escape(trans('common.cancel')) ?></a>
            </p>
        </form>
    </div>
</div>
