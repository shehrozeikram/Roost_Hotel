<?php
require_once __DIR__ . '/../bootstrap.php';

use App\Core\Database;

try {
    $pdo = Database::pdo();
    $tables = ['payments', 'folio_payments', 'event_payments'];

    echo "<h1>Column Check</h1>";

    foreach ($tables as $table) {
        echo "<h2>Table: $table</h2>";
        try {
            $stmt = $pdo->query("SHOW COLUMNS FROM $table LIKE 'method'");
            $col = $stmt->fetch(PDO::FETCH_ASSOC);
            echo "<pre>";
            print_r($col);
            echo "</pre>";
        } catch (Exception $e) {
            echo "Error checking $table: " . $e->getMessage() . "<br>";
        }
    }

} catch (Exception $e) {
    echo "Fatal Error: " . $e->getMessage();
}
