<?php
/**
 * Company Profile: the company edits its name, city, website, description
 * and logo, and its contact person's name and phone (FR4, D-Q14), in the
 * form it shares with the admin's company page.
 *
 * @var string               $title
 * @var array<string, mixed> $form the data of partials/company-form
 */
?>
<div class="page-head">
    <div class="page-head-text">
        <h1><?= escape($title) ?></h1>
    </div>
</div>

<div class="card form-card">
    <?= View::partial('partials/company-form', $form) ?>
</div>
