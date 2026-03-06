<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Auth;
use PDO;

class StatusController extends Controller
{
    public function index(): void
    {
        if (!Auth::check()) {
            $this->redirect('/login.php');
            return;
        }

        if (!Auth::can('status')) {
            http_response_code(403);
            echo 'Forbidden: Status access restricted to Admin.';
            exit;
        }

        $pdo = Database::pdo();

        $tablesExpected = [
            'roles', 'users', 'units', 'unit_conversions', 'stock_locations',
            'items', 'stock_batches', 'stock_ledger', 'recipes', 'recipe_items',
            'dining_tables', 'orders', 'kots', 'order_items', 'payments',
        ];

        $counts = [];
        $missing = [];

        foreach ($tablesExpected as $table) {
            try {
                $stmt = $pdo->query("SELECT COUNT(*) AS c FROM `$table`");
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                $counts[$table] = (int) ($row['c'] ?? 0);
            } catch (\Throwable $e) {
                $missing[] = $table;
            }
        }

        $this->view('status', [
            'counts' => $counts,
            'missing' => $missing,
        ]);
    }
}
