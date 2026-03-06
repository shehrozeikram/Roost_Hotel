<?php
require_once __DIR__ . '/../bootstrap.php';

use App\Core\Database;

$pdo = Database::pdo();

echo "<h2>Debug Stock Calculation for Fries</h2>";

// Find fries recipe
$recipe = $pdo->query("SELECT * FROM recipes WHERE name LIKE '%fries%' OR name LIKE '%Fries%'")->fetch(PDO::FETCH_ASSOC);

if (!$recipe) {
    echo "<p>No recipe found with 'fries' in the name.</p>";
    echo "<h3>All Recipes:</h3>";
    $all = $pdo->query("SELECT id, name FROM recipes ORDER BY id DESC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);
    echo "<pre>" . print_r($all, true) . "</pre>";
    exit;
}

echo "<h3>Recipe Details:</h3>";
echo "<pre>" . print_r($recipe, true) . "</pre>";

// Get ingredients for this recipe
$ingredients = $pdo->prepare("SELECT ri.*, i.name as item_name FROM recipe_items ri JOIN items i ON i.id = ri.item_id WHERE ri.recipe_id = :rid");
$ingredients->execute(['rid' => $recipe['id']]);
$ings = $ingredients->fetchAll(PDO::FETCH_ASSOC);

echo "<h3>Recipe Ingredients:</h3>";
echo "<pre>" . print_r($ings, true) . "</pre>";

// Get stock for each ingredient
echo "<h3>Stock Levels by Location:</h3>";
$locations = $pdo->query("SELECT * FROM stock_locations")->fetchAll(PDO::FETCH_ASSOC);

foreach ($locations as $loc) {
    echo "<h4>Location: {$loc['name']} (ID: {$loc['id']})</h4>";
    
    foreach ($ings as $ing) {
        $stock = $pdo->prepare("SELECT SUM(quantity) as total FROM stock_batches WHERE item_id = :iid AND location_id = :lid");
        $stock->execute(['iid' => $ing['item_id'], 'lid' => $loc['id']]);
        $stockQty = $stock->fetchColumn() ?: 0;
        
        echo "<p>{$ing['item_name']}: Stock = {$stockQty}, Required per portion = {$ing['quantity']}, Possible portions = " . floor($stockQty / $ing['quantity']) . "</p>";
    }
}

// Calculate availability like POS does
echo "<h3>Availability Calculation (like POS):</h3>";
$locationId = $pdo->query("SELECT id FROM stock_locations WHERE name = 'Kitchen' LIMIT 1")->fetchColumn();
if (!$locationId) {
    $locationId = $pdo->query("SELECT id FROM stock_locations LIMIT 1")->fetchColumn();
}

echo "<p>Using location ID: {$locationId}</p>";

$itemStock = [];
$stockStmt = $pdo->prepare("SELECT item_id, SUM(quantity) as total_qty FROM stock_batches WHERE location_id = :loc GROUP BY item_id");
$stockStmt->execute(['loc' => $locationId]);
foreach ($stockStmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
    $itemStock[(int) $row['item_id']] = (float) $row['total_qty'];
}

echo "<h4>All Stock at Location {$locationId}:</h4>";
echo "<pre>" . print_r($itemStock, true) . "</pre>";

$maxPortions = 999999;
foreach ($ings as $ing) {
    $itemId = (int) $ing['item_id'];
    $req = (float) $ing['quantity'];
    $onHand = $itemStock[$itemId] ?? 0;
    $possible = floor($onHand / $req);
    echo "<p>Item {$ing['item_name']} (ID: {$itemId}): On hand = {$onHand}, Required = {$req}, Possible = {$possible}</p>";
    if ($possible < $maxPortions) {
        $maxPortions = $possible;
    }
}

echo "<h4>Final Availability: " . max(0, $maxPortions) . " portions</h4>";
