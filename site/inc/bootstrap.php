<?php
declare(strict_types=1);

error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
ini_set('html_errors', '1');
setlocale(LC_TIME, 'de_DE.UTF-8');

// Standard-View (optional)
$default_view = 'dashboard';

// Autoloading für Klassen
spl_autoload_register(function ($class) {
    $base = __DIR__ . '/../lib/';
    $file = $base . str_replace('\\', DIRECTORY_SEPARATOR, $class) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// Session starten
Services\SessionContext::create();

// DataManager (PDO-Version)
require_once __DIR__ . '/../lib/Repository/Impl/BookingManager_mysqlpdo.php';
require_once __DIR__ . '/../lib/Repository/Impl/CategoryManager_mysqlpdo.php';
require_once __DIR__ . '/../lib/Repository/Impl/UserManager_mysqlpdo.php';