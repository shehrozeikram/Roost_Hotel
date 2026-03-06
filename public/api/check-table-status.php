<?php
/**
 * Table Status Check API endpoint - Enhanced for editing
 */
require '/Users/Alessandro/Documents/cursor/shehroze/hotel/bootstrap.php';
use App\Core\Database;

header('Content-Type: application/json');

$tableId = (int) ($_GET['table_id'] ?? 0);

if ($tableId <= 0) {
    echo json_encode(['occupied' => false]);
    exit;
}

$pdo = Database::pdo();
$stmt = $pdo->prepare("SELECT id, status FROM orders WHERE table_id = :t AND status IN ('open', 'sent') LIMIT 1");
$stmt->execute(['t' => $tableId]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if ($order) {
    // Also fetch items
    $itemsStmt = $pdo->prepare("
        SELECT oi.recipe_id, r.name, oi.qty, oi.price
        FROM order_items oi
        JOIN recipes r ON r.id = oi.recipe_id
        WHERE oi.order_id = :oid
    ");
    $itemsStmt->execute(['oid' => $order['id']]);
    $items = $itemsStmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'occupied' => true,
        'order_id' => (int) $order['id'],
        'status' => $order['status'],
        'items' => $items
    ]);
} else {
    echo json_encode(['occupied' => false]);
}
