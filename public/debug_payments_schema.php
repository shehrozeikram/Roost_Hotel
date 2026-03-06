<?php
require __DIR__ . '/../bootstrap.php';
use App\Core\Database;
$pdo = Database::pdo();
echo "PAYMENTS SCHEMA:\n";
print_r($pdo->query("DESCRIBE payments")->fetchAll(PDO::FETCH_ASSOC));
