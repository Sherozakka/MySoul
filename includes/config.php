<?php
declare(strict_types=1);

// --- База данных ---
define('DB_HOST',    'MySQL-8.4');
define('DB_NAME',    'mysoul');
define('DB_USER',    'root');
define('DB_PASS',    '');
define('DB_CHARSET', 'utf8mb4');

// --- Сайт ---
define('SITE_NAME', 'MySoul');

// Базовый URL: оставьте пустым если сайт в корне виртуального хоста
// Или укажите, например: '/subfolder'
define('BASE_URL', '');

// --- Сессия ---
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', '1');
    ini_set('session.use_strict_mode', '1');
    session_start();
}

// CSRF-токен
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
