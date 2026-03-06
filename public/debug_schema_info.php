<?php
require __DIR__ . '/../bootstrap.php';

use App\Core\Database;

$pdo = Database::pdo();
echo "ORDERS:\n";
print_r($pdo->query("DESCRIBE orders")->fetchAll(PDO::FETCH_ASSOC));
echo "\nDINING TABLES:\n";
print_r($pdo->query("DESCRIBE dining_tables")->fetchAll(PDO::FETCH_ASSOC));
echo "\nORDER STATUSES:\n";
print_r($pdo->query("SELECT DISTINCT status FROM orders")->fetchAll(PDO::FETCH_COLUMN));
echo "\nTABLE ZONES:\n";
print_r($pdo->query("SELECT DISTINCT zone FROM dining_tables")->fetchAll(PDO::FETCH_COLUMN));
