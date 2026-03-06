<?php
/**
 * Customer lookup API endpoint
 */
require __DIR__ . '/../../bootstrap.php';

use App\Core\Database;
use App\Core\Config;

header('Content-Type: application/json');

$phone = trim($_GET['phone'] ?? '');

if (empty($phone)) {
    echo json_encode(['found' => false]);
    exit;
}

$config = Config::get('database');
Database::init($config);
$pdo = Database::pdo();

$stmt = $pdo->prepare("SELECT id, name, email, phone, total_visits, total_spent FROM customers WHERE phone = :p LIMIT 1");
$stmt->execute(['p' => $phone]);
$customer = $stmt->fetch(PDO::FETCH_ASSOC);

if ($customer) {
    echo json_encode([
        'found' => true,
        'id' => (int) $customer['id'],
        'name' => $customer['name'],
        'email' => $customer['email'] ?? '',
        'phone' => $customer['phone'],
        'visits' => (int) $customer['total_visits'],
        'total_spent' => (float) $customer['total_spent']
    ]);
} else {
    echo json_encode(['found' => false]);
}
