<?php
/**
 * An account's state as its badge (Badges): Active green, Suspended red;
 * always with the word.
 *
 * @var bool $active
 */
?>
<span class="badge badge-<?= $active ? 'active' : 'suspended' ?>"><?= escape(trans($active ? 'admin.status.active' : 'admin.status.suspended')) ?></span>
