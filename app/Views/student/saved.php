<?php
/**
 * Saved Jobs (FR10): the student's saved posts, Closed ones too, marked by
 * their badge (D-Q27). save.js removes a card after Unsave and keeps the
 * count and the two empty texts right (Saved Jobs).
 *
 * @var string                       $title
 * @var list<array<string, mixed>>   $posts as SavedPostController@index prepares them
 * @var Pagination                   $pagination
 */

$total = $pagination->toArray()['total'];
?>
<div class="page-head">
    <div class="page-head-text">
        <h1><?= escape($title) ?></h1>
    </div>
</div>

<p class="results-count" id="saved-count" role="status" tabindex="-1" data-total="<?= $total ?>"><?= escape($total === 0 ? trans('student.saved.none') : trans('student.saved.count', ['count' => $total])) ?></p>

<p id="saved-browse"<?= $total === 0 ? '' : ' hidden' ?>><a class="button button-primary" href="<?= escape(url('/posts')) ?>"><?= escape(trans('nav.browse')) ?></a></p>

<p id="saved-page-empty"<?= $total > 0 && $posts === [] ? '' : ' hidden' ?>><?= escape(trans('student.saved.page_empty')) ?></p>

<div class="cards" id="saved-list">
<?php foreach ($posts as $post): ?>
<?= View::partial('partials/post-card', ['post' => $post]) ?>
<?php endforeach; ?>
</div>

<div id="saved-pagination">
<?= View::partial('partials/pagination', ['pagination' => $pagination, 'path' => '/student/saved']) ?>
</div>
