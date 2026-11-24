<?php
/**
 * Application bootstrap (decision "Bootstrap").
 *
 * Every entry point (public/index.php) requires this file first. It loads
 * config/config.php, applies the timezone to PHP (Section 5) and gives the
 * database settings to Database. Returns the configuration array.
 */

require_once __DIR__ . '/Core/Database.php';
require_once __DIR__ . '/Core/Model.php';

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

if (!isset($config['db']) || !is_array($config['db'])) {
    throw new RuntimeException('config/config.php: "db" must be an array with host, port, name, user and password.');
}

Database::configure($config['db'], $config['timezone']);

return $config;
