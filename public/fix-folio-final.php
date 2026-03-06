<?php
require __DIR__ . '/../bootstrap.php';
use App\Core\Database;

try {
    $pdo = Database::pdo();
    echo "<h1>Final Schema Fix</h1>";

    // 1. Drop the FK
    echo "<p>Dropping Foreign Key <code>folio_charges_ibfk_1</code>...</p>";
    try {
        $pdo->exec("ALTER TABLE folio_charges DROP FOREIGN KEY folio_charges_ibfk_1");
    } catch (Exception $e) {
        echo "<p>Note: " . $e->getMessage() . " (May already be dropped)</p>";
    }

    // 2. Modify the column to BIGINT NULL (matching orders.id)
    echo "<p>Modifying <code>order_id</code> to <code>BIGINT NULL</code>...</p>";
    $pdo->exec("ALTER TABLE folio_charges MODIFY order_id BIGINT NULL");

    // 3. Re-add the FK
    echo "<p>Re-adding Foreign Key...</p>";
    $pdo->exec("ALTER TABLE folio_charges ADD CONSTRAINT folio_charges_ibfk_1 FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE");

    echo "<h2 style='color:green'>Success!</h2>";
    echo "<p><a href='/rooms.php'>Back to Rooms</a></p>";

} catch (Exception $e) {
    echo "<h2 style='color:red'>Error: " . htmlspecialchars($e->getMessage()) . "</h2>";
}
