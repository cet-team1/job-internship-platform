<?php
/**
 * The Update Status form (FR9, D-Q6) on the company's applicant page and the
 * admin's application page: one code path for both (Section 16). It is
 * printed hidden and status.js shows it, as the status changes only through
 * Fetch; status.js also updates the badge with the id application-status.
 *
 * @var string       $path     the status API path of the application
 * @var string       $status   the current status
 * @var list<string> $statuses Application::STATUSES
 */
?>
<form class="status-form" id="status-form" hidden data-status-path="<?= escape($path) ?>">
    <div class="field">
        <label class="field-label" for="status-select"><?= escape(trans('common.status')) ?></label>
        <select class="field-control" id="status-select" name="status">
<?php foreach ($statuses as $option): ?>
            <option value="<?= escape($option) ?>"<?= $option === $status ? ' selected' : '' ?>><?= escape(trans("status.$option")) ?></option>
<?php endforeach; ?>
        </select>
    </div>
    <button class="button button-primary"><?= escape(trans('common.update_status')) ?></button>
</form>
