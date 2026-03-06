<?php
require __DIR__ . '/../bootstrap.php';
use App\Core\Database;

try {
    $pdo = Database::pdo();
    foreach (['orders', 'credit_ledger'] as $tbl) {
        echo "<h2>$tbl</h2><pre>";
        print_r($pdo->query("DESCRIBE $tbl")->fetchAll(PDO::FETCH_ASSOC));
        echo "</pre>";
    }
} catch (Exception $e) {
    echo $e->getMessage();
}
