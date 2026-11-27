<?php
/**
 * Add user (FR3, D-Q10): the choice of role. Each choice opens that role's
 * registration fields (Admin users); the role can't be changed later.
 *
 * @var string $title
 */
?>
<h1><?= escape($title) ?></h1>
<p><?= escape(trans('admin.users.add_intro')) ?></p>

<div class="cards">
<?php foreach (User::ROLES as $role): ?>
    <section class="card">
        <h2><?= escape(trans("admin.users.add_$role")) ?></h2>
        <p><?= escape(trans("admin.users.add_{$role}_text")) ?></p>
        <p><a class="button button-primary" href="<?= escape(url('/admin/users/create', ['role' => $role])) ?>"><?= escape(trans("admin.users.add_$role")) ?></a></p>
    </section>
<?php endforeach; ?>
</div>
