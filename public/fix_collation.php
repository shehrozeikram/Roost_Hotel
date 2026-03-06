<?php
require_once __DIR__ . '/../bootstrap.php';

use App\Core\Database;

try {
    $pdo = Database::pdo();

    echo "<h1>Fixing Collation Mismatch...</h1>";

    // Harmonize all payment method columns to utf8mb4_0900_ai_ci (standard for MySQL 8)

    echo "Updating folio_payments collation... ";
    $pdo->exec("ALTER TABLE folio_payments MODIFY COLUMN method ENUM('cash','card','transfer','other','credit','pending') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT 'cash'");
    echo "Done.<br>";

    echo "Updating folio_payments notes collation... ";
    $pdo->exec("ALTER TABLE folio_payments MODIFY COLUMN note VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL");
    echo "Done.<br>";

    echo "Updating payments table... ";
    $pdo->exec("ALTER TABLE payments MODIFY COLUMN method ENUM('cash','card','room','credit','pending') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL");
    echo "Done.<br>";

    echo "Updating event_payments table... ";
    $pdo->exec("ALTER TABLE event_payments MODIFY COLUMN method ENUM('cash','card','transfer','other','credit','pending') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT 'cash'");
    echo "Done.<br>";

    echo "<h3 style='color:green'>Success! Collations harmonized.</h3>";

} catch (Exception $e) {
    echo "<h3 style='color:red'>Error: " . $e->getMessage() . "</h3>";
}
