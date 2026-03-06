<?php

return [
    'app' => [
        'env' => 'local',
        'debug' => true,
        'url' => 'http://localhost:8888', // adjust to your host/port
    ],
    'db' => [
        'host' => '127.0.0.1',
        'port' => 8889, // MAMP MySQL port (use 3306 for default MySQL)
        'database' => 'hotel',
        'username' => 'root',
        'password' => 'your_password_here',
        'charset' => 'utf8mb4',
        'options' => [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ],
    ],
    'security' => [
        'csrf_key' => 'replace-with-random-32-bytes',
    ],
];
