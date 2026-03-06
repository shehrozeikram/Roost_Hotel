<?php
/**
 * Run this script once to create customer management tables
 * Usage: php db/run_customer_migration.php
 */

require __DIR__ . '/../bootstrap.php';

use App\Core\Database;
use App\Core\Config;

$config = Config::get('database');
Database::init($config);

$pdo = Database::pdo();

echo "Running customer management migration...\n";

$migration = file_get_contents(__DIR__ . '/migration_customers.sql');

// Split by semicolons and execute each statement
$statements = array_filter(
    array_map('trim', explode(';', $migration)),
    fn($stmt) => !empty($stmt) && !str_starts_with($stmt, '--') && !str_starts_with($stmt, 'SET')
);

foreach ($statements as $statement) {
    if (empty(trim($statement))) continue;
    try {
        $pdo->exec($statement);
        echo "✓ Executed statement\n";
    } catch (\PDOException $e) {
        $msg = $e->getMessage();
        if (str_contains($msg, 'already exists') || 
            str_contains($msg, 'Duplicate column') || 
            str_contains($msg, 'Duplicate key name') ||
            str_contains($msg, 'already has a foreign key') ||
            str_contains($msg, 'Duplicate entry')) {
            echo "⚠ Already exists, skipping...\n";
        } else {
            echo "✗ Error: " . $msg . "\n";
        }
    }
}

echo "\nMigration completed!\n";
echo "You can now track customers in your POS system.\n";
