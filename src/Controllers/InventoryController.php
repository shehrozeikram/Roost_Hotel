<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Services\StockService;
use PDO;

class InventoryController extends Controller
{
    public function index(): void
    {
        if (!Auth::check()) {
            $this->redirect('/login.php');
            return;
        }

        if (!Auth::can('inventory')) {
            http_response_code(403);
            echo 'Forbidden: Inventory access restricted.';
            exit;
        }

        $pdo = Database::pdo();
        $stock = new StockService();
        $message = null;
        $error = null;

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $action = $_POST['action'] ?? '';
            try {
                if ($action === 'receive') {
                    $itemId = (int) ($_POST['item_id'] ?? 0);
                    $locationId = (int) ($_POST['location_id'] ?? 0);
                    $qty = (float) ($_POST['quantity'] ?? 0);
                    $unitId = (int) ($_POST['unit_id'] ?? 0);
                    $cost = (float) ($_POST['unit_cost'] ?? 0);
                    $expires = $_POST['expires_at'] ?? null;
                    if ($itemId <= 0 || $locationId <= 0 || $qty <= 0 || $cost < 0 || $unitId <= 0) {
                        throw new \InvalidArgumentException('Please provide item, location, unit, quantity (>0), and cost (>=0).');
                    }

                    // Get item's base unit
                    $stmt = $pdo->prepare("SELECT unit_id FROM items WHERE id = :id");
                    $stmt->execute(['id' => $itemId]);
                    $itemBaseUnitId = (int) $stmt->fetchColumn();

                    // Convert to base unit
                    $normalizedQty = \App\Services\UnitConverter::convert($qty, $unitId, $itemBaseUnitId);

                    // Normalize cost: Total cost must remain constant. (qty * cost) = (norm_qty * norm_cost)
                    // So norm_cost = (qty * cost) / norm_qty
                    $normalizedCost = ($qty * $cost) / $normalizedQty;

                    $stmt = $pdo->prepare('INSERT INTO stock_batches (item_id, location_id, quantity, unit_cost, expires_at) VALUES (:i, :l, :q, :c, :e)');
                    $stmt->execute([
                        'i' => $itemId,
                        'l' => $locationId,
                        'q' => $normalizedQty,
                        'c' => $normalizedCost,
                        'e' => $expires ?: null,
                    ]);
                    $batchId = (int) $pdo->lastInsertId();
                    $ledger = $pdo->prepare('INSERT INTO stock_ledger (item_id, location_id, batch_id, change_qty, change_type, reference, note) VALUES (:i, :l, :b, :q, :t, :r, :n)');
                    $ledger->execute([
                        'i' => $itemId,
                        'l' => $locationId,
                        'b' => $batchId,
                        'q' => $normalizedQty,
                        't' => 'receipt',
                        'r' => 'RECEIPT-' . $batchId,
                        'n' => 'Manual receipt',
                    ]);
                    $message = 'Stock received and normalized to item base unit.';
                } elseif ($action === 'adjust') {
                    $itemId = (int) ($_POST['item_id'] ?? 0);
                    $locationId = (int) ($_POST['location_id'] ?? 0);
                    $delta = (float) ($_POST['delta_qty'] ?? 0);
                    $unitId = (int) ($_POST['unit_id'] ?? 0);

                    if ($itemId <= 0 || $locationId <= 0 || $delta == 0.0 || $unitId <= 0) {
                        throw new \InvalidArgumentException('Please provide item, location, unit, and a non-zero adjustment quantity.');
                    }

                    // Get item's base unit
                    $stmt = $pdo->prepare("SELECT unit_id FROM items WHERE id = :id");
                    $stmt->execute(['id' => $itemId]);
                    $itemBaseUnitId = (int) $stmt->fetchColumn();

                    // Convert to base unit
                    $normalizedDelta = \App\Services\UnitConverter::convert(abs($delta), $unitId, $itemBaseUnitId);
                    if ($delta < 0)
                        $normalizedDelta = -$normalizedDelta;

                    if ($delta > 0) {
                        // Positive adjustment -> add batch with zero cost
                        $stmt = $pdo->prepare('INSERT INTO stock_batches (item_id, location_id, quantity, unit_cost, expires_at) VALUES (:i, :l, :q, 0, NULL)');
                        $stmt->execute(['i' => $itemId, 'l' => $locationId, 'q' => $normalizedDelta]);
                        $batchId = (int) $pdo->lastInsertId();
                        $reason = $_POST['reason_id'] ?? 'Manual adjustment';
                        $pdo->prepare('INSERT INTO stock_ledger (item_id, location_id, batch_id, change_qty, change_type, reference, note) VALUES (:i, :l, :b, :q, :t, :r, :n)')
                            ->execute([
                                'i' => $itemId,
                                'l' => $locationId,
                                'b' => $batchId,
                                'q' => $normalizedDelta,
                                't' => 'adjustment',
                                'r' => 'ADJ+' . $batchId,
                                'n' => $reason,
                            ]);
                    } else {
                        // Negative adjustment -> consume stock
                        $reason = $_POST['reason_id'] ?? 'Manual adjustment';
                        $stock->issueItem($itemId, $locationId, abs($normalizedDelta), 'ADJ-', $reason);
                    }
                    $message = 'Stock adjusted and normalized.';
                }
            } catch (\Throwable $e) {
                $error = $e->getMessage();
            }
        }

