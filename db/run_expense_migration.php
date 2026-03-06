<?php
/**
 * Run this script once to create expense tables and categories
 * Usage: php db/run_expense_migration.php
 */

require __DIR__ . '/../bootstrap.php';

use App\Core\Database;
use App\Core\Config;

$config = Config::get('database');
Database::init($config);

$pdo = Database::pdo();

echo "Running expense migration...\n";

$migration = file_get_contents(__DIR__ . '/migration_expenses.sql');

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
        if (str_contains($e->getMessage(), 'already exists')) {
            echo "⚠ Table/category already exists, skipping...\n";
        } else {
            echo "✗ Error: " . $e->getMessage() . "\n";
        }
    }
}

echo "\nMigration completed!\n";
echo "You can now use the Expenses page to track all operational costs.\n";
