<?php
require_once __DIR__ . '/../../bootstrap.php';

use App\Core\Auth;
use App\Core\Database;

header('Content-Type: application/json');

if (!Auth::check()) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$customerId = (int) ($_GET['customer_id'] ?? 0);
$amount = (float) ($_GET['amount'] ?? 0);

if ($customerId <= 0) {
    echo json_encode(['approved' => false, 'reason' => 'Invalid customer ID']);
    exit;
}

try {
    $pdo = Database::pdo();
    $stmt = $pdo->prepare("SELECT allow_credit, credit_limit, current_balance FROM customers WHERE id = :id");
    $stmt->execute(['id' => $customerId]);
    $customer = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$customer) {
        echo json_encode(['approved' => false, 'reason' => 'Customer not found']);
        exit;
    }

    if (!$customer['allow_credit']) {
        echo json_encode(['approved' => false, 'reason' => 'This customer is not approved for credit.']);
        exit;
    }

    $newBalance = $customer['current_balance'] + $amount;
    if ($customer['credit_limit'] > 0 && $newBalance > $customer['credit_limit']) {
        $remaining = $customer['credit_limit'] - $customer['current_balance'];
        echo json_encode([
            'approved' => false,
            'reason' => "Credit limit exceeded. Available: " . number_format($remaining, 2)
        ]);
        exit;
    }

    echo json_encode(['approved' => true]);

} catch (Exception $e) {
    echo json_encode(['approved' => false, 'reason' => 'Server error: ' . $e->getMessage()]);
}
