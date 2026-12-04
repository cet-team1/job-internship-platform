<?php
/**
 * Browse Jobs / Internships (FR7). Without JavaScript the filters are a normal
 * GET form; posts.js turns them into a live search.
 *
 * @var string                                                         $title
 * @var array{q: ?string, type: ?string, category: ?string, location: ?string} $filters
 * @var array<string, string>                                          $types      value => label
 * @var array<int, string>                                             $categories ID => name
 * @var array<string, string>                                          $cities     key => name
 * @var list<array<string, string|null>>                               $posts
 * @var Pagination                                                     $pagination
 */

$selects = [
    'type'     => ['public.browse.type', 'public.browse.all_types', $types],
    'category' => ['public.browse.category', 'public.browse.all_categories', $categories],
    'location' => ['public.browse.location', 'public.browse.all_locations', $cities],
];

$total = $pagination->toArray()['total'];

// The page links keep the active filters.
$query = array_filter($filters, static fn (?string $value): bool => $value !== null);

// What posts.js fills in: the same card, empty.
$blankPost = ['url' => Router::isBuilt('/posts/1') ? '' : null]
    + array_fill_keys(['title', 'company_name', 'type', 'type_value', 'category', 'location', 'deadline'], '');
?>
<div class="page-head">
    <div class="page-head-text">
        <h1><?= escape($title) ?></h1>
    </div>
</div>

<form class="post-filters" id="post-filters" method="get" action="<?= escape(url('/posts')) ?>" role="search" aria-label="<?= escape(trans('public.browse.filters')) ?>">
    <div class="field">
        <label class="field-label" for="filter-q"><?= escape(trans('public.browse.search')) ?></label>
        <input class="field-control" type="search" id="filter-q" name="q" value="<?= escape($filters['q']) ?>" dir="auto" placeholder=" " autocomplete="off">
    </div>
<?php foreach ($selects as $name => [$labelKey, $allKey, $options]): ?>
    <div class="field">
        <label class="field-label" for="filter-<?= escape($name) ?>"><?= escape(trans($labelKey)) ?></label>
        <select class="field-control" id="filter-<?= escape($name) ?>" name="<?= escape($name) ?>">
            <option value=""><?= escape(trans($allKey)) ?></option>
<?php foreach ($options as $value => $label): ?>
            <option value="<?= escape($value) ?>"<?= (string) $value === $filters[$name] ? ' selected' : '' ?>><?= escape($label) ?></option>
<?php endforeach; ?>
        </select>
    </div>
<?php endforeach; ?>
    <button class="button button-primary post-filters-submit"><?= escape(trans('public.browse.submit')) ?></button>
</form>

<p class="results-count" id="post-count" role="status" tabindex="-1"><?= escape($total === 0 ? trans('public.browse.none') : trans('public.browse.count', ['count' => $total])) ?></p>

<div class="cards" id="post-list">
<?php foreach ($posts as $post): ?>
<?= View::partial('partials/post-card', ['post' => $post]) ?>
<?php endforeach; ?>
</div>

<div id="post-pagination">
<?= View::partial('partials/pagination', ['pagination' => $pagination, 'path' => '/posts', 'query' => $query]) ?>
</div>

<template id="post-card-template"><?= View::partial('partials/post-card', ['post' => $blankPost]) ?></template>
<template id="icon-previous"><?= View::partial('partials/icon', ['name' => 'previous']) ?></template>
<template id="icon-next"><?= View::partial('partials/icon', ['name' => 'next']) ?></template>
