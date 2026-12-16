
<?php

define('APP_NAME', 'University Student Portal');
define('BASE_URL', '/university-portal');

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'university_portal');
define('DB_USER', 'portal_user');
define('DB_PASS', 'PortalPass2026!');
define('DB_CHARSET', 'utf8mb4');

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS'])
            && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}

try {
    $dsn = 'mysql:unix_socket=/opt/lampp/var/mysql/mysql.sock'
        . ';dbname=' . DB_NAME
        . ';charset=' . DB_CHARSET;

    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);

} catch (PDOException $e) {
    error_log('Database connection error: ' . $e->getMessage());

    http_response_code(500);
    exit('The application is temporarily unavailable.');
}
