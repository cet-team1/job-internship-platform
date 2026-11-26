<?php
/**
 * Home (S1-BE-10, Pages): the intro with its links, then the newest Open
 * posts as the same cards as Browse Jobs / Internships.
 *
 * @var list<array{0: string, 1: string, 2: string}> $links path, label key, button class
 * @var list<array<string, string|null>>             $posts as PostController::present() prepares them
 */
?>
<section class="card home-intro">
    <h1><?= escape(trans('public.home.title')) ?></h1>
    <p><?= escape(trans('public.home.intro')) ?></p>
<?php if ($links !== []): ?>
    <div class="home-links">
<?php foreach ($links as [$path, $labelKey, $class]): ?>
        <a class="button <?= escape($class) ?>" href="<?= escape(url($path)) ?>"><?= escape(trans($labelKey)) ?></a>
<?php endforeach; ?>
    </div>
<?php endif; ?>
</section>

<section aria-labelledby="home-latest">
    <h2 id="home-latest"><?= escape(trans('public.home.latest')) ?></h2>
<?php if ($posts === []): ?>
    <p><?= escape(trans('public.home.none')) ?></p>
<?php else: ?>
    <div class="cards">
<?php foreach ($posts as $post): ?>
<?= View::partial('partials/post-card', ['post' => $post, 'headingLevel' => 3]) ?>
<?php endforeach; ?>
    </div>
<?php endif; ?>
</section>
