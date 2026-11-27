<?php
/**
 * The add and edit page of a post (FR6): the shared post form.
 *
 * @var string               $title
 * @var array<string, mixed> $form the data of partials/post-form
 */
?>
<h1><?= escape($title) ?></h1>

<?= View::partial('partials/post-form', $form) ?>
