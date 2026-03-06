<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use PDO;
use RuntimeException;

class ProcurementController extends Controller
{
    public function index(): void
    {
        if (!Auth::check()) {
            $this->redirect('/login.php');
            return;
        }

        if (!Auth::can('procurement')) {
            http_response_code(403);
            echo 'Forbidden: Procurement access restricted.';
            exit;
        }

        $pdo = Database::pdo();
        $message = null;
        $error = null;

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $action = $_POST['action'] ?? '';
            try {
                if ($action === 'supplier') {
                    $name = trim($_POST['name'] ?? '');
                    $contact = trim($_POST['contact'] ?? '');
                    $phone = trim($_POST['phone'] ?? '');
                    $email = trim($_POST['email'] ?? '');
                    if ($name === '') {
                        throw new RuntimeException('Supplier name is required.');
                    }
                    $stmt = $pdo->prepare("INSERT INTO suppliers (name, contact, phone, email) VALUES (:n, :c, :p, :e)");
                    $stmt->execute(['n' => $name, 'c' => $contact, 'p' => $phone, 'e' => $email]);
                    $message = 'Supplier added.';
                } elseif ($action === 'po') {
                    $supplierId = (int) ($_POST['supplier_id'] ?? 0);
                    $itemId = (int) ($_POST['item_id'] ?? 0);
                    $qty = (float) ($_POST['qty'] ?? 0);
                    $unitId = (int) ($_POST['unit_id'] ?? 0);
                    $cost = (float) ($_POST['unit_cost'] ?? 0);
                    $expected = $_POST['expected_at'] ?? null;

                    if ($supplierId <= 0 || $itemId <= 0 || $qty <= 0 || $cost < 0 || $unitId <= 0) {
                        throw new RuntimeException('Supplier, item, unit, qty (>0), and cost (>=0) are required.');
                    }

                    // Get item's base unit
                    $stmt = $pdo->prepare("SELECT unit_id FROM items WHERE id = :id");
                    $stmt->execute(['id' => $itemId]);
                    $itemBaseUnitId = (int) $stmt->fetchColumn();

                    $normalizedQty = \App\Services\UnitConverter::convert($qty, $unitId, $itemBaseUnitId);
                    $normalizedCost = ($qty * $cost) / $normalizedQty;

                    $pdo->beginTransaction();
                    $pdo->prepare("INSERT INTO purchase_orders (supplier_id, status, expected_at) VALUES (:s, 'draft', :d)")
                        ->execute(['s' => $supplierId, 'd' => $expected ?: null]);
                    $poId = (int) $pdo->lastInsertId();
                    $pdo->prepare("INSERT INTO po_items (po_id, item_id, qty, unit_cost) VALUES (:p, :i, :q, :c)")
                        ->execute(['p' => $poId, 'i' => $itemId, 'q' => $normalizedQty, 'c' => $normalizedCost]);
                    $pdo->commit();
                    $message = "Draft PO #{$poId} created (normalized to base unit).";
                } elseif ($action === 'po_status') {
                    $poId = (int) ($_POST['po_id'] ?? 0);
                    $status = $_POST['status'] ?? 'draft';
                    if ($poId <= 0)
                        throw new RuntimeException('Invalid PO.');
                    $pdo->prepare("UPDATE purchase_orders SET status = :s WHERE id = :id")->execute(['s' => $status, 'id' => $poId]);
                    $message = "PO status updated to {$status}.";
                } elseif ($action === 'grn') {
                    $supplierId = (int) ($_POST['supplier_id'] ?? 0);
                    $poId = (int) ($_POST['po_id'] ?? 0);
                    $itemId = (int) ($_POST['item_id'] ?? 0);
                    $locationId = (int) ($_POST['location_id'] ?? 0);
                    $qty = (float) ($_POST['qty'] ?? 0);
                    $unitId = (int) ($_POST['unit_id'] ?? 0);
                    $cost = (float) ($_POST['unit_cost'] ?? 0);
                    $expires = $_POST['expires_at'] ?? null;

                    if ($itemId <= 0 || $locationId <= 0 || $qty <= 0 || $cost < 0 || $unitId <= 0) {
                        throw new RuntimeException('Item, location, unit, qty (>0), and cost (>=0) are required.');
                    }

                    // Get item's base unit
                    $stmt = $pdo->prepare("SELECT unit_id FROM items WHERE id = :id");
                    $stmt->execute(['id' => $itemId]);
                    $itemBaseUnitId = (int) $stmt->fetchColumn();

                    $normalizedQty = \App\Services\UnitConverter::convert($qty, $unitId, $itemBaseUnitId);
                    $normalizedCost = ($qty * $cost) / $normalizedQty;

                    $pdo->beginTransaction();
                    $pdo->prepare("INSERT INTO grns (po_id, supplier_id) VALUES (:p, :s)")
                        ->execute(['p' => $poId ?: null, 's' => $supplierId ?: null]);
                    $grnId = (int) $pdo->lastInsertId();
                    $pdo->prepare("INSERT INTO stock_batches (item_id, location_id, quantity, unit_cost, expires_at) VALUES (:i, :l, :q, :c, :e)")
                        ->execute(['i' => $itemId, 'l' => $locationId, 'q' => $normalizedQty, 'c' => $normalizedCost, 'e' => $expires ?: null]);
                    $batchId = (int) $pdo->lastInsertId();
                    $pdo->prepare("INSERT INTO stock_ledger (item_id, location_id, batch_id, change_qty, change_type, reference, note) VALUES (:i, :l, :b, :q, 'receipt', :r, :n)")
                        ->execute(['i' => $itemId, 'l' => $locationId, 'b' => $batchId, 'q' => $normalizedQty, 'r' => 'GRN#' . $grnId, 'n' => 'GRN receipt']);
                    $pdo->prepare("INSERT INTO grn_items (grn_id, item_id, location_id, qty, unit_cost, expires_at, batch_id) VALUES (:g, :i, :l, :q, :c, :e, :b)")
                        ->execute(['g' => $grnId, 'i' => $itemId, 'l' => $locationId, 'q' => $normalizedQty, 'c' => $normalizedCost, 'e' => $expires ?: null, 'b' => $batchId]);

                    if ($poId > 0) {
                        $pdo->prepare("UPDATE purchase_orders SET status = 'received' WHERE id = :id")->execute(['id' => $poId]);
                    }
                    $pdo->commit();
                    $message = "GRN #{$grnId} received.";
                } elseif ($action === 'invoice') {
                    $supplierId = (int) ($_POST['supplier_id'] ?? 0);
                    $invNum = trim($_POST['invoice_number'] ?? '');
                    $amount = (float) ($_POST['amount'] ?? 0);
                    $date = $_POST['invoice_date'] ?? date('Y-m-d');
                    $grnItemId = (int) ($_POST['grn_item_id'] ?? 0);

                    if ($supplierId <= 0 || $invNum === '' || $amount <= 0) {
                        throw new RuntimeException('Supplier, invoice number, and amount are required.');
                    }

                    $pdo->beginTransaction();
                    $pdo->prepare("INSERT INTO invoices (supplier_id, invoice_number, amount, invoice_date) VALUES (:s, :n, :a, :d)")
                        ->execute(['s' => $supplierId, 'n' => $invNum, 'a' => $amount, 'd' => $date]);
                    $invId = (int) $pdo->lastInsertId();

                    if ($grnItemId > 0) {
                        $grnItem = $pdo->prepare("SELECT item_id, qty, unit_cost FROM grn_items WHERE id = :id");
                        $grnItem->execute(['id' => $grnItemId]);
                        $gi = $grnItem->fetch();
                        if ($gi) {
                            $pdo->prepare("INSERT INTO invoice_items (invoice_id, grn_item_id, item_id, qty, unit_cost) VALUES (:in, :gi, :it, :q, :c)")
                                ->execute(['in' => $invId, 'gi' => $grnItemId, 'it' => $gi['item_id'], 'q' => $gi['qty'], 'c' => $gi['unit_cost']]);
                        }
                    }
                    $pdo->commit();
                    $message = "Invoice #{$invNum} recorded.";
                }
            } catch (\Throwable $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                $error = $e->getMessage();
            }
        }

