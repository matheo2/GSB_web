<?php

function envOrDefault($key, $default)
{
    $value = getenv($key);

    return $value !== false && $value !== '' ? $value : $default;
}

define('DB_HOST', envOrDefault('DB_HOST', 'localhost'));
define('DB_NAME', envOrDefault('DB_NAME', 'gsb'));
define('DB_USER', envOrDefault('DB_USER', 'root'));
define('DB_PASS', envOrDefault('DB_PASS', 'root'));

define('BASE_URL', rtrim(envOrDefault('APP_BASE_URL', 'http://localhost:8000/'), '/') . '/');
define('APP_NAME', envOrDefault('APP_NAME', 'GSB Suivi Web'));
define('PHPMYADMIN_URL', envOrDefault('PHPMYADMIN_URL', 'phpmyadmin/'));

date_default_timezone_set(envOrDefault('APP_TIMEZONE', 'Europe/Paris'));

error_reporting(E_ALL);
ini_set('display_errors', '1');

require_once __DIR__ . '/../helpers/AppHelper.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
