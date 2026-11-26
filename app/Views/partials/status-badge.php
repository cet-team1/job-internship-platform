<?php
/**
 * An application status as its badge (Badges): Submitted grey, Under Review
 * blue, Interview amber, Accepted green, Rejected red; always with the word.
 *
 * @var string $status one of Application::STATUSES
 */

$class = $status === Application::STATUS_SUBMITTED ? 'badge' : 'badge badge-' . str_replace('_', '-', $status);
?>
<span class="<?= escape($class) ?>"><?= escape(trans("status.$status")) ?></span>
