<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use PDO;

class CreditController extends Controller
{
    public function index()
    {
        Auth::requireRole(['admin']);
        $pdo = Database::pdo();
        $message = null;
        $error = null;

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $action = $_POST['action'] ?? '';
            try {
                if ($action === 'enable_credit') {
                    $customerId = (int) $_POST['customer_id'];
                    $limit = (float) $_POST['limit'];
                    $allow = isset($_POST['allow_credit']) ? 1 : 0;

                    $pdo->prepare("UPDATE customers SET allow_credit = :a, credit_limit = :l WHERE id = :id")
                        ->execute(['a' => $allow, 'l' => $limit, 'id' => $customerId]);
                    $message = "Credit settings updated.";
                } elseif ($action === 'add_payment') {
                    $customerId = (int) $_POST['customer_id'];
                    $amount = (float) $_POST['amount'];
                    $orderId = !empty($_POST['order_id']) ? (int) $_POST['order_id'] : null;
                    $note = trim($_POST['note'] ?? '');

                    if ($amount <= 0)
                        throw new \Exception("Amount must be positive.");

                    $pdo->beginTransaction();

                    // 1. Get current balance
                    $stmt = $pdo->prepare("SELECT current_balance FROM customers WHERE id = :id FOR UPDATE");
                    $stmt->execute(['id' => $customerId]);
                    $currentBalance = (float) $stmt->fetchColumn();

                    // 2. New balance (Payment reduces debt)
                    $newBalance = $currentBalance - $amount;

                    // 3. Update customer
                    $pdo->prepare("UPDATE customers SET current_balance = :b, last_visit_date = CURDATE() WHERE id = :id")
                        ->execute(['b' => $newBalance, 'id' => $customerId]);

                    // 4. Ledger entry
                    $pdo->prepare("INSERT INTO credit_ledger (customer_id, type, amount, balance_after, note, order_id, created_by) VALUES (:cid, 'credit', :amt, :bal, :n, :oid, :uid)")
                        ->execute([
                            'cid' => $customerId,
                            'amt' => $amount,
                            'bal' => $newBalance,
                            'n' => $note ?: 'Manual Payment',
                            'oid' => $orderId,
                            'uid' => Auth::user()->id
                        ]);

                    $pdo->commit();
                    $message = "Payment of " . number_format($amount, 2) . " received.";
                }
            } catch (\Throwable $e) {
                if ($pdo->inTransaction())
                    $pdo->rollBack();
                $error = $e->getMessage();
            }
        }

        // Fetch credit customers (those allowed or with balance)
        $customers = $pdo->query("
            SELECT * FROM customers 
            WHERE allow_credit = 1 OR current_balance > 0 
            ORDER BY name ASC
        ")->fetchAll(PDO::FETCH_ASSOC);

        // Fetch all customers for selection to enable credit
        $allCustomers = $pdo->query("SELECT id, name, phone FROM customers ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

        // Fetch unpaid credit orders for each customer
        $unpaidOrders = $pdo->query("
            SELECT o.customer_id, o.id, o.total, o.created_at 
            FROM orders o
            JOIN payments p ON p.order_id = o.id
            WHERE p.method = 'credit' 
            ORDER BY o.created_at DESC
        ")->fetchAll(PDO::FETCH_GROUP | PDO::FETCH_ASSOC);

        $this->view('credit_management', [
            'title' => 'Credit Management',
            'customers' => $customers,
            'allCustomers' => $allCustomers,
            'unpaidOrders' => $unpaidOrders,
            'message' => $message,
            'error' => $error
        ]);
    }

    public function ledger()
    {
        Auth::requireRole(['admin']);
        $pdo = Database::pdo();

        $customerId = (int) ($_GET['id'] ?? 0);
        if (!$customerId) {
            header("Location: /credit");
            exit;
        }

        $customer = $pdo->prepare("SELECT * FROM customers WHERE id = :id");
        $customer->execute(['id' => $customerId]);
        $customer = $customer->fetch(PDO::FETCH_ASSOC);

        if (!$customer) {
            echo "Customer not found";
            exit;
        }

        $ledger = $pdo->prepare("
            SELECT cl.*, o.id as order_ref, u.name as creator
            FROM credit_ledger cl
            LEFT JOIN orders o ON o.id = cl.order_id
            LEFT JOIN users u ON u.id = cl.created_by
            WHERE cl.customer_id = :id
            ORDER BY cl.created_at DESC
        ");
        $ledger->execute(['id' => $customerId]);
        $transactions = $ledger->fetchAll(PDO::FETCH_ASSOC);

        $this->view('credit_ledger', [
            'title' => 'Credit Ledger: ' . $customer['name'],
            'customer' => $customer,
            'transactions' => $transactions
        ]);
    }
}
