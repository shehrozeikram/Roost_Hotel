<?php
require __DIR__ . '/../bootstrap.php';
use App\Core\Database;
$pdo = Database::pdo();
echo "CREDIT_LEDGER:\n";
print_r($pdo->query("DESCRIBE credit_ledger")->fetchAll(PDO::FETCH_ASSOC));
