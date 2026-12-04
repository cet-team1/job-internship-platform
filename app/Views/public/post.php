<?php
/**
 * Post details (FR7). A Closed post is marked Closed and has no Apply
 * (D-Q27, Post details). The actions sit in the header, so a long
 * description doesn't push them off the screen. The student's Save or
 * Unsave (FR10) is in the same row; save.js shows it once it is ready.
 * data-type gives the type chip its colour and icon, as on the post cards.
 *
 * @var array<string, string>     $post       as PostController@show prepares it
 * @var bool                      $isClosed
 * @var string|null               $loginUrl   for a guest, once the login page exists
 * @var string|null               $applyUrl   for a student who may apply (FR8)
 * @var bool                      $hasApplied the student already applied
 * @var array<string, mixed>|null $save       for a student: saved, closed and the
 *                                            two API paths (Save Closed)
 */

// Label key => [value, icon]; the type comes first, as a chip.
$facts = [
    'public.browse.category' => [$post['category'], 'tag'],
    'public.browse.location' => [$post['location'], 'pin'],
    'public.post.deadline'   => [$post['deadline'], 'calendar'],
];
?>
<article class="post-details" data-type="<?= escape($post['type_value']) ?>">
    <header class="post-details-header">
        <h1 dir="auto"><?= escape($post['title']) ?></h1>
        <p class="post-company" dir="auto"><?= escape($post['company_name']) ?></p>
<?php if ($isClosed): ?>
        <p><span class="badge"><?= escape(trans('post_status.closed')) ?></span></p>
        <p><?= escape(trans('public.post.closed_note')) ?></p>
<?php else: ?>
        <p><span class="badge badge-open"><?= escape(trans('post_status.open')) ?></span></p>
<?php endif; ?>
<?php if ($hasApplied): ?>
        <p><?= escape(trans('student.apply.already')) ?></p>
<?php endif; ?>
<?php if ($loginUrl !== null || $applyUrl !== null || $save !== null): ?>
        <div class="post-actions">
<?php if ($loginUrl !== null): ?>
            <a class="button button-primary" href="<?= escape($loginUrl) ?>"><?= escape(trans('public.post.login_to_apply')) ?></a>
<?php endif; ?>
<?php if ($applyUrl !== null): ?>
            <a class="button button-primary" href="<?= escape($applyUrl) ?>"><?= escape(trans('student.apply.button')) ?></a>
<?php endif; ?>
<?php if ($save !== null): ?>
            <button class="button button-secondary" type="button" hidden data-save-path="<?= escape($save['save_path']) ?>" data-unsave-path="<?= escape($save['unsave_path']) ?>" data-saved="<?= $save['saved'] ? 'true' : 'false' ?>"<?= $save['closed'] ? ' data-closed' : '' ?>><?= escape(trans($save['saved'] ? 'student.saved.unsave' : 'student.saved.save')) ?></button>
<?php endif; ?>
        </div>
<?php endif; ?>
    </header>

    <dl class="post-facts">
        <div>
            <dt><?= escape(trans('public.browse.type')) ?></dt>
            <dd>
                <span class="post-type">
                    <?= View::partial('partials/icon', ['name' => 'briefcase']) ?>
                    <?= View::partial('partials/icon', ['name' => 'cap']) ?>
                    <?= escape($post['type']) ?>
                </span>
            </dd>
        </div>
<?php foreach ($facts as $labelKey => [$value, $icon]): ?>
        <div>
            <dt><?= escape(trans($labelKey)) ?></dt>
            <dd class="post-fact"><?= View::partial('partials/icon', ['name' => $icon]) ?> <?= escape($value) ?></dd>
        </div>
<?php endforeach; ?>
    </dl>

    <section class="card" aria-labelledby="post-description">
        <h2 id="post-description"><?= escape(trans('public.post.description')) ?></h2>
        <p class="post-description" dir="auto"><?= escape($post['description']) ?></p>
    </section>
</article>
