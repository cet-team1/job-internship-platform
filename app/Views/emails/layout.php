<?php
/**
 * The frame of every email (D-Q26, Email format): English first, a separator,
 * then Arabic, each section marked with its language and direction. Mailer
 * renders it twice: as HTML and as the plain-text copy.
 *
 * @var string                $format   'html' or 'text'
 * @var string                $subject  both languages
 * @var array<string, string> $sections language => the finished section in
 *                                      $format; HTML sections are already escaped
 */

if ($format === 'text') {
    echo implode("\n\n" . str_repeat('-', 40) . "\n\n", $sections);
    return;
}

// Inline styles: many mail apps ignore <style> blocks. Colours as in style.css.
$isFirst = true;
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= escape($subject) ?></title>
</head>
<body style="margin:0;padding:24px 12px;background:#f3f4f6;color:#1f2937;font-family:Arial,Helvetica,sans-serif;font-size:16px;line-height:1.5;">
<div style="max-width:600px;margin:0 auto;padding:24px;border:1px solid #d1d5db;border-radius:8px;background:#fff;">
<?php foreach ($sections as $language => $section): ?>
<?php if (!$isFirst): ?>
<hr style="margin:24px 0;border:0;border-top:1px solid #d1d5db;">
<?php endif; ?>
<div lang="<?= escape($language) ?>" dir="<?= escape(Lang::DIRECTIONS[$language]) ?>" style="text-align:<?= Lang::DIRECTIONS[$language] === 'rtl' ? 'right' : 'left' ?>;">
<?= $section ?>
</div>
<?php $isFirst = false; ?>
<?php endforeach; ?>
</div>
</body>
</html>
