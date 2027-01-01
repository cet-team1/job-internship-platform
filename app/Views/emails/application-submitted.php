<?php
/**
 * The confirmation of a new application, to the student (FR8, FR11), in one
 * language.
 *
 * @var string   $format  'html' or 'text'
 * @var callable $t       translates a key into this section's language
 * @var string   $studentName
 * @var string   $title of the post
 * @var string   $companyName
 * @var string   $appliedAt already formatted
 * @var string   $link
 */

echo View::partial('emails/body', [
    'format'     => $format,
    'paragraphs' => [
        $t('email.greeting', ['name' => $studentName]),
        $t('email.application_submitted.body', ['title' => $title, 'company' => $companyName, 'date' => $appliedAt]),
    ],
    'link'       => $link,
    'linkLabel'  => $t('email.application_submitted.link'),
]);
