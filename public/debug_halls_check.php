<?php
require __DIR__ . '/../bootstrap.php';
use App\Core\Database;
$pdo = Database::pdo();

echo "Checking for 'halls' table:\n";
try {
    $cols = $pdo->query("DESCRIBE halls")->fetchAll(PDO::FETCH_ASSOC);
    print_r($cols);
} catch (Exception $e) {
    echo "No halls table or error: " . $e->getMessage();
}
