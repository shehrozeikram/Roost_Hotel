<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use PDO;
use RuntimeException;

class DiscountsController extends Controller
{
    public function index(): void
    {
        if (!Auth::check()) {
            $this->redirect('/login.php');
            return;
        }

        if (!Auth::can('pos')) {
            http_response_code(403);
            echo 'Forbidden: POS access restricted.';
            exit;
        }

        $pdo = Database::pdo();
        $message = null;
        $error = null;

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $action = $_POST['action'] ?? '';
            try {
                if ($action === 'discount') {
                    $orderId = (int) ($_POST['order_id'] ?? 0);
                    $amount = (float) ($_POST['amount'] ?? 0);
                    $reason = trim($_POST['reason'] ?? '');
                    if ($orderId <= 0 || $amount <= 0) {
                        throw new RuntimeException('Order ID and positive amount required.');
                    }
                    $pdo->prepare("INSERT INTO payments (order_id, method, amount) VALUES (:o, :m, :a)")
                        ->execute(['o' => $orderId, 'm' => 'discount', 'a' => -$amount]);
                    $message = 'Discount recorded (reduces revenue). Amount: Rs ' . number_format($amount, 2);
                } elseif ($action === 'void') {
                    $orderId = (int) ($_POST['order_id'] ?? 0);
                    $reason = trim($_POST['reason'] ?? '');
                    if ($orderId <= 0) {
                        throw new RuntimeException('Order ID required.');
                    }
                    $pdo->prepare("UPDATE orders SET status = 'void' WHERE id = :id")->execute(['id' => $orderId]);
                    $message = 'Order voided (no revenue).';
                }
            } catch (\Throwable $e) {
                $error = $e->getMessage();
            }
        }

        $orders = $pdo->query("SELECT id, status, total, created_at FROM orders ORDER BY created_at DESC LIMIT 20")->fetchAll(PDO::FETCH_ASSOC);

        $this->view('discounts', [
            'title' => 'Discounts / Voids',
            'orders' => $orders,
            'message' => $message,
            'error' => $error,
        ]);
    }
}
