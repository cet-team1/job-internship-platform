<?php
/**
 * Application bootstrap (decision "Bootstrap").
 *
 * Every entry point (public/index.php) requires this file first. It sets up
 * error handling, loads config/config.php, applies the timezone to PHP
 * (Section 5), defines BASE_URL and gives the database settings to Database.
 * Returns the configuration array.
 */

// Class files load on first use (Autoload): file name = class name.
spl_autoload_register(static function (string $class): void {
    foreach (['Core', 'Controllers', 'Models'] as $folder) {
        $file = __DIR__ . "/$folder/$class.php";

        if (is_file($file)) {
            require $file;
            return;
        }
    }
});

require_once __DIR__ . '/helpers.php';

// Before anything that can fail. On the command line PHP's own messages are
// more useful than an error page.
if (PHP_SAPI !== 'cli') {
    ErrorHandler::register();
}

$configFile = dirname(__DIR__) . '/config/config.php';

if (!is_file($configFile)) {
    throw new RuntimeException(
        'config/config.php is missing. Copy config/config.example.php to config/config.php and fill in the values.'
    );
}

$config = require $configFile;

if (!is_array($config)) {
    throw new RuntimeException('config/config.php must return an array.');
}

// Section 5: one timezone for PHP and the database connection.
if (empty($config['timezone']) || !in_array($config['timezone'], timezone_identifiers_list(), true)) {
    throw new RuntimeException('config/config.php: "timezone" must be a valid timezone name, e.g. Africa/Tripoli.');
}

date_default_timezone_set($config['timezone']);

// Section 16: the base URL comes from config. Without a trailing slash, so
// url() can always add one.
if (empty($config['base_url']) || preg_match('#^https?://[^/]+#', $config['base_url']) !== 1) {
    throw new RuntimeException(
        'config/config.php: "base_url" must be the full address, e.g. http://localhost/job-internship-platform.'
    );
}

define('BASE_URL', rtrim($config['base_url'], '/'));

if (!isset($config['db']) || !is_array($config['db'])) {
    throw new RuntimeException('config/config.php: "db" must be an array with host, port, name, user and password.');
}

Database::configure($config['db'], $config['timezone']);

// FR11: without a "mail" section, or with enabled => false, emails go to
// storage/logs/mail.log (Mail settings).
if (isset($config['mail']) && !is_array($config['mail'])) {
    throw new RuntimeException('config/config.php: "mail" must be an array with the mail settings.');
}

Mailer::configure($config['mail'] ?? []);

return $config;
