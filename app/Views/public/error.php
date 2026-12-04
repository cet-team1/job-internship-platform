<?php
/**
 * The error pages: 403, 404, 413 and 500 (Pages, Section 16), as one centred
 * panel. error-plain.php stays the fallback when the layout itself fails.
 *
 * @var string $title
 * @var string $message
 */
?>
<div class="card error-card">
    <h1><?= escape($title) ?></h1>
    <p><?= escape($message) ?></p>
<?php if (Router::isBuilt('/')): ?>
    <p><a class="button button-primary" href="<?= escape(url('/')) ?>"><?= escape(trans('common.back_home')) ?></a></p>
<?php endif; ?>
</div>
