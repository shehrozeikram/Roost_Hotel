<?php
require __DIR__ . '/../bootstrap.php';

use App\Core\Database;

try {
    $pdo = Database::pdo();
    echo "<h1>Database Schema Fix</h1>";
    echo "<p>Connected to database.</p>";

    // Modify the column to allow NULL
    $sql = "ALTER TABLE folio_charges MODIFY order_id INT NULL";

    echo "<p>Executing: <code>$sql</code></p>";
    $pdo->exec($sql);

    echo "<p style='color:green; font-weight:bold;'>Success: folio_charges.order_id is now nullable.</p>";
    echo "<p><a href='/rooms.php'>Back to Rooms</a></p>";

} catch (PDOException $e) {
    echo "<p style='color:red;'>Database Error: " . htmlspecialchars($e->getMessage()) . "</p>";
} catch (Exception $e) {
    echo "<p style='color:red;'>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
}
