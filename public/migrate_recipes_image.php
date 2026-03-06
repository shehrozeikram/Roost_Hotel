<?php
require __DIR__ . '/../bootstrap.php';
use App\Core\Database;
$pdo = Database::pdo();
try {
    $pdo->exec("ALTER TABLE recipes ADD COLUMN image_url VARCHAR(255) DEFAULT '/images/dish.jpg' AFTER station");
    echo "Migration Successful: image_url column added to recipes table.";
} catch (Exception $e) {
    echo "Migration failed or already applied: " . $e->getMessage();
}
