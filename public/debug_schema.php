<?php
require_once __DIR__ . '/../bootstrap.php';
use App\Core\Database;

try {
    $pdo = Database::pdo();

    echo "<h1>Table: customers</h1>";
    $stm = $pdo->query("SHOW CREATE TABLE customers");
    $row = $stm->fetch(PDO::FETCH_ASSOC);
    echo "<pre>" . htmlspecialchars($row['Create Table']) . "</pre>";
    echo "<hr>";
    echo "<h1>Table: orders</h1>";
    $stm = $pdo->query("SHOW CREATE TABLE orders");
    $row = $stm->fetch(PDO::FETCH_ASSOC);
    echo "<pre>" . htmlspecialchars($row['Create Table']) . "</pre>";
} catch (Exception $e) {
    echo $e->getMessage();
}
