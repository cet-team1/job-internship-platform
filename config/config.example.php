<?php
/**
 * Configuration template.
 *
 * Copy this file to config/config.php (git-ignored) and replace the
 * placeholder values. Real credentials never go into the repository
 * (PROJECT_RULES.md Section 9.9).
 */

return [
    // Section 5 (Timezone): the one place the timezone is defined.
    // app/bootstrap.php applies it to PHP, and Database applies it to
    // every MySQL connection, so "today" means the same in both.
    'timezone' => 'Africa/Tripoli',

    // Section 16 (Base path): the address the app runs under. Every link
    // is built from it through url().
    'base_url' => 'http://localhost/job-internship-platform',

    // MySQL / MariaDB connection (D-Q3, S1-DB-5). The charset is always
    // utf8mb4 and is set in app/Core/Database.php, not here.
    'db' => [
        'host'     => '127.0.0.1',
        'port'     => 3306,
        'name'     => 'job_internship_platform',
        'user'     => 'your_db_user',
        'password' => 'your_db_password',
    ],

    // Email (FR11, D-Q4). While "enabled" is false, or this section is
    // missing, nothing is sent: every email is written to
    // storage/logs/mail.log instead. With true, every setting below is
    // required and checked at startup. README.md has the steps (Email).
    'mail' => [
        'enabled'    => false,
        'host'       => 'smtp.example.com',
        'port'       => 587,
        // 'tls' (STARTTLS, usually port 587) or 'ssl' (usually port 465).
        'encryption' => 'tls',
        // Gmail: the full address, and an app password, not the account's
        // own password.
        'username'   => 'your_smtp_user',
        'password'   => 'your_smtp_password',
        // The address of the SMTP account, or one it may send as.
        'from_email' => 'no-reply@example.com',
        'from_name'  => 'Job & Internship Management Platform',
    ],
];
