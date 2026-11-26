<?php
/**
 * A new application, to the company (FR8, FR11), in one language.
 *
 * @var string   $format  'html' or 'text'
 * @var callable $t       translates a key into this section's language
 * @var string   $companyName
 * @var string   $studentName
 * @var string   $title of the post
 * @var string   $appliedAt already formatted
 * @var string   $link
 */

echo View::partial('emails/body', [
    'format'     => $format,
    'paragraphs' => [
        $t('email.greeting', ['name' => $companyName]),
        $t('email.new_application.body', ['student' => $studentName, 'title' => $title, 'date' => $appliedAt]),
    ],
    'link'       => $link,
    'linkLabel'  => $t('email.new_application.link'),
]);
