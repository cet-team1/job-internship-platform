<?php
/**
 * Register (FR1): the choice between a student and a company account.
 */
?>
<h1><?= escape(trans('auth.register_title')) ?></h1>
<p><?= escape(trans('auth.register_intro')) ?></p>

<div class="cards">
    <section class="card">
        <h2><?= escape(trans('auth.register_student_title')) ?></h2>
        <p><?= escape(trans('auth.register_student_text')) ?></p>
        <p><a class="button button-primary" href="<?= escape(url('/register/student')) ?>"><?= escape(trans('auth.register_student_title')) ?></a></p>
    </section>
    <section class="card">
        <h2><?= escape(trans('auth.register_company_title')) ?></h2>
        <p><?= escape(trans('auth.register_company_text')) ?></p>
        <p><a class="button button-primary" href="<?= escape(url('/register/company')) ?>"><?= escape(trans('auth.register_company_title')) ?></a></p>
    </section>
</div>

<p><?= escape(trans('auth.have_account')) ?> <a href="<?= escape(url('/login')) ?>"><?= escape(trans('nav.login')) ?></a></p>
