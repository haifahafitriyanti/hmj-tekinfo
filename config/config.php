<?php
/**
 * Application Configuration
 * HMJTKINFO - Himpunan Mahasiswa Jurusan Teknik Informatika
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Base URL Configuration (Automatic detection for XAMPP subfolder or CLI dev server)
if (!defined('BASE_URL')) {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $reqUri = $_SERVER['REQUEST_URI'] ?? '';
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    
    if (strpos($reqUri, '/pbl') === 0 || strpos($scriptDir, '/pbl') !== false) {
        define('BASE_URL', rtrim($protocol . $host, '/') . '/pbl');
    } else {
        define('BASE_URL', rtrim($protocol . $host, '/'));
    }
}
define('ASSETS_URL', BASE_URL . '/assets');
define('UPLOAD_URL', BASE_URL . '/uploads');

// Directory paths
define('ROOT_PATH', dirname(__DIR__));
define('UPLOAD_PATH', ROOT_PATH . '/uploads');

// Application Settings
define('APP_NAME', 'HMJTKINFO');
define('APP_FULL_NAME', 'Himpunan Mahasiswa Jurusan Teknik Informatika');
define('APP_VERSION', '1.0.0');

// Timezone
date_default_timezone_set('Asia/Jakarta');

// Error Reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include required files
require_once ROOT_PATH . '/config/database.php';
require_once ROOT_PATH . '/helpers/functions.php';

// Autoload classes
spl_autoload_register(function ($class) {
    $paths = [
        ROOT_PATH . '/models/',
        ROOT_PATH . '/controllers/',
        ROOT_PATH . '/middleware/'
    ];
    
    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});
