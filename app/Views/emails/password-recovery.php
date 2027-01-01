<?php
/**
 * The link of a password recovery (S1-BE-14), in one language. It never
 * contains a password (Section 9.2).
 *
 * @var string   $format  'html' or 'text'
 * @var callable $t       translates a key into this section's language
 * @var string   $fullName
 * @var int      $minutes how long the link works
 * @var string   $link
 */

echo View::partial('emails/body', [
    'format'     => $format,
    'paragraphs' => [
        $t('email.greeting', ['name' => $fullName]),
        $t('email.password_recovery.body', ['app' => $t('common.app_name')]),
        $t('email.password_recovery.note', ['minutes' => $minutes]),
    ],
    'link'       => $link,
    'linkLabel'  => $t('email.password_recovery.link'),
]);
