<?php
/**
 * One company (FR3, D-Q20): its account's email, status and actions, which
 * go through the user account (D-Q5b), and the Company Profile form (FR4).
 * One page for viewing and editing (Section 16).
 *
 * @var string               $title
 * @var array<string, mixed> $company as AdminCompanyController prepares it
 * @var array<string, mixed> $form    the data of partials/company-form
 */
?>
<article class="post-details">
    <header class="post-details-header">
        <h1 dir="auto"><?= escape($title) ?></h1>
        <p class="badge-row"><?= View::partial('partials/account-badge', ['active' => $company['active']]) ?></p>
        <?= View::partial('partials/account-actions', [
            'userId' => $company['user_id'],
            'active' => $company['active'],
            'isSelf' => false,
            'from'   => AdminUserController::FROM_COMPANY,
        ]) ?>
    </header>

    <dl class="post-facts">
        <div>
            <dt><?= escape(trans('auth.email')) ?></dt>
            <dd dir="ltr"><?= escape($company['email']) ?></dd>
        </div>
    </dl>

    <p><a href="<?= escape($company['account_url']) ?>"><?= escape(trans('admin.companies.view_account')) ?></a></p>

    <div class="card form-card">
        <?= View::partial('partials/company-form', $form) ?>
    </div>
</article>
