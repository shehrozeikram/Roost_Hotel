<?php
date_default_timezone_set('Asia/Karachi');

use App\Core\Auth;
use App\Core\Config;
use App\Core\Database;

// Autoload App\* classes from src/
spl_autoload_register(function (string $class) {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/src/';

    if (strncmp($prefix, $class, strlen($prefix)) !== 0) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (is_file($file)) {
        require $file;
    }
});

$config = require __DIR__ . '/config/config.php';

session_start();

Config::set($config);
Database::init(Config::get('db'));
Auth::init();
