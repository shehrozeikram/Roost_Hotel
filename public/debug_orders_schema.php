<?php
require __DIR__ . '/../bootstrap.php';
use App\Core\Database;
$pdo = Database::pdo();
echo "ORDERS SCHEMA:\n";
print_r($pdo->query("DESCRIBE orders")->fetchAll(PDO::FETCH_ASSOC));
