<?php
require_once __DIR__ . '/../bootstrap.php';
use App\Core\Database;

$pdo = Database::pdo();
$units = $pdo->query("SELECT * FROM units")->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($units);
