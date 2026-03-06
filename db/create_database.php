<?php
/**
 * Database creation script
 * Run this via: php db/create_database.php
 */

// Try different MySQL configurations
$configs = [
    ['host' => '127.0.0.1', 'port' => 8889, 'user' => 'root', 'pass' => 'root'],
    ['host' => '127.0.0.1', 'port' => 3306, 'user' => 'root', 'pass' => 'root'],
    ['host' => 'localhost', 'port' => 8889, 'user' => 'root', 'pass' => 'root'],
    ['host' => 'localhost', 'port' => 3306, 'user' => 'root', 'pass' => 'root'],
    ['host' => '127.0.0.1', 'port' => 8889, 'user' => 'hamza', 'pass' => 'SardarHamzaKiInventoryManagementSystem'],
    ['host' => '127.0.0.1', 'port' => 3306, 'user' => 'hamza', 'pass' => 'SardarHamzaKiInventoryManagementSystem'],
];

$dbName = 'hotel';
$created = false;

foreach ($configs as $config) {
    try {
        // Connect without specifying database
        $dsn = "mysql:host={$config['host']};port={$config['port']};charset=utf8mb4";
        $pdo = new PDO($dsn, $config['user'], $config['pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
        
        // Create database
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        
        // Verify it exists
        $stmt = $pdo->query("SHOW DATABASES LIKE '{$dbName}'");
        if ($stmt->rowCount() > 0) {
            echo "✓ Database '{$dbName}' created successfully!\n";
            echo "  Host: {$config['host']}\n";
            echo "  Port: {$config['port']}\n";
            echo "  User: {$config['user']}\n";
            $created = true;
            break;
        }
    } catch (PDOException $e) {
        // Try next config
        continue;
    }
}

if (!$created) {
    echo "✗ Failed to create database. Please check your MySQL configuration.\n";
    echo "Make sure MySQL is running in MAMP.\n";
    exit(1);
}
