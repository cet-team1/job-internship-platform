<?php
/**
 * View Applicants & Update Status (FR9, D-Q21): the applications to the
 * company's posts, newest first, 10 per page, optionally of one post. The
 * filter is a plain GET form, so it works without JavaScript.
 *
 * @var string                     $title
 * @var int|null                   $postId     the filtered post, or null
 * @var array<int, string>         $posts      the company's posts, job_id => title
 * @var list<array<string, mixed>> $applicants as ApplicantController::present() prepares them
 * @var Pagination                 $pagination
 */

$total = $pagination->toArray()['total'];
?>
<div class="page-head">
    <div class="page-head-text">
        <h1><?= escape($title) ?></h1>
    </div>
</div>

<?php if ($posts !== []): ?>
<form class="field-row" method="get" action="<?= escape(url('/company/applicants')) ?>">
    <div class="field">
        <label class="field-label" for="filter-post"><?= escape(trans('common.post')) ?></label>
        <select class="field-control" id="filter-post" name="post">
            <option value=""><?= escape(trans('company.applicants.all_posts')) ?></option>
<?php foreach ($posts as $id => $postTitle): ?>
            <option value="<?= (int) $id ?>"<?= $id === $postId ? ' selected' : '' ?>><?= escape($postTitle) ?></option>
<?php endforeach; ?>
        </select>
    </div>
    <button class="button button-secondary"><?= escape(trans('company.applicants.show')) ?></button>
</form>
<?php endif; ?>

<?php if ($postId !== null): ?>
<p class="results-count" dir="auto"><?= escape(trans('company.applicants.for_post', ['title' => $posts[$postId]])) ?></p>
<?php endif; ?>

<?php if ($total === 0): ?>
<p><?= escape(trans($postId === null ? 'company.applicants.none' : 'company.applicants.none_post')) ?></p>
<?php elseif ($applicants === []): ?>
<p><?= escape(trans('company.applicants.page_empty')) ?></p>
<?php else: ?>
<?= View::partial('partials/applicant-table', ['applicants' => $applicants]) ?>
<?php endif; ?>

<?= View::partial('partials/pagination', [
    'pagination' => $pagination,
    'path'       => '/company/applicants',
    'query'      => $postId === null ? null : ['post' => $postId],
]) ?>
