<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3307'); // Default XAMPP MySQL Port
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'trendycart_db'); // Switch to 'trendycart' if your DB name doesn't have _db
define('SITE_URL', 'http://localhost/trendycart/');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

try {
    $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    die("Database Connection Fail: " . $e->getMessage());
}

if (!function_exists('clean')) {
        function clean($data) {
            return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
        }
    }

    // Do NOT add a closing ?>