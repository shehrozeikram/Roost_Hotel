<?php
require_once __DIR__ . '/../bootstrap.php';
use App\Core\Database;

$pdo = Database::pdo();

function showTable($pdo, $table) {
    echo "<h3>Table: $table</h3>";
    try {
        $stmt = $pdo->query("DESCRIBE $table");
        $cols = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo "<table border='1'><tr><th>Field</th><th>Type</th></tr>";
        foreach ($cols as $c) {
            echo "<tr><td>{$c['Field']}</td><td>{$c['Type']}</td></tr>";
        }
        echo "</table>";
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }
}

showTable($pdo, 'items');
showTable($pdo, 'stock_batches');
showTable($pdo, 'recipe_items');