        $suppliers = $pdo->query("SELECT * FROM suppliers ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
        $pos = $pdo->query("SELECT po.id, s.name AS supplier, po.status, po.expected_at, po.created_at FROM purchase_orders po JOIN suppliers s ON s.id = po.supplier_id ORDER BY po.created_at DESC LIMIT 20")->fetchAll(PDO::FETCH_ASSOC);
        $grnItems = $pdo->query("SELECT gi.id, i.name, gi.qty, gi.unit_cost, g.created_at FROM grn_items gi JOIN items i ON i.id = gi.item_id JOIN grns g ON g.id = gi.grn_id ORDER BY g.created_at DESC LIMIT 20")->fetchAll(PDO::FETCH_ASSOC);
        $invoices = $pdo->query("SELECT inv.*, s.name AS supplier_name FROM invoices inv JOIN suppliers s ON s.id = inv.supplier_id ORDER BY inv.created_at DESC LIMIT 20")->fetchAll(PDO::FETCH_ASSOC);

        // 3-way match check
        $match = $pdo->query("
            SELECT i.name, pi.qty AS po_qty, pi.unit_cost AS po_cost,
                   gi.qty AS grn_qty, gi.unit_cost AS grn_cost,
                   ii.qty AS inv_qty, ii.unit_cost AS inv_cost
            FROM invoice_items ii
            JOIN items i ON i.id = ii.item_id
            JOIN grn_items gi ON gi.id = ii.grn_item_id
            JOIN grns g ON g.id = gi.grn_id
            JOIN po_items pi ON pi.po_id = g.po_id AND pi.item_id = gi.item_id
            ORDER BY ii.id DESC LIMIT 10
        ")->fetchAll(PDO::FETCH_ASSOC);

        $items = $pdo->query("SELECT id, name FROM items ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
        $units = $pdo->query("SELECT * FROM units ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
        $locations = $pdo->query("SELECT id, name FROM stock_locations ORDER BY (name = 'Kitchen') DESC, name ASC")->fetchAll(PDO::FETCH_ASSOC);

        // Count open POs (draft, sent, approved statuses)
        $poCount = (int) $pdo->query("SELECT COUNT(*) FROM purchase_orders WHERE status IN ('draft', 'sent', 'approved')")->fetchColumn();

        $this->view('procurement', [
            'title' => 'Procurement',
            'suppliers' => $suppliers,
            'pos' => $pos,
            'grnItems' => $grnItems,
            'invoices' => $invoices,
            'items' => $items,
            'units' => $units,
            'locations' => $locations,
            'poCount' => $poCount,
            'message' => $message,
            'error' => $error,
        ]);
    }
}
