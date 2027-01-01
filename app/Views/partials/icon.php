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
    'warning'   => 'M12 4l9.5 16h-19L12 4zM12 10v4M12 17v.1',
    'error'     => 'M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0zM12 7v6M12 16.5v.5',
    'cap'       => 'M2 9l10-5 10 5-10 5-10-5zM6 11v5c2 2 10 2 12 0v-5',
    'calendar'  => 'M5 5h14a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1zM4 10h16M8 3v4M16 3v4',
    'tag'       => 'M3 12V4a1 1 0 0 1 1-1h8l9 9-9 9-9-9zM7.5 7.5h.01',
    'pin'       => 'M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11zM12 12.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5z',
    'file'      => 'M14 3H6a1 1 0 0 0-1 1v16a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V8l-5-5zM14 3v5h5',
    'search'    => 'M11 18a7 7 0 1 0 0-14 7 7 0 0 0 0 14zM20 20l-4-4',
    'plus'      => 'M12 5v14M5 12h14',
    'filter'    => 'M4 6h9M17 6h3M4 12h3M11 12h9M4 18h11M19 18h1M15 4v4M9 10v4M17 16v4',
    'progress'  => 'M4 4v16h16M8 15l4-4 3 3 5-6',
];

// Icons that point along the line of text are mirrored in Arabic.
$isDirectional = in_array($name, ['logout', 'previous', 'next'], true);

if (!isset($paths[$name])) {
    throw new InvalidArgumentException("Unknown icon: $name");
}
?>
<svg class="icon<?= $isDirectional ? ' icon-directional' : '' ?>" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="<?= escape($paths[$name]) ?>"/></svg>
