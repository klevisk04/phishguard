<?php
declare(strict_types=1);

// XAMPP defaults. Change these only if your local MySQL settings differ.
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'phishguard');
define('DB_USER', 'root');
define('DB_PASS', '');
define('APP_NAME', 'PhishGuard');

date_default_timezone_set('America/New_York');

$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    $message = htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
    echo '<!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Database connection</title><body style="font-family:Arial,sans-serif;background:#f7f9f4;padding:40px;color:#173d37"><h1>PhishGuard cannot connect to MySQL yet.</h1><p>Start MySQL in the XAMPP Control Panel, create/import the <b>phishguard</b> database, and check <code>config/config.php</code>.</p><details><summary>Technical details</summary><pre>' . $message . '</pre></details></body></html>';
    exit;
}
