<?php
require_once __DIR__ . '/../bootstrap.php';

use App\Core\Database;

try {
    $pdo = Database::pdo();

    echo "<h1>Adding 'pending' to Payment Methods...</h1>";

    // 1. payments
    echo "Updating payments table... ";
    $pdo->exec("ALTER TABLE payments MODIFY COLUMN method ENUM('cash','card','room','credit','pending') NOT NULL");
    echo "Done.<br>";

    // 2. folio_payments
    echo "Updating folio_payments table... ";
    $pdo->exec("ALTER TABLE folio_payments MODIFY COLUMN method ENUM('cash','card','transfer','other','credit','pending') NOT NULL DEFAULT 'cash'");
    echo "Done.<br>";

    // 3. event_payments
    echo "Updating event_payments table... ";
    $pdo->exec("ALTER TABLE event_payments MODIFY COLUMN method ENUM('cash','card','transfer','other','credit','pending') NOT NULL DEFAULT 'cash'");
    echo "Done.<br>";

    echo "<h3 style='color:green'>Success! 'pending' option added to payment methods.</h3>";

} catch (Exception $e) {
    echo "<h3 style='color:red'>Error: " . $e->getMessage() . "</h3>";
}
