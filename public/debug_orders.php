<?php
require_once __DIR__ . '/../bootstrap.php';
use App\Core\Database;

try {
    $pdo = Database::pdo();
    echo "<h1>Orders Debug</h1>";

    echo "<h2>All Orders (Last 20)</h2>";
    $stmt = $pdo->query("SELECT o.id, o.table_id, o.service_mode, o.status, o.total, o.created_at, t.name as table_name 
                         FROM orders o 
                         LEFT JOIN dining_tables t ON t.id = o.table_id 
                         ORDER BY o.created_at DESC 
                         LIMIT 20");
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Table ID</th><th>Table Name</th><th>Service Mode</th><th>Status</th><th>Total</th><th>Created At</th></tr>";
    foreach ($orders as $o) {
        echo "<tr>";
        echo "<td>" . $o['id'] . "</td>";
        echo "<td>" . ($o['table_id'] ?: 'NULL') . "</td>";
        echo "<td>" . ($o['table_name'] ?: 'N/A') . "</td>";
        echo "<td>" . $o['service_mode'] . "</td>";
        echo "<td><strong>" . $o['status'] . "</strong></td>";
        echo "<td>" . $o['total'] . "</td>";
        echo "<td>" . $o['created_at'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";

    echo "<h2>Orders with status 'open' or 'sent'</h2>";
    $stmt2 = $pdo->query("SELECT COUNT(*) as count, status FROM orders WHERE status IN ('open', 'sent') GROUP BY status");
    $counts = $stmt2->fetchAll(PDO::FETCH_ASSOC);
    echo "<pre>";
    print_r($counts);
    echo "</pre>";

    echo "<h2>All distinct statuses</h2>";
    $stmt3 = $pdo->query("SELECT DISTINCT status FROM orders");
    $statuses = $stmt3->fetchAll(PDO::FETCH_COLUMN);
    echo "<pre>";
    print_r($statuses);
    echo "</pre>";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
