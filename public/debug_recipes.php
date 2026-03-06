<?php
require_once __DIR__ . '/../bootstrap.php';
use App\Core\Database;

try {
    $pdo = Database::pdo();
    $stmt = $pdo->query("SHOW COLUMNS FROM recipes");
    print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
} catch (Exception $e) {
    echo $e->getMessage();
}
