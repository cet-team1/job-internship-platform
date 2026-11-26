<?php
/**
 * A status change, to the student (FR9, FR11, D-Q6), in one language.
 *
 * @var string   $format  'html' or 'text'
 * @var callable $t       translates a key into this section's language
 * @var string   $studentName
 * @var string   $title of the post
 * @var string   $companyName
 * @var string   $newStatus one of Application::STATUSES
 * @var string   $link
 */

echo View::partial('emails/body', [
    'format'     => $format,
    'paragraphs' => [
        $t('email.greeting', ['name' => $studentName]),
        $t('email.status_changed.body', ['title' => $title, 'company' => $companyName, 'status' => $t("status.$newStatus")]),
    ],
    'link'       => $link,
    'linkLabel'  => $t('email.status_changed.link'),
]);
