<?php
/**
 * The top of Home (Home band): the headline, the intro and the links, on the
 * deep blue band. The layout prints it, because for a guest the header sits
 * inside the band.
 *
 * @var list<array{0: string, 1: string, 2: string}> $links path, label key, button class
 */
?>
<div class="container band-head">
    <h1 class="band-title"><?= escape(trans('public.home.title')) ?></h1>
    <p class="band-lead"><?= escape(trans('public.home.intro')) ?></p>
<?php if ($links !== []): ?>
    <div class="button-row">
<?php foreach ($links as [$path, $labelKey, $class]): ?>
        <a class="button <?= escape($class) ?>" href="<?= escape(url($path)) ?>">
<?php if ($path === '/posts'): ?>
            <?= View::partial('partials/icon', ['name' => 'search']) ?>
<?php endif; ?>
            <?= escape(trans($labelKey)) ?>
        </a>
<?php endforeach; ?>
    </div>
<?php endif; ?>
</div>
