<?php
/**
 * OmniShop global configuration.
 *
 * This file is intentionally simple and framework-free, per project requirements
 * (plain PHP + SQLite + Apache only).
 */

// --- Paths ---
define('BASE_DIR', dirname(__DIR__));
define('DB_PATH', BASE_DIR . '/database/omnishop.sqlite');
define('UPLOAD_DIR', BASE_DIR . '/public/uploads/avatars');
define('UPLOAD_URL_BASE', '/uploads/avatars'); // public URL path, relative to site root

// --- App ---
define('APP_NAME', 'OmniShop');

// --- Sessions (cookie-based PHP sessions, used throughout, including the
//     intentionally CSRF-vulnerable merchant settings endpoint) ---
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// --- Error visibility for a teaching/lab environment ---
ini_set('display_errors', '1');
error_reporting(E_ALL);
