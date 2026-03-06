<?php
require_once __DIR__ . '/../bootstrap.php';

use App\Core\Database;

try {
    $pdo = Database::pdo();

    echo "<h1>Adding Waiter and Tip support to Orders...</h1>";

    // 1. Add columns to orders table
    echo "Updating orders table... ";
    $pdo->exec("ALTER TABLE orders ADD COLUMN waiter_id INT NULL AFTER customer_id, ADD COLUMN tip_amount DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER waiter_id");
    echo "Done.<br>";

    // 2. Add foreign key index
    echo "Adding index for waiter_id... ";
    $pdo->exec("ALTER TABLE orders ADD INDEX (waiter_id)");
    echo "Done.<br>";

    echo "<h3 style='color:green'>Success! Orders table updated with waiter_id and tip_amount.</h3>";

} catch (Exception $e) {
    echo "<h3 style='color:red'>Error: " . $e->getMessage() . "</h3>";
}
