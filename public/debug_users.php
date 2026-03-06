<?php
require_once __DIR__ . '/../bootstrap.php';
use App\Core\Database;

try {
    $pdo = Database::pdo();
    echo "<h1>Columns: users</h1>";
    $stm = $pdo->query("SHOW COLUMNS FROM users");
    $rows = $stm->fetchAll(PDO::FETCH_ASSOC);
    echo "<pre>";
    print_r($rows);
    echo "</pre>";
} catch (Exception $e) {
    echo $e->getMessage();
}
