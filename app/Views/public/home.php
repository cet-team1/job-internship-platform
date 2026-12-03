<?php
/**
 * Home (S1-BE-10, Pages): the newest Open posts as the same cards as Browse
 * Jobs / Internships. The headline, the intro and the links are on the band
 * above, which the layout prints (Home band).
 *
 * @var list<array<string, string|null>> $posts as PostController::present() prepares them
 */
?>
<section aria-labelledby="home-latest">
    <h2 class="section-title" id="home-latest"><?= escape(trans('public.home.latest')) ?></h2>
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
