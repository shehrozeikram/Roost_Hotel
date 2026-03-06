<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Services\StockService;
use PDO;
use RuntimeException;

class TransfersController extends Controller
{
    public function index(): void
    {
        if (!Auth::check()) {
            $this->redirect('/login.php');
            return;
        }

        $pdo = Database::pdo();
        $stock = new StockService();
        $message = null;
        $error = null;

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $action = $_POST['action'] ?? 'single';
            try {
                if ($action === 'bulk') {
                    // Bulk transfer from Main Store to Kitchen
                    $fromId = (int) ($_POST['from_location_id'] ?? 0);
                    $toId = (int) ($_POST['to_location_id'] ?? 0);
                    $itemIds = $_POST['item_ids'] ?? [];
                    $note = trim($_POST['note'] ?? 'Bulk transfer from Main Store to Kitchen');

                    if ($fromId <= 0 || $toId <= 0 || $fromId === $toId) {
                        throw new RuntimeException('Choose distinct source and destination locations.');
                    }
                    if (empty($itemIds) || !is_array($itemIds)) {
                        throw new RuntimeException('Select at least one item to transfer.');
                    }

                    $pdo->beginTransaction();

                    // Create transfer
                    $pdo->prepare("INSERT INTO stock_transfers (from_location_id, to_location_id, note) VALUES (:f, :t, :n)")
                        ->execute(['f' => $fromId, 't' => $toId, 'n' => $note]);
                    $transferId = (int) $pdo->lastInsertId();

                    $transferredCount = 0;
                    foreach ($itemIds as $itemId) {
                        $itemId = (int) $itemId;
                        if ($itemId <= 0) continue;

                        // Get available quantity in source location
                        $available = $pdo->prepare("
                            SELECT COALESCE(SUM(quantity), 0) AS total
                            FROM stock_batches
                            WHERE item_id = :i AND location_id = :l
                        ");
                        $available->execute(['i' => $itemId, 'l' => $fromId]);
                        $qty = (float) ($available->fetchColumn() ?: 0);

                        if ($qty <= 0) continue; // Skip items with no stock

                        // Add to transfer items
                        $pdo->prepare("INSERT INTO stock_transfer_items (transfer_id, item_id, qty) VALUES (:tr, :i, :q)")
                            ->execute(['tr' => $transferId, 'i' => $itemId, 'q' => $qty]);

                        // Issue from source
                        $stock->issueItem($itemId, $fromId, $qty, 'XFER-' . $transferId, 'Transfer out');

                        // Receive into destination
                        $pdo->prepare("INSERT INTO stock_batches (item_id, location_id, quantity, unit_cost, expires_at) VALUES (:i, :l, :q, 0, NULL)")
                            ->execute(['i' => $itemId, 'l' => $toId, 'q' => $qty]);
                        $batchId = (int) $pdo->lastInsertId();
                        $pdo->prepare("INSERT INTO stock_ledger (item_id, location_id, batch_id, change_qty, change_type, reference, note) VALUES (:i, :l, :b, :q, 'transfer', :r, :n)")
                            ->execute(['i' => $itemId, 'l' => $toId, 'b' => $batchId, 'q' => $qty, 'r' => 'XFER-' . $transferId, 'n' => 'Transfer in']);

                        $transferredCount++;
                    }

                    $pdo->commit();
                    $message = "Bulk transfer #{$transferId} completed. {$transferredCount} items transferred.";
                } else {
                    // Single item transfer (existing logic)
                    $fromId = (int) ($_POST['from_location_id'] ?? 0);
                    $toId = (int) ($_POST['to_location_id'] ?? 0);
                    $itemId = (int) ($_POST['item_id'] ?? 0);
                    $qty = (float) ($_POST['qty'] ?? 0);
                    $note = trim($_POST['note'] ?? '');

                    if ($fromId <= 0 || $toId <= 0 || $fromId === $toId) {
                        throw new RuntimeException('Choose distinct source and destination locations.');
                    }
                    if ($itemId <= 0 || $qty <= 0) {
                        throw new RuntimeException('Item and positive quantity are required.');
                    }
                    $pdo->beginTransaction();

                    // Create transfer
                    $pdo->prepare("INSERT INTO stock_transfers (from_location_id, to_location_id, note) VALUES (:f, :t, :n)")
                        ->execute(['f' => $fromId, 't' => $toId, 'n' => $note]);
                    $transferId = (int) $pdo->lastInsertId();
                    $pdo->prepare("INSERT INTO stock_transfer_items (transfer_id, item_id, qty) VALUES (:tr, :i, :q)")
                        ->execute(['tr' => $transferId, 'i' => $itemId, 'q' => $qty]);

                    // Issue from source (adjustment with reference)
                    $stock->issueItem($itemId, $fromId, $qty, 'XFER-' . $transferId, 'Transfer out');

                    // Receive into destination: create batch with zero cost (for simplicity)
                    $pdo->prepare("INSERT INTO stock_batches (item_id, location_id, quantity, unit_cost, expires_at) VALUES (:i, :l, :q, 0, NULL)")
                        ->execute(['i' => $itemId, 'l' => $toId, 'q' => $qty]);
                    $batchId = (int) $pdo->lastInsertId();
                    $pdo->prepare("INSERT INTO stock_ledger (item_id, location_id, batch_id, change_qty, change_type, reference, note) VALUES (:i, :l, :b, :q, 'transfer', :r, :n)")
                        ->execute(['i' => $itemId, 'l' => $toId, 'b' => $batchId, 'q' => $qty, 'r' => 'XFER-' . $transferId, 'n' => 'Transfer in']);

                    $pdo->commit();
                    $message = "Transfer #{$transferId} completed.";
                }
            } catch (\Throwable $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                $error = $e->getMessage();
            }
        }

        $items = $pdo->query("SELECT id, name FROM items ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
        $locations = $pdo->query("SELECT id, name FROM stock_locations ORDER BY (name = 'Kitchen') DESC, name ASC")->fetchAll(PDO::FETCH_ASSOC);
        $recent = $pdo->query("
            SELECT st.id, st.note, st.created_at, fl.name AS from_loc, tl.name AS to_loc, sti.qty, i.name AS item_name
            FROM stock_transfers st
            JOIN stock_transfer_items sti ON sti.transfer_id = st.id
            JOIN items i ON i.id = sti.item_id
            JOIN stock_locations fl ON fl.id = st.from_location_id
            JOIN stock_locations tl ON tl.id = st.to_location_id
            ORDER BY st.created_at DESC
            LIMIT 10
        ")->fetchAll(PDO::FETCH_ASSOC);

        // Get Main Store and Kitchen IDs
        $mainStoreId = null;
        $kitchenId = null;
        foreach ($locations as $loc) {
            if ($loc['name'] === 'Main Store') $mainStoreId = (int)$loc['id'];
            if ($loc['name'] === 'Kitchen') $kitchenId = (int)$loc['id'];
        }

        // Get available stock in Main Store for bulk transfer
        $mainStoreStock = [];
        if ($mainStoreId) {
            $mainStoreStock = $pdo->query("
                SELECT i.id, i.name, COALESCE(SUM(sb.quantity), 0) AS available_qty, u.symbol AS unit_symbol
                FROM items i
                LEFT JOIN stock_batches sb ON sb.item_id = i.id AND sb.location_id = {$mainStoreId}
                LEFT JOIN units u ON u.id = i.unit_id
                GROUP BY i.id, i.name, u.symbol
                HAVING available_qty > 0
                ORDER BY i.name ASC
            ")->fetchAll(PDO::FETCH_ASSOC);
        }

        $this->view('transfers', [
            'title' => 'Stock Transfers',
            'items' => $items,
            'locations' => $locations,
            'recent' => $recent,
            'mainStoreId' => $mainStoreId,
            'kitchenId' => $kitchenId,
            'mainStoreStock' => $mainStoreStock,
            'message' => $message,
            'error' => $error,
        ]);
    }
}
