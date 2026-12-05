<?php
/**
 * Add user (FR3, D-Q10): the choice of role. Each choice opens that role's
 * registration fields (Admin users); the role can't be changed later.
 *
 * @var string $title
 */

// The icon of each choice, as on Register.
$icons = [User::ROLE_STUDENT => 'cap', User::ROLE_COMPANY => 'briefcase', User::ROLE_ADMIN => 'user'];
?>
<div class="page-head">
    <div class="page-head-text">
        <h1><?= escape($title) ?></h1>
        <p class="page-lead"><?= escape(trans('admin.users.add_intro')) ?></p>
    </div>
</div>

<div class="cards">
<?php foreach (User::ROLES as $role): ?>
    <section class="card choice-card">
        <span class="choice-card-icon"><?= View::partial('partials/icon', ['name' => $icons[$role]]) ?></span>
        <h2><?= escape(trans("admin.users.add_$role")) ?></h2>
        <p><?= escape(trans("admin.users.add_{$role}_text")) ?></p>
        <p><a class="button button-primary" href="<?= escape(url('/admin/users/create', ['role' => $role])) ?>"><?= escape(trans("admin.users.add_$role")) ?></a></p>
    </section>
<?php endforeach; ?>
</div>
