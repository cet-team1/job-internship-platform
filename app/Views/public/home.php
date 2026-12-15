<?php
/**
 * Home (S1-BE-10, Pages), below the band that the layout prints (Home band):
 * How it works, the newest Open posts as the same cards as Browse Jobs /
 * Internships, why use the platform, and a call to register for a guest.
 *
 * How it works holds one journey, the student's; another journey can sit
 * beside it as a second .journey block.
 *
 * @var list<array<string, string|null>> $posts       as PostController::present() prepares them
 * @var bool                             $hasBrowse   Browse Jobs / Internships exists
 * @var bool                             $hasRegister a guest, and Register exists
 * @var bool                             $hasLogin    a guest, and Login exists
 */

// Icon and translation key of each step, in order.
$studentSteps = [
    ['user', 'profile'],
    ['search', 'explore'],
    ['file', 'apply'],
    ['progress', 'track'],
];

// Only what the platform does (D-Q16, D-Q23b, D-Q24).
$benefits = [
    ['briefcase', 'types'],
    ['file', 'cv'],
    ['language', 'language'],
];
?>
<section class="home-section" aria-labelledby="home-how">
    <div class="home-section-head">
        <h2 id="home-how"><?= escape(trans('public.home.how_title')) ?></h2>
        <p class="page-lead"><?= escape(trans('public.home.how_lead')) ?></p>
    </div>
    <div class="journeys">
        <div class="journey">
            <h3 class="journey-title">
                <span class="journey-icon"><?= View::partial('partials/icon', ['name' => 'cap']) ?></span>
                <?= escape(trans('public.home.for_students')) ?>
            </h3>
            <ol class="steps">
<?php foreach ($studentSteps as $index => [$icon, $key]): ?>
                <li class="step">
                    <span class="step-icon"><?= View::partial('partials/icon', ['name' => $icon]) ?></span>
                    <p class="step-number"><?= escape(trans('public.home.step', ['number' => $index + 1])) ?></p>
                    <h4 class="step-title"><?= escape(trans("public.home.step_{$key}")) ?></h4>
                    <p class="step-text"><?= escape(trans("public.home.step_{$key}_text")) ?></p>
                </li>
<?php endforeach; ?>
            </ol>
        </div>
    </div>
</section>

<section class="home-section" aria-labelledby="home-latest">
    <div class="home-section-head section-head">
        <h2 id="home-latest"><?= escape(trans('public.home.latest')) ?></h2>
<?php if ($hasBrowse && $posts !== []): ?>
        <a class="home-more" href="<?= escape(url('/posts')) ?>"><?= escape(trans('common.view_all')) ?></a>
<?php endif; ?>
    </div>
<?php if ($posts === []): ?>
    <p class="home-empty"><?= escape(trans('public.home.none')) ?></p>
<?php else: ?>
    <div class="cards">
<?php foreach ($posts as $post): ?>
<?= View::partial('partials/post-card', ['post' => $post, 'headingLevel' => 3]) ?>
<?php endforeach; ?>
    </div>
<?php endif; ?>
</section>

<section class="home-section" aria-labelledby="home-why">
    <div class="home-section-head">
        <h2 id="home-why"><?= escape(trans('public.home.why_title')) ?></h2>
    </div>
    <ul class="benefits">
<?php foreach ($benefits as [$icon, $key]): ?>
        <li class="benefit">
            <span class="step-icon"><?= View::partial('partials/icon', ['name' => $icon]) ?></span>
            <div>
                <h3 class="benefit-title"><?= escape(trans("public.home.why_{$key}")) ?></h3>
                <p class="benefit-text"><?= escape(trans("public.home.why_{$key}_text")) ?></p>
            </div>
        </li>
<?php endforeach; ?>
    </ul>
</section>

<?php if ($hasRegister): ?>
<section class="home-section home-cta" aria-labelledby="home-cta">
    <div>
        <h2 id="home-cta"><?= escape(trans('public.home.cta_title')) ?></h2>
        <p class="home-cta-text"><?= escape(trans('public.home.cta_text')) ?></p>
    </div>
    <div class="button-row">
        <a class="button button-primary" href="<?= escape(url('/register')) ?>"><?= escape(trans('public.home.cta_register')) ?></a>
<?php if ($hasLogin): ?>
        <a class="button button-secondary" href="<?= escape(url('/login')) ?>"><?= escape(trans('nav.login')) ?></a>
<?php endif; ?>
    </div>
</section>
<?php endif; ?>
