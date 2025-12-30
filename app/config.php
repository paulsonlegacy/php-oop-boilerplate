<?php
/**
 * Application Configuration
 * Only constants and settings here
 */

// Define base paths
define('ROOT_PATH', dirname(__DIR__) . '/');
define('APP_PATH', ROOT_PATH . 'app/');
define('SRC_PATH', ROOT_PATH . 'src/');
define('PUBLIC_PATH', ROOT_PATH . 'public/');
define('VIEW_PATH', SRC_PATH . 'views/');
define('STORAGE_PATH', ROOT_PATH . 'storage/');
define('VENDOR_PATH', ROOT_PATH . 'vendor/');

// Environment detection
$isLocal = ($_SERVER["SERVER_NAME"] == "localhost");

if ($isLocal) {
    // ========== DEVELOPMENT CONFIG ==========
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'app_db');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    
    define('BASE_URL', 'http://localhost/app');
    define('DOMAIN', 'localhost');
    
    define('EMAIL_HOST', 'smtp.gmail.com');
    define('EMAIL_USER', 'legacywebtechnologies@gmail.com');
    define('EMAIL_PASS', 'qwzwsjxljxgabecx');
    define('EMAIL_PORT', 465);
    
    // Show errors in development
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
    
} else {
    // ========== PRODUCTION CONFIG ==========
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'app_db');
    define('DB_USER', 'app_user');
    define('DB_PASS', 'p@ssword123');
    
    define('BASE_URL', 'https://app.com');
    define('DOMAIN', 'app.ltd');
    
    define('EMAIL_HOST', 'mail.asset-tradeinvestment.ltd');
    define('EMAIL_USER', 'support@asset-tradeinvestment.ltd');
    define('EMAIL_PASS', 'p@ssword123');
    define('EMAIL_PORT', 465);
    
    // Hide errors in production
    ini_set('display_errors', 0);
    error_reporting(0);
}

// Asset URLs
define('ASSETS_URL', BASE_URL . '/assets');
define('UPLOADS_URL', BASE_URL . '/storage/uploads');

// Session Configuration
ini_set('session.use_only_cookies', 1);
ini_set('session.use_strict_mode', 1);

session_set_cookie_params([
    'lifetime' => 60 * 60,        // 1 hour
    'domain' => DOMAIN,
    'path' => '/',
    'secure' => !$isLocal,        // true in production
    'httponly' => true,
]);

session_start();

// Session regeneration for security
if (!isset($_SESSION['last_regeneration'])) {
    session_regenerate_id(true);
    $_SESSION['last_regeneration'] = time();
} else {
    $interval = 15 * 60; // 15 minutes
    if (time() - $_SESSION['last_regeneration'] >= $interval) {
        session_regenerate_id(true);
        $_SESSION['last_regeneration'] = time();
    }
}