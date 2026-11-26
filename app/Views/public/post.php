<?php
/**
 * Post details (FR7). A Closed post is marked Closed and has no Apply
 * (D-Q27, Post details). The actions sit in the header, so a long
 * description doesn't push them off the screen; the student's Apply (#14)
 * and Save (#15) join the same row.
 *
 * @var array<string, string> $post     as PostController@show prepares it
 * @var bool                  $isClosed
 * @var string|null           $loginUrl for a guest, once the login page exists
 */

$facts = [
    'public.browse.type'     => $post['type'],
    'public.browse.category' => $post['category'],
    'public.browse.location' => $post['location'],
    'public.post.deadline'   => $post['deadline'],
];
?>
<article class="post-details">
    <header class="post-details-header">
        <h1 dir="auto"><?= escape($post['title']) ?></h1>
        <p class="post-company" dir="auto"><?= escape($post['company_name']) ?></p>
<?php if ($isClosed): ?>
        <p><span class="badge"><?= escape(trans('post_status.closed')) ?></span></p>
        <p><?= escape(trans('public.post.closed_note')) ?></p>
<?php else: ?>
        <p><span class="badge badge-open"><?= escape(trans('post_status.open')) ?></span></p>
<?php endif; ?>
<?php if ($loginUrl !== null): ?>
        <div class="post-actions">
            <a class="button button-primary" href="<?= escape($loginUrl) ?>"><?= escape(trans('public.post.login_to_apply')) ?></a>
        </div>
<?php endif; ?>
    </header>

    <dl class="post-facts">
<?php foreach ($facts as $labelKey => $value): ?>
        <div>
            <dt><?= escape(trans($labelKey)) ?></dt>
            <dd><?= escape($value) ?></dd>
        </div>
<?php endforeach; ?>
    </dl>

    <h2><?= escape(trans('public.post.description')) ?></h2>
    <p class="post-description" dir="auto"><?= escape($post['description']) ?></p>
</article>
