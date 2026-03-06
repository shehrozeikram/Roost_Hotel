<?php
require_once __DIR__ . '/../bootstrap.php';
use App\Core\Database;

$pdo = Database::pdo();

echo "<h2>Unit Check</h2>";

// Get all units
$units = $pdo->query("SELECT * FROM units")->fetchAll(PDO::FETCH_ASSOC);
echo "<h3>All Units in System:</h3>";
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>ID</th><th>Name</th><th>Symbol</th></tr>";
foreach ($units as $u) {
    echo "<tr><td>{$u['id']}</td><td>{$u['name']}</td><td>{$u['symbol']}</td></tr>";
}
echo "</table>";

// Check what unit_id 2 is
$unit2 = $pdo->query("SELECT * FROM units WHERE id = 2")->fetch(PDO::FETCH_ASSOC);
echo "<h3>Unit ID 2 (used in Fries recipe):</h3>";
echo "<pre>" . print_r($unit2, true) . "</pre>";

// Check potato item details
$potato = $pdo->query("SELECT i.*, u.name as unit_name, u.symbol FROM items i JOIN units u ON u.id = i.unit_id WHERE i.id = 12")->fetch(PDO::FETCH_ASSOC);
echo "<h3>Potato Item Details:</h3>";
echo "<pre>" . print_r($potato, true) . "</pre>";
