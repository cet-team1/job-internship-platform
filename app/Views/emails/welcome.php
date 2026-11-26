<?php
/**
 * The welcome email (D-Q25, Admin welcome), in one language. It never
 * contains the password (Section 9.2).
 *
 * @var string   $format  'html' or 'text'
 * @var callable $t       translates a key into this section's language
 * @var string   $fullName
 * @var bool     $createdByAdmin
 * @var string   $link
 */

$paragraphs = [
    $t('email.greeting', ['name' => $fullName]),
    $t('email.welcome.body', ['app' => $t('common.app_name')]),
];

if ($createdByAdmin) {
    $paragraphs[] = $t('email.welcome.admin_created');
}

echo View::partial('emails/body', [
    'format'     => $format,
    'paragraphs' => $paragraphs,
    'link'       => $link,
    'linkLabel'  => $t('email.welcome.link'),
]);
