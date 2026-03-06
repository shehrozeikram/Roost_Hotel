<?php
require __DIR__ . '/../bootstrap.php';
use App\Core\Database;
$pdo = Database::pdo();
echo "RECIPES SCHEMA:\n";
print_r($pdo->query("DESCRIBE recipes")->fetchAll(PDO::FETCH_ASSOC));
