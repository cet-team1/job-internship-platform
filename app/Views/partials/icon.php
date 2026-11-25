<?php
/**
 * An icon: inline SVG in the colour of the text around it. It is decoration,
 * so a control with only an icon also needs aria-label and data-tooltip
 * (S1-BE-13).
 *
 * @var string $name a key of the list below
 */

$paths = [
    'briefcase' => 'M4 8h16a1 1 0 0 1 1 1v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V9a1 1 0 0 1 1-1zM8 8V5a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v3M3 13h7m4 0h7M10 12h4v3h-4z',
    'menu'      => 'M4 6h16M4 12h16M4 18h16',
    'close'     => 'M6 6l12 12M18 6L6 18',
    'language'  => 'M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0zM3 12h18M12 3c3 2.5 4 5.5 4 9s-1 6.5-4 9c-3-2.5-4-5.5-4-9s1-6.5 4-9z',
    'user'      => 'M16 8a4 4 0 1 1-8 0 4 4 0 0 1 8 0zM4 21c0-4 3.5-6 8-6s8 2 8 6',
    'logout'    => 'M14 4H5a1 1 0 0 0-1 1v14a1 1 0 0 0 1 1h9M10 12h11M17 8l4 4-4 4',
    'previous'  => 'M15 5l-7 7 7 7',
    'next'      => 'M9 5l7 7-7 7',
    'success'   => 'M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0zM8 12l3 3 5-6',
    'error'     => 'M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0zM12 7v6M12 16.5v.5',
    'search'    => 'M17 10.5a6.5 6.5 0 1 1-13 0 6.5 6.5 0 0 1 13 0zM15.5 15.5L21 21',
    'save'      => 'M7 3h10a1 1 0 0 1 1 1v17l-6-4-6 4V4a1 1 0 0 1 1-1z',
    'saved'     => 'M7 3h10a1 1 0 0 1 1 1v17l-6-4-6 4V4a1 1 0 0 1 1-1zM9 9l2 2 4-4',
    'add'       => 'M12 5v14M5 12h14',
    'edit'      => 'M4 20l1-5L16 4l4 4L9 19l-5 1zM13 7l4 4',
    'delete'    => 'M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13M10 11v5M14 11v5',
    'view'      => 'M2 12c2.5-4.5 6-7 10-7s7.5 2.5 10 7c-2.5 4.5-6 7-10 7s-7.5-2.5-10-7zM15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0z',
    'download'  => 'M12 3v12M7 10l5 5 5-5M4 20h16',
];

// Icons that point along the line of text are mirrored in Arabic.
$isDirectional = in_array($name, ['logout', 'previous', 'next'], true);

if (!isset($paths[$name])) {
    throw new InvalidArgumentException("Unknown icon: $name");
}
?>
<svg class="icon<?= $isDirectional ? ' icon-directional' : '' ?>" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="<?= escape($paths[$name]) ?>"/></svg>
