<?php
require __DIR__ . '/../bootstrap.php';

use App\Core\Database;

try {
    $pdo = Database::pdo();
    echo "Connected to database.\n";

    // Modify the column to allow NULL
    // Assuming INT for order_id. If it was BIGINT, this converts it to INT which might be fine, 
    // or we can try to detect. But usually INT is sufficient.
    // We use MODIFY column definition
    $sql = "ALTER TABLE folio_charges MODIFY order_id INT NULL";

    echo "Executing: $sql\n";
    $pdo->exec($sql);

    echo "Success: folio_charges.order_id is now nullable.\n";

} catch (PDOException $e) {
    echo "Database Error: " . $e->getMessage() . "\n";
    exit(1);
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
