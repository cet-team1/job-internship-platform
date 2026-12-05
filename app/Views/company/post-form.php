<?php
/**
 * The add and edit page of a post (FR6): the shared post form.
 *
 * @var string               $title
 * @var array<string, mixed> $form the data of partials/post-form
 */
?>
<div class="page-head">
    <div class="page-head-text">
        <h1><?= escape($title) ?></h1>
    </div>
</div>

<div class="card form-card">
    <?= View::partial('partials/post-form', $form) ?>
</div>
