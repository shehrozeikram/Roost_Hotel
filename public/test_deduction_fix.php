<?php
require_once __DIR__ . '/../bootstrap.php';
use App\Core\Database;
use App\Services\StockService;

$pdo = Database::pdo();
$stock = new StockService();

echo "<h2>Testing Deduction Fix for Fries</h2>";

$recipeId = 29; // Fries
$locationId = 2; // Kitchen

try {
    echo "<p>Attempting to deduct for 1 portion of Fries...</p>";
    $stock->deductForRecipe($recipeId, 1, $locationId, 'TEST_FIX');
    echo "<p style='color:green;'>Success! Deduction worked without 'Insufficient stock' error.</p>";
} catch (Exception $e) {
    echo "<p style='color:red;'>Failed: " . $e->getMessage() . "</p>";
}

echo "<h3>Updated Stock for Potato (ID 12):</h3>";
$res = $pdo->prepare("SELECT SUM(quantity) FROM stock_batches WHERE item_id = 12 AND location_id = :lid");
$res->execute(['lid' => $locationId]);
echo "<p>Current Potato Stock at Kitchen: " . $res->fetchColumn() . " kg</p>";
