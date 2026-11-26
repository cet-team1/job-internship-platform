<?php
/**
 * A student's applications as a table (FR9): My Applications & Status and
 * the Student dashboard. On phones each row is a card (Phone tables). A
 * Closed post is marked next to its title, apart from the status (D-Q27).
 *
 * @var list<array<string, mixed>> $applications as StudentController prepares them
 */

$columns = [
    'post'    => trans('student.applications.column_post'),
    'company' => trans('student.applications.column_company'),
    'type'    => trans('public.browse.type'),
    'applied' => trans('student.applications.applied'),
    'status'  => trans('student.applications.column_status'),
];
?>
<table class="table">
    <thead>
        <tr>
<?php foreach ($columns as $label): ?>
            <th scope="col"><?= escape($label) ?></th>
<?php endforeach; ?>
        </tr>
    </thead>
    <tbody>
<?php foreach ($applications as $application): ?>
        <tr>
            <td data-label="<?= escape($columns['post']) ?>">
                <a href="<?= escape($application['url']) ?>" dir="auto"><?= escape($application['title']) ?></a>
<?php if ($application['closed']): ?>
                <span class="badge"><?= escape(trans('post_status.closed')) ?></span>
<?php endif; ?>
            </td>
            <td data-label="<?= escape($columns['company']) ?>"><span dir="auto"><?= escape($application['company_name']) ?></span></td>
            <td data-label="<?= escape($columns['type']) ?>"><?= escape($application['type']) ?></td>
            <td data-label="<?= escape($columns['applied']) ?>"><?= escape($application['applied']) ?></td>
            <td data-label="<?= escape($columns['status']) ?>"><?= View::partial('partials/status-badge', ['status' => $application['status']]) ?></td>
        </tr>
<?php endforeach; ?>
    </tbody>
</table>
