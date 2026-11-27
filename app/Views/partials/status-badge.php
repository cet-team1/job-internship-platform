<?php
/**
 * An application status as its badge (Badges): Submitted grey, Under Review
 * blue, Interview amber, Accepted green, Rejected red; always with the word.
 * The class is badge-<status> with dashes, which status.js builds the same
 * way; badge-submitted keeps the grey of .badge.
 *
 * @var string      $status one of Application::STATUSES
 * @var string|null $id     an id for the element, e.g. for status.js
 */
?>
<span class="badge badge-<?= escape(str_replace('_', '-', $status)) ?>"<?= isset($id) ? ' id="' . escape($id) . '"' : '' ?>><?= escape(trans("status.$status")) ?></span>
