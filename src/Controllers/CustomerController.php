<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use PDO;

class CustomerController extends Controller
{
    public function index(): void
    {
        if (!Auth::check()) {
            $this->redirect('/login.php');
            return;
        }

        if (!Auth::can('reports')) {
            http_response_code(403);
            echo 'Forbidden: Customer management access restricted.';
            exit;
        }

        $pdo = Database::pdo();
        $message = null;
        $error = null;

        // Search and filter
        $search = trim($_GET['search'] ?? '');
        $sortBy = $_GET['sort'] ?? 'total_visits';
        $sortOrder = $_GET['order'] ?? 'DESC';

        $where = [];
        $params = [];

        // Handle Form Actions
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $action = $_POST['action'] ?? '';
            try {
                if ($action === 'create_customer') {
                    $name = trim($_POST['name'] ?? '');
                    $phone = trim($_POST['phone'] ?? '');
                    $email = trim($_POST['email'] ?? '');

                    if (!$name) {
                        throw new \RuntimeException("Customer Name is required.");
                    }

                    // Check duplicate phone
                    if ($phone) {
                        $exists = $pdo->prepare("SELECT id FROM customers WHERE phone = :p");
                        $exists->execute(['p' => $phone]);
                        if ($exists->fetchColumn()) {
                            throw new \RuntimeException("Customer with phone $phone already exists.");
                        }
                    }

                    $pdo->prepare("INSERT INTO customers (name, phone, email, first_visit_date, last_visit_date, total_visits) VALUES (:n, :p, :e, CURDATE(), CURDATE(), 0)")
                        ->execute(['n' => $name, 'p' => $phone ?: null, 'e' => $email ?: null]);

                    $message = "Customer '$name' added successfully.";
                }
            } catch (\Throwable $e) {
                $error = $e->getMessage();
            }
        }

        if ($search) {
            $where[] = "(name LIKE :search OR phone LIKE :search OR email LIKE :search)";
            $params['search'] = "%{$search}%";
        }

        $whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';
        $orderBy = in_array($sortBy, ['name', 'total_visits', 'total_spent', 'last_visit_date']) ? $sortBy : 'total_visits';
        $orderDir = strtoupper($sortOrder) === 'ASC' ? 'ASC' : 'DESC';

        $customers = $pdo->prepare("
            SELECT c.*, 
                   COUNT(DISTINCT o.id) AS order_count,
                   MAX(o.created_at) AS last_order_date
            FROM customers c
            LEFT JOIN orders o ON o.customer_id = c.id
            {$whereClause}
            GROUP BY c.id
            ORDER BY {$orderBy} {$orderDir}
            LIMIT 500
        ");
        $customers->execute($params);
        $customerList = $customers->fetchAll(PDO::FETCH_ASSOC);

        // Get customer order history for selected customer
        $selectedCustomerId = (int) ($_GET['customer_id'] ?? 0);
        $orderHistory = [];
        if ($selectedCustomerId > 0) {
            $history = $pdo->prepare("
                SELECT o.id, o.created_at, o.total, o.status, t.name AS table_name, o.service_mode
                FROM orders o
                LEFT JOIN dining_tables t ON t.id = o.table_id
                WHERE o.customer_id = :id
                ORDER BY o.created_at DESC
                LIMIT 50
            ");
            $history->execute(['id' => $selectedCustomerId]);
            $orderHistory = $history->fetchAll(PDO::FETCH_ASSOC);
        }

        $this->view('customers', [
            'title' => 'Customer Management',
            'customers' => $customerList,
            'orderHistory' => $orderHistory,
            'selectedCustomerId' => $selectedCustomerId,
            'search' => $search,
            'sortBy' => $sortBy,
            'sortOrder' => $sortOrder,
            'message' => $message,
            'error' => $error,
        ]);
    }
}