        // Items with total stock
        $items = $pdo->query("
            SELECT i.id, i.name, i.category, i.sku, i.upc, i.min_qty, i.max_qty,
                   u.symbol,
                   COALESCE(SUM(b.quantity), 0) AS total_qty
            FROM items i
            JOIN units u ON u.id = i.unit_id
            LEFT JOIN stock_batches b ON b.item_id = i.id
            GROUP BY i.id, i.name, i.category, i.sku, i.upc, i.min_qty, i.max_qty, u.symbol
            ORDER BY i.name ASC
        ")->fetchAll(PDO::FETCH_ASSOC);


        // Latest batches
        $batches = $pdo->query("
            SELECT b.id, i.name AS item_name, l.name AS location_name, b.quantity, b.unit_cost, b.expires_at, b.created_at
            FROM stock_batches b
            JOIN items i ON i.id = b.item_id
            JOIN stock_locations l ON l.id = b.location_id
            ORDER BY b.created_at DESC
            LIMIT 10
        ")->fetchAll(PDO::FETCH_ASSOC);

        // Recent ledger entries
        $ledger = $pdo->query("
            SELECT sl.id, i.name AS item_name, l.name AS location_name, sl.change_qty, sl.change_type, sl.reference, sl.note, sl.created_at
            FROM stock_ledger sl
            JOIN items i ON i.id = sl.item_id
            JOIN stock_locations l ON l.id = sl.location_id
            ORDER BY sl.created_at DESC
            LIMIT 10
        ")->fetchAll(PDO::FETCH_ASSOC);

        $itemsList = $pdo->query("SELECT id, name FROM items ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
        $units = $pdo->query("SELECT * FROM units ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
        $locations = $pdo->query("SELECT id, name FROM stock_locations ORDER BY (name = 'Kitchen') DESC, name ASC")->fetchAll(PDO::FETCH_ASSOC);
        $reasons = $pdo->query("SELECT * FROM adjustment_reasons ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

        // Calculate counts for badges
        $lowCount = 0;
        foreach ($items as $item) {
            if ($item['min_qty'] > 0 && $item['total_qty'] < $item['min_qty']) {
                $lowCount++;
            }
        }

        $expStmt = $pdo->prepare("
            SELECT COUNT(*) FROM stock_batches
            WHERE expires_at IS NOT NULL
              AND expires_at BETWEEN :t AND DATE_ADD(:t, INTERVAL 7 DAY)
        ");
        $today = date('Y-m-d');
        $expStmt->execute(['t' => $today]);
        $expCount = (int) ($expStmt->fetchColumn() ?: 0);

        $this->view('inventory', [
            'title' => 'Inventory',
            'items' => $items,
            'batches' => $batches,
            'ledger' => $ledger,
            'itemsList' => $itemsList,
            'units' => $units,
            'locations' => $locations,
            'reasons' => $reasons,
            'lowCount' => $lowCount,
            'expCount' => $expCount,
            'message' => $message,
            'error' => $error,
        ]);
    }
}
