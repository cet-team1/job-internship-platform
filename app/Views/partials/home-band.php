<?php
/**
 * The top of Home (Home hero): the headline, the intro, the search and the
 * links on the light-blue band, beside the student illustration and its
 * pale-blue shapes. The layout prints it, because for a guest the header sits
 * inside the band.
 *
 * The search is a GET form to Browse Jobs / Internships with the same query
 * parameters (FR7, Section 16). Its type and location filters are printed
 * open; home.js puts them behind the Filters button, so they stay usable
 * without JavaScript.
 *
 * @var list<array{0: string, 1: string, 2: string}>                      $links  path, label key, button class
 * @var array{types: array<string, string>, cities: array<string, string>}|null $search null without Browse
 */

$selects = $search === null ? [] : [
    'type'     => ['public.browse.type', 'public.browse.all_types', $search['types']],
    'location' => ['public.browse.location', 'public.browse.all_locations', $search['cities']],
];
?>
<div class="container band-head hero">
    <div class="hero-text">
        <h1 class="band-title"><?= escape(trans('public.home.title')) ?></h1>
        <p class="band-lead"><?= escape(trans('public.home.intro')) ?></p>
<?php if ($search !== null): ?>
        <form class="hero-search" id="hero-search" method="get" action="<?= escape(url('/posts')) ?>" role="search" aria-label="<?= escape(trans('public.browse.filters')) ?>">
            <label class="hero-search-label" for="hero-q"><?= escape(trans('public.browse.search')) ?></label>
            <div class="hero-search-bar">
                <div class="hero-search-input">
                    <?= View::partial('partials/icon', ['name' => 'search']) ?>
                    <input class="field-control" type="search" id="hero-q" name="q" dir="auto" placeholder="<?= escape(trans('public.home.search_placeholder')) ?>" autocomplete="off">
                </div>
                <button class="button button-secondary hero-filters-toggle" type="button" id="hero-filters-toggle" aria-expanded="true" aria-controls="hero-filters" hidden>
                    <?= View::partial('partials/icon', ['name' => 'filter']) ?>
                    <?= escape(trans('public.home.filters')) ?>
                </button>
                <button class="button button-primary hero-search-submit"><?= escape(trans('public.browse.submit')) ?></button>
            </div>
            <div class="hero-filters" id="hero-filters">
<?php foreach ($selects as $name => [$labelKey, $allKey, $options]): ?>
                <div class="field">
                    <label class="field-label" for="hero-<?= escape($name) ?>"><?= escape(trans($labelKey)) ?></label>
                    <select class="field-control" id="hero-<?= escape($name) ?>" name="<?= escape($name) ?>">
                        <option value=""><?= escape(trans($allKey)) ?></option>
<?php foreach ($options as $value => $label): ?>
                        <option value="<?= escape($value) ?>"><?= escape($label) ?></option>
<?php endforeach; ?>
                    </select>
                </div>
<?php endforeach; ?>
            </div>
        </form>
<?php endif; ?>
<?php if ($links !== []): ?>
        <div class="button-row hero-links">
<?php foreach ($links as [$path, $labelKey, $class]): ?>
            <a class="button <?= escape($class) ?>" href="<?= escape(url($path)) ?>"><?= escape(trans($labelKey)) ?></a>
<?php endforeach; ?>
        </div>
<?php endif; ?>
    </div>
    <div class="hero-visual">
        <img class="hero-art" src="<?= escape(asset('img/home-student.svg')) ?>" alt="" width="480" height="400">
    </div>
</div>
