<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use PDO;
use RuntimeException;

class KdsController extends Controller
{
    public function index(): void
    {
        if (!Auth::check()) {
            $this->redirect('/login.php');
            return;
        }

        if (!Auth::can('kitchen')) {
            http_response_code(403);
            echo 'Forbidden: KDS access restricted.';
            exit;
        }

        $pdo = Database::pdo();
        $message = null;
        $error = null;
        $stationFilter = $_GET['station'] ?? 'All';

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $itemId = (int) ($_POST['item_id'] ?? 0);
            if ($itemId > 0) {
                try {
                    $pdo->prepare("UPDATE order_items SET status = 'completed' WHERE id = :id")
                        ->execute(['id' => $itemId]);
                    $message = "Item marked as completed.";
                } catch (\Throwable $e) {
                    $error = $e->getMessage();
                }
            }
        }

        // Fetch all fired items filtered by station
        $query = "
            SELECT oi.id, oi.qty, oi.note, r.name AS recipe_name, r.station, oi.created_at, 
                   o.id AS order_id, t.name AS table_name, o.service_mode
            FROM order_items oi
            JOIN recipes r ON r.id = oi.recipe_id
            JOIN orders o ON o.id = oi.order_id
            LEFT JOIN dining_tables t ON t.id = o.table_id
            WHERE oi.status = 'fired'
        ";
        $params = [];
        if ($stationFilter !== 'All') {
            $query .= " AND r.station = :s";
            $params['s'] = $stationFilter;
        }
        $query .= " ORDER BY oi.created_at ASC";

        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $stations = $pdo->query("SELECT DISTINCT station FROM recipes WHERE station IS NOT NULL ORDER BY station ASC")->fetchAll(PDO::FETCH_COLUMN);

        $this->view('kds', [
            'title' => 'Kitchen Display System',
            'items' => $items,
            'stations' => $stations,
            'currentStation' => $stationFilter,
            'message' => $message,
            'error' => $error,
        ]);
    }
}
