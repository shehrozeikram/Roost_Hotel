<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Services\StockService;
use PDO;
use RuntimeException;

class PosTestController extends Controller
{
    public function fire(): void
    {
        if (!Auth::check()) {
            $this->redirect('/login.php');
            return;
        }

        $pdo = Database::pdo();
        $stock = new StockService();

        $message = null;
        $error = null;

        // Load dropdown data
        $tables = $pdo->query("SELECT id, name FROM dining_tables ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);
        $recipes = $pdo->query("SELECT id, name FROM recipes ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
        $locations = $pdo->query("SELECT id, name FROM stock_locations ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
        $firstTableId = $tables[0]['id'] ?? null;
        $firstLocationId = $locations[0]['id'] ?? null;

        // default prices map (simple)
        $defaultPrices = [];
        foreach ($recipes as $r) {
            $name = strtolower($r['name']);
            if (str_contains($name, 'karahi')) {
                $defaultPrices[$r['id']] = 1800.0;
            } else {
                $defaultPrices[$r['id']] = 500.0;
            }
        }

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $tableId = (int) ($_POST['table_id'] ?? 0);
            $recipeId = (int) ($_POST['recipe_id'] ?? 0);
            $qty = (float) ($_POST['qty'] ?? 0);
            $locationId = (int) ($_POST['location_id'] ?? 0);
            $price = (float) ($_POST['price'] ?? 0);
            $taxRate = (float) ($_POST['tax_rate'] ?? 0);
            $paymentMethod = $_POST['payment_method'] ?? 'cash';
            $paymentAmount = (float) ($_POST['payment_amount'] ?? 0);
            $roomRef = trim($_POST['room_ref'] ?? '');
            $bookingId = (int) ($_POST['booking_id'] ?? 0);

            try {
                if ($tableId <= 0 && $firstTableId) {
                    $tableId = (int) $firstTableId;
                }
                if ($locationId <= 0 && $firstLocationId) {
                    $locationId = (int) $firstLocationId;
                }
                if ($tableId <= 0 || $recipeId <= 0 || $locationId <= 0 || $qty <= 0 || $price < 0) {
                    throw new RuntimeException('Select table, recipe, location, positive quantity; price must be >= 0.');
                }
                if (!in_array($paymentMethod, ['cash', 'card', 'room'], true)) {
                    throw new RuntimeException('Invalid payment method.');
                }

                $subtotal = $price * $qty;
                $tax = $subtotal * ($taxRate / 100);
                $total = $subtotal + $tax;
                if ($paymentAmount <= 0) {
                    $paymentAmount = $total;
                }

                $pdo->beginTransaction();

                // Create order
                $orderStmt = $pdo->prepare("INSERT INTO orders (table_id, status, subtotal, tax, total) VALUES (:t, 'open', :s, :tax, :tot)");
                $orderStmt->execute(['t' => $tableId, 's' => $subtotal, 'tax' => $tax, 'tot' => $total]);
                $orderId = (int) $pdo->lastInsertId();

                // Create KOT
                $kotStmt = $pdo->prepare("INSERT INTO kots (order_id, status) VALUES (:o, 'accepted')");
                $kotStmt->execute(['o' => $orderId]);
                $kotId = (int) $pdo->lastInsertId();

                // Add order item
                $itemStmt = $pdo->prepare("INSERT INTO order_items (order_id, recipe_id, qty, price, kot_id, status) VALUES (:o, :r, :q, :p, :k, 'fired')");
                $itemStmt->execute([
                    'o' => $orderId,
                    'r' => $recipeId,
                    'q' => $qty,
                    'p' => $price,
                    'k' => $kotId,
                ]);

                // Record payment (cash requires open drawer)
                if ($paymentMethod === 'cash') {
                    $drawerId = $pdo->query("SELECT id FROM cash_drawers WHERE closed_at IS NULL ORDER BY opened_at DESC LIMIT 1")->fetchColumn();
                    if (!$drawerId) {
                        throw new RuntimeException('Cash payment requires an open drawer.');
                    }
                }
                $payStmt = $pdo->prepare("INSERT INTO payments (order_id, method, amount) VALUES (:o, :m, :a)");
                $payStmt->execute([
                    'o' => $orderId,
                    'm' => $paymentMethod,
                    'a' => $paymentAmount,
                ]);

                // Room charge hook
                if ($paymentMethod === 'room') {
                    // Resolve folio_id if booking provided
                    $folioId = null;
                    if ($bookingId > 0) {
                        $folioStmt = $pdo->prepare("SELECT id FROM folios WHERE booking_id = :b LIMIT 1");
                        $folioStmt->execute(['b' => $bookingId]);
                        $folioId = $folioStmt->fetchColumn() ?: null;
                    }
                    $pdo->prepare("INSERT INTO folio_charges (order_id, booking_id, folio_id, room_ref, amount, note) VALUES (:o, :b, :f, :r, :a, :n)")
                        ->execute([
                            'o' => $orderId,
                            'b' => $bookingId ?: null,
                            'f' => $folioId,
                            'r' => $roomRef ?: 'ROOM',
                            'a' => $paymentAmount,
                            'n' => 'POS room charge',
                        ]);
                }

                $pdo->commit();

                // Deduct stock after KOT acceptance
                $stock->deductForRecipe((int) $recipeId, $qty, $locationId, 'ORDER#' . $orderId);

                $message = "Order #{$orderId} created, payment recorded ({$paymentMethod}), and stock deducted.";
            } catch (\Throwable $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                $error = $e->getMessage();
            }
        }

        $this->view('pos_test', [
            'tables' => $tables,
            'recipes' => $recipes,
            'locations' => $locations,
            'firstTableId' => $firstTableId,
            'firstLocationId' => $firstLocationId,
            'defaultPrices' => $defaultPrices,
            'message' => $message,
            'error' => $error,
            'title' => 'POS Test',
        ]);
    }
}
