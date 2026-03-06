<?php
require __DIR__ . '/../bootstrap.php';
use App\Core\Database;
$pdo = Database::pdo();
echo "UNPAID CREDIT ORDERS:\n";
print_r($pdo->query("SELECT o.id, o.customer_id, o.total_amount, o.status, c.name FROM orders o JOIN customers c ON c.id = o.customer_id WHERE o.payment_method = 'credit' LIMIT 10")->fetchAll(PDO::FETCH_ASSOC));
