<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Services\StockService;
use PDO;
use RuntimeException;

class WastageController extends Controller
{
    public function index(): void
    {
        if (!Auth::check()) {
            $this->redirect('/login.php');
            return;
        }

        if (!Auth::can('kitchen')) {
            http_response_code(403);
            echo 'Forbidden: Wastage access restricted.';
            exit;
        }

        $pdo = Database::pdo();
        $stock = new StockService();
        $message = null;
        $error = null;

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $itemId = (int) ($_POST['item_id'] ?? 0);
            $locationId = (int) ($_POST['location_id'] ?? 0);
            $qty = (float) ($_POST['quantity'] ?? 0);
            $reason = trim($_POST['reason'] ?? '');

            try {
                if ($itemId <= 0 || $locationId <= 0 || $qty <= 0) {
                    throw new RuntimeException('Item, location, and positive quantity are required.');
                }

                $unitId = (int) ($_POST['unit_id'] ?? 0);
                if ($unitId <= 0) {
                    throw new RuntimeException('Unit is required.');
                }

                $pdo->beginTransaction();

                // Get item's base unit
                $stmt = $pdo->prepare("SELECT unit_id FROM items WHERE id = :id");
                $stmt->execute(['id' => $itemId]);
                $itemBaseUnitId = (int) $stmt->fetchColumn();

                // Convert to base unit
                $normalizedQty = \App\Services\UnitConverter::convert($qty, $unitId, $itemBaseUnitId);

                // 1. Deduct from stock
                $stock->issueItem($itemId, $locationId, $normalizedQty, 'WASTE-' . date('YmdHis'), 'Wastage: ' . $reason);

                // 2. Log wastage (recording normalized qty for consistency, or should we record original?)
                // Usually better to log normalized qty in the main log, or both. Let's do normalized for now.
                $pdo->prepare("INSERT INTO wastage_logs (item_id, location_id, quantity, reason) VALUES (:i, :l, :q, :r)")
                    ->execute(['i' => $itemId, 'l' => $locationId, 'q' => $normalizedQty, 'r' => $reason]);

                $pdo->commit();
                $message = 'Wastage recorded and stock deducted (normalized to item base unit).';
            } catch (\Throwable $e) {
                if ($pdo->inTransaction())
                    $pdo->rollBack();
                $error = $e->getMessage();
            }
        }

        $items = $pdo->query("SELECT id, name FROM items ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
        $units = $pdo->query("SELECT * FROM units ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
        $locations = $pdo->query("SELECT id, name FROM stock_locations ORDER BY (name = 'Kitchen') DESC, name ASC")->fetchAll(PDO::FETCH_ASSOC);
        $recent = $pdo->query("
            SELECT w.*, i.name AS item_name, l.name AS location_name, u.symbol
            FROM wastage_logs w
            JOIN items i ON i.id = w.item_id
            JOIN units u ON u.id = i.unit_id
            JOIN stock_locations l ON l.id = w.location_id
            ORDER BY w.created_at DESC
            LIMIT 15
        ")->fetchAll(PDO::FETCH_ASSOC);

        $this->view('wastage', [
            'title' => 'Wastage Management',
            'items' => $items,
            'units' => $units,
            'locations' => $locations,
            'recent' => $recent,
            'message' => $message,
            'error' => $error,
        ]);
    }

    public function report(): void
    {
        if (!Auth::check()) {
            $this->redirect('/login.php');
            return;
        }

        $pdo = Database::pdo();
        $from = $_GET['from'] ?? date('Y-m-d', strtotime('-7 days'));
        $to = $_GET['to'] ?? date('Y-m-d');

        // Theoretical vs Actual analysis
        // We compare sum of manual wastage vs sum of recipe-based issue ledger entries
        $analysis = $pdo->prepare("
            SELECT i.name, u.symbol,
                   ABS(SUM(CASE WHEN sl.note LIKE 'Recipe deduction%' THEN sl.change_qty ELSE 0 END)) AS theoretical_usage,
                   ABS(SUM(CASE WHEN sl.note LIKE 'Wastage%' THEN sl.change_qty ELSE 0 END)) AS actual_wastage
            FROM items i
            JOIN units u ON u.id = i.unit_id
            JOIN stock_ledger sl ON sl.item_id = i.id
            WHERE sl.created_at BETWEEN :f AND :t
            GROUP BY i.id, i.name, u.symbol
            HAVING theoretical_usage > 0 OR actual_wastage > 0
        ");
        $analysis->execute(['f' => $from . ' 00:00:00', 't' => $to . ' 23:59:59']);
        $rows = $analysis->fetchAll(PDO::FETCH_ASSOC);

        $this->view('wastage_report', [
            'title' => 'Yield & Wastage Report',
            'rows' => $rows,
            'from' => $from,
            'to' => $to,
        ]);
    }
}
