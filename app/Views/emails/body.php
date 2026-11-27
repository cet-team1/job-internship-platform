<?php
/**
 * The paragraphs and the link of one language section, shared by every email
 * (Email format). The HTML escapes everything and has a clickable link; the
 * plain-text copy shows the link as a readable address.
 *
 * @var string       $format     'html' or 'text'
 * @var list<string> $paragraphs plain text
 * @var string       $link       a full URL
 * @var string       $linkLabel
 */

if ($format === 'text') {
    echo implode("\n\n", [...$paragraphs, "$linkLabel: $link"]);
    return;
}

foreach ($paragraphs as $paragraph) {
    echo '<p style="margin:0 0 16px;">' . escape($paragraph) . "</p>\n";
}

echo '<p style="margin:24px 0 0;"><a href="' . escape($link) . '" style="display:inline-block;padding:10px 20px;border-radius:8px;background:#1d4ed8;color:#fff;font-weight:bold;text-decoration:none;">'
    . escape($linkLabel) . "</a></p>\n";
