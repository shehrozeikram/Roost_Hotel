<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Services\StockService;
use PDO;
use RuntimeException;

class PosController extends Controller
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
        $stock = new StockService();

        // load data
        $tables = $pdo->query("SELECT id, name FROM dining_tables ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);
        $tableStatus = $pdo->query("
            SELECT t.id, t.name,
                   COALESCE(MAX(o.created_at), NULL) AS last_order,
                   SUM(CASE WHEN o.status IN ('open', 'sent') THEN 1 ELSE 0 END) AS open_orders
            FROM dining_tables t
            LEFT JOIN orders o ON o.table_id = t.id
            GROUP BY t.id, t.name
            ORDER BY t.id ASC
        ")->fetchAll(PDO::FETCH_ASSOC);
        $recipes = $pdo->query("SELECT id, name, price, image_url, sort_order FROM recipes WHERE is_active = 1 ORDER BY sort_order ASC, name ASC")->fetchAll(PDO::FETCH_ASSOC);
        $locations = $pdo->query("SELECT id, name FROM stock_locations ORDER BY (name = 'Kitchen') DESC, name ASC")->fetchAll(PDO::FETCH_ASSOC);
        $modifiers = $pdo->query("SELECT id, name, price_adjustment FROM item_modifiers ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
        $staff = $pdo->query("SELECT id, name FROM staff WHERE role = 'Waiter' OR department_id = 4 ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
        $upcomingEvents = $pdo->query("SELECT id, name, event_date, slot FROM events WHERE status = 'booked' AND event_date >= CURDATE() ORDER BY event_date ASC")->fetchAll(PDO::FETCH_ASSOC);
        $activeBookings = $pdo->query("
            SELECT b.id, b.room_id, r.name as room_number, b.guest_name as customer_name
            FROM bookings b
            JOIN rooms r ON r.id = b.room_id
            WHERE b.status = 'checked_in'
            ORDER BY r.name ASC
        ")->fetchAll(PDO::FETCH_ASSOC);
        $firstTableId = $tables[0]['id'] ?? null;
        $firstLocationId = null;
        foreach ($locations as $loc) {
            if ($loc['name'] === 'Kitchen') {
                $firstLocationId = $loc['id'];
                break;
            }
        }
        if (!$firstLocationId)
            $firstLocationId = $locations[0]['id'] ?? null;

        // legacy image map (still hardcoded for now until we add image upload feature)
        $imageMap = [
            'chicken karahi' => '/images/karahi.jpg',
            'white chicken karahi' => '/images/karahi.jpg',
            'chicken handi' => '/images/handi.jpg',
            'chicken biryani' => '/images/biryani.jpg',
            'chicken pulao' => '/images/pulao.jpg',
            'chicken tikka' => '/images/tikka.jpg',
            'malai boti' => '/images/malaiboti.jpg',
            'chicken korma' => '/images/korma.jpg',
            'chicken jalfrezi' => '/images/jalfrezi.jpg',
            'chicken haleem' => '/images/haleem.jpg',
            'chicken seekh kabab' => '/images/seekh.jpg',
            'chicken nihari' => '/images/nihari.jpg',
            'chicken qeema' => '/images/qeema.jpg',
            'chicken shashlik' => '/images/shashlik.jpg',
            'chicken fried rice' => '/images/friedrice.jpg',
            'chicken chowmein' => '/images/chowmein.jpg',
            'chicken sandwich' => '/images/sandwich.jpg',
            'chicken burger' => '/images/burger.jpg',
            'chicken wrap' => '/images/wrap.jpg',
            'chicken paratha roll' => '/images/paratha.jpg',
            'grilled chicken plate' => '/images/dish.jpg',
        ];
        $defaultPrices = [];
        $defaultImages = [];
        foreach ($recipes as $r) {
            $name = strtolower($r['name']);
            $defaultPrices[$r['id']] = (float) $r['price'];

            // Prioritize DB image_url if it's not the generic default
            if (!empty($r['image_url']) && $r['image_url'] !== '/images/dish.jpg') {
                $defaultImages[$r['id']] = $r['image_url'];
            } else {
                // Fallback to legacy map or default
                $defaultImages[$r['id']] = $imageMap[$name] ?? '/images/dish.jpg';
            }
        }

        $message = null;
        $error = null;
        $availability = []; // Will be calculated after order processing

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            try {
                $tableId = (int) ($_POST['table_id'] ?? 0);
                $locationId = (int) ($_POST['location_id'] ?? 0);
                $serviceMode = $_POST['service_mode'] ?? 'dine-in';
                $taxRate = (float) ($_POST['tax_rate'] ?? 0);
                $discount = (float) ($_POST['discount'] ?? 0);
                $managerPin = trim($_POST['manager_pin'] ?? '');
                $tip = (float) ($_POST['tip'] ?? 0);
                $waiterId = (int) ($_POST['waiter_id'] ?? 0);
                $serviceRate = (float) ($_POST['service_charge_rate'] ?? 0);
                $eventId = (int) ($_POST['event_id'] ?? 0);
                $bookingId = (int) ($_POST['booking_id'] ?? 0);
                $guestCount = (int) ($_POST['guest_count'] ?? 1);

                // fallback defaults
                if ($tableId <= 0 && $firstTableId) {
                    $tableId = (int) $firstTableId;
                }
                if ($locationId <= 0 && $firstLocationId) {
                    $locationId = (int) $firstLocationId;
                }
                if ($tableId <= 0 || $locationId <= 0) {
                    throw new RuntimeException('Table and stock location are required.');
                }

                // Fetch current Manager PIN from settings with fallback
                try {
                    $managerPinStmt = $pdo->prepare("SELECT value FROM settings WHERE `key` = 'manager_pin'");
                    $managerPinStmt->execute();
                    $actualPin = $managerPinStmt->fetchColumn() ?: '1234';
                } catch (\Throwable $e) {
                    $actualPin = '1234';
                }

                if ($discount > 0 && $managerPin !== $actualPin) {
                    throw new RuntimeException('Manager PIN required for discounts.');
                }

                file_put_contents(__DIR__ . '/../../public/debug_post.txt', print_r($_POST, true));
                $checkoutMode = $_POST['checkout_mode'] ?? 'pay_now'; // pay_now or save_table
                $existingOrderId = (int) ($_POST['existing_order_id'] ?? 0);

                $recipeIds = $_POST['recipe_id'] ?? [];
                $qtys = $_POST['qty'] ?? [];
                $prices = $_POST['price'] ?? [];
                $lineDiscounts = $_POST['line_discount'] ?? [];
                $lineNotes = $_POST['line_note'] ?? [];
                $lineModifiersArr = $_POST['line_modifiers'] ?? [];

                $lineItems = [];
                foreach ($recipeIds as $idx => $rid) {
                    $rid = (int) $rid;
                    $q = isset($qtys[$idx]) ? (float) $qtys[$idx] : 0;
                    $p = isset($prices[$idx]) ? (float) $prices[$idx] : 0;
                    $ldisc = isset($lineDiscounts[$idx]) ? (float) $lineDiscounts[$idx] : 0;
                    $lnote = trim($lineNotes[$idx] ?? '');
                    $lmods = $lineModifiersArr[$idx] ?? [];
                    if ($rid > 0 && $q > 0) {
                        $lineItems[] = ['recipe_id' => $rid, 'qty' => $q, 'price' => $p, 'discount' => $ldisc, 'note' => $lnote, 'modifiers' => $lmods];
                    }
                }
                if (empty($lineItems)) {
                    throw new RuntimeException('Add at least one item.');
                }

                // totals
                $subtotal = 0;
                foreach ($lineItems as $li) {
                    $linePrice = max(0, $li['price'] - $li['discount']);
                    $subtotal += $linePrice * $li['qty'];
                }
                $tax = $subtotal * ($taxRate / 100);
                $serviceCharge = $subtotal * ($serviceRate / 100);
                $total = $subtotal + $tax + $serviceCharge - $discount + $tip;

                // payments retrieval
                $payMethods = [];
                $payAmounts = [];
                if ($checkoutMode === 'pay_now') {
                    for ($i = 1; $i <= 3; $i++) {
                        $m = $_POST["payment_method{$i}"] ?? '';
                        $a = (float) ($_POST["payment_amount{$i}"] ?? 0);
                        if ($m !== '' && $a > 0) {
                            $payMethods[] = $m;
                            $payAmounts[] = $a;
                        }
                    }
                    if (empty($payMethods)) {
                        throw new RuntimeException('At least one payment is required for "Pay Now" mode.');
                    }
                    $paid = array_sum($payAmounts);
                    if ($paid + 0.01 < $total) {
                        throw new RuntimeException('Payments must cover total.');
                    }

                    // enforce cash drawer for cash payments
                    foreach ($payMethods as $m) {
                        if ($m === 'cash') {
                            $drawerId = $pdo->query("SELECT id FROM cash_drawers WHERE closed_at IS NULL ORDER BY opened_at DESC LIMIT 1")->fetchColumn();
                            if (!$drawerId) {
                                throw new RuntimeException('Cash payment requires an open drawer.');
                            }
                        }
                    }
                }

                // Handle customer (for dine-in and takeaway)
                $customerId = null;
                if (!empty($_POST['selected_customer_id'])) {
                    $customerId = (int) $_POST['selected_customer_id'];
                }

                if (!$customerId && in_array($serviceMode, ['dine-in', 'takeaway'], true)) {
                    $customerName = trim($_POST['customer_name'] ?? '');
                    $customerPhone = trim($_POST['customer_phone'] ?? '');
                    $customerEmail = trim($_POST['customer_email'] ?? '');

                    if ($customerPhone || $customerName) {
                        // Try to find existing customer by phone
                        if ($customerPhone) {
                            $existing = $pdo->prepare("SELECT id FROM customers WHERE phone = :p LIMIT 1");
                            $existing->execute(['p' => $customerPhone]);
                            $customerId = $existing->fetchColumn() ?: null;
                        }

                        // If not found, create new customer
                        if (!$customerId) {
                            $pdo->prepare("INSERT INTO customers (name, phone, email, first_visit_date, last_visit_date, total_visits) VALUES (:n, :p, :e, CURDATE(), CURDATE(), 1)")
                                ->execute(['n' => $customerName ?: 'Guest', 'p' => $customerPhone ?: null, 'e' => $customerEmail ?: null]);
                            $customerId = (int) $pdo->lastInsertId();
                        } else {
                            // Update existing customer stats
                            $pdo->prepare("UPDATE customers SET last_visit_date = CURDATE(), total_visits = total_visits + 1, name = COALESCE(:n, name), email = COALESCE(:e, email) WHERE id = :id")
                                ->execute(['id' => $customerId, 'n' => $customerName ?: null, 'e' => $customerEmail ?: null]);
                        }
                    }
                }

                if ($checkoutMode === 'save_table' && $tableId > 0 && $existingOrderId <= 0) {
                    $existing = $pdo->prepare("SELECT id FROM orders WHERE table_id = :t AND status IN ('open', 'sent') LIMIT 1");
                    $existing->execute(['t' => $tableId]);
                    if ($existing->fetch()) {
                        throw new RuntimeException("This table already has an active order. Please select 'Add to Current' or settle it first.");
                    }
                }

                $pdo->beginTransaction();
                // order
                if ($existingOrderId > 0) {
                    $orderId = $existingOrderId;
                    $pdo->prepare("UPDATE orders SET subtotal = subtotal + :s, tax = tax + :tax, total = total + :tot, tip_amount = tip_amount + :tip, waiter_id = COALESCE(NULLIF(:wid, 0), waiter_id), guest_count = :gc WHERE id = :id")
                        ->execute(['s' => $subtotal, 'tax' => $tax, 'tot' => $total, 'tip' => $tip, 'wid' => $waiterId ?: 0, 'gc' => $guestCount, 'id' => $orderId]);
                } else {
                    $orderStatus = ($checkoutMode === 'pay_now') ? 'paid' : 'sent';
                    $pdo->prepare("INSERT INTO orders (table_id, guest_count, service_mode, status, subtotal, tax, total, event_id, customer_id, waiter_id, tip_amount) VALUES (:t, :gc, :sm, :st, :s, :tax, :tot, :ev, :cid, :wid, :tip)")
                        ->execute(['t' => $tableId, 'gc' => $guestCount, 'sm' => $serviceMode, 'st' => $orderStatus, 's' => $subtotal, 'tax' => $tax, 'tot' => $total, 'ev' => $eventId ?: null, 'cid' => $customerId, 'wid' => $waiterId ?: null, 'tip' => $tip]);
                    $orderId = (int) $pdo->lastInsertId();
                }

                // kot
                $pdo->prepare("INSERT INTO kots (order_id, status) VALUES (:o, 'accepted')")->execute(['o' => $orderId]);
                $kotId = (int) $pdo->lastInsertId();

                // items + stock
                foreach ($lineItems as $li) {
                    $linePrice = max(0, $li['price'] - $li['discount']);
                    $pdo->prepare("INSERT INTO order_items (order_id, recipe_id, qty, price, line_discount, kot_id, status, note) VALUES (:o, :r, :q, :p, :ld, :k, 'fired', :n)")
                        ->execute(['o' => $orderId, 'r' => $li['recipe_id'], 'q' => $li['qty'], 'p' => $li['price'], 'ld' => $li['discount'], 'k' => $kotId, 'n' => $li['note']]);
                    $orderItemId = (int) $pdo->lastInsertId();

                    // insert modifiers
                    foreach ($li['modifiers'] as $mid) {
                        $pdo->prepare("INSERT INTO order_item_modifiers (order_item_id, modifier_id) VALUES (:oi, :m)")
                            ->execute(['oi' => $orderItemId, 'm' => (int) $mid]);
                    }

                    $stock->deductForRecipe($li['recipe_id'], $li['qty'], $locationId, 'ORDER#' . $orderId);
                }

                // payments
                foreach ($payMethods as $idx => $m) {
                    $amt = $payAmounts[$idx];
                    $pdo->prepare("INSERT INTO payments (order_id, method, amount) VALUES (:o, :m, :a)")
                        ->execute(['o' => $orderId, 'm' => $m, 'a' => $amt]);
                    if ($m === 'room') {
                        // simple folio charge
                        if ($bookingId > 0) {
                            $folioId = $pdo->prepare("SELECT id FROM folios WHERE booking_id = :b LIMIT 1");
                            $folioId->execute(['b' => $bookingId]);
                            $fid = $folioId->fetchColumn() ?: null;
                            $pdo->prepare("INSERT INTO folio_charges (order_id, booking_id, folio_id, room_ref, amount, note) VALUES (:o, :b, :f, :r, :a, :n)")
                                ->execute(['o' => $orderId, 'b' => $bookingId, 'f' => $fid, 'r' => $roomRef ?: 'ROOM', 'a' => $amt, 'n' => 'POS room charge']);
                        } else {
                            $pdo->prepare("INSERT INTO folio_charges (order_id, room_ref, amount, note) VALUES (:o, :r, :a, :n)")
                                ->execute(['o' => $orderId, 'r' => $roomRef ?: 'ROOM', 'a' => $amt, 'n' => 'POS room charge']);
                        }
                    }
                }

                if ($customerId && $checkoutMode === 'pay_now') {
                    $pdo->prepare("UPDATE customers SET total_spent = total_spent + :amt WHERE id = :id")
                        ->execute(['id' => $customerId, 'amt' => $total]);
                }

                // CREDIT LOGIC
                foreach ($payMethods as $idx => $m) {
                    if ($m === 'credit') {
                        $amt = $payAmounts[$idx];
                        if (!$customerId) {
                            throw new RuntimeException("Customer required for Credit payments.");
                        }

                        // Validate Credit
                        $custCredit = $pdo->prepare("SELECT allow_credit, credit_limit, current_balance FROM customers WHERE id = :id");
                        $custCredit->execute(['id' => $customerId]);
                        $cc = $custCredit->fetch(PDO::FETCH_ASSOC);

                        if (!$cc || !$cc['allow_credit']) {
                            throw new RuntimeException("This customer is not approved for credit.");
                        }

                        $newBal = $cc['current_balance'] + $amt;
                        if ($cc['credit_limit'] > 0 && $newBal > $cc['credit_limit']) {
                            throw new RuntimeException("Credit limit exceeded. Limit: " . number_format($cc['credit_limit']) . ", Current Bal: " . number_format($cc['current_balance']));
                        }

                        // Update Balance
                        $pdo->prepare("UPDATE customers SET current_balance = :b WHERE id = :id")
                            ->execute(['b' => $newBal, 'id' => $customerId]);

                        // Ledger
                        $pdo->prepare("INSERT INTO credit_ledger (customer_id, order_id, type, amount, balance_after, note, created_by) VALUES (:cid, :oid, 'debit', :amt, :bal, 'POS Order', :uid)")
                            ->execute([
                                'cid' => $customerId,
                                'oid' => $orderId,
                                'amt' => $amt,
                                'bal' => $newBal,
                                'uid' => Auth::user()->id
                            ]);
                    }
                }

                $pdo->commit();
                if ($checkoutMode === 'save_table') {
                    $message = "Order #{$orderId} saved to Table successfully. <a href='/pos-receipt.php?id={$orderId}&mode=kot' style='color:var(--accent-2); font-weight:700; text-decoration:underline;'>Print KOT</a>";
                } else {
                    $isRoom = in_array('room', $payMethods, true);
                    $postedText = $isRoom ? " and posted to Room Bill" : "";
                    $message = "Order #{$orderId} placed successfully{$postedText}. <a href='/pos-receipt.php?id={$orderId}&mode=customer' style='color:var(--accent); font-weight:700; text-decoration:underline; margin-right:12px;'>Print Receipt</a> <a href='/pos-receipt.php?id={$orderId}&mode=combined' style='color:var(--success); font-weight:700; text-decoration:underline;'>Print Both</a>";
                }
            } catch (\Throwable $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                $error = $e->getMessage();
            }
        }

        // Re-calculate availability AFTER any potential POST processing to reflect current stock
        $availability = $this->calculateAvailability($pdo, $recipes, $locationId ?? $firstLocationId);

        $allCustomers = $pdo->query("SELECT id, name, phone FROM customers ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

        $this->view('pos', [
            'title' => 'POS',
            'tables' => $tables,
            'tableStatus' => $tableStatus,
            'recipes' => $recipes,
            'locations' => $locations,
            'firstTableId' => $firstTableId,
            'firstLocationId' => $firstLocationId,
            'defaultPrices' => $defaultPrices,
            'defaultImages' => $defaultImages,
            'availability' => $availability,
            'modifiers' => $modifiers,
            'staff' => $staff,
            'upcomingEvents' => $upcomingEvents,
            'activeBookings' => $activeBookings,
            'allCustomers' => $allCustomers,
            'message' => $message,
            'error' => $error,
        ]);
    }

    public function receipt(): void
    {
        if (!Auth::check()) {
            $this->redirect('/login.php');
            return;
        }

        $pdo = Database::pdo();
        $orderId = (int) ($_GET['id'] ?? 0);
        if ($orderId <= 0) {
            $this->redirect('/pos.php');
            return;
        }

        $order = $pdo->prepare("
            SELECT o.*, t.name AS table_name, s.name AS waiter_name
            FROM orders o
            LEFT JOIN dining_tables t ON t.id = o.table_id
            LEFT JOIN staff s ON s.id = o.waiter_id
            WHERE o.id = :id
        ");
        $order->execute(['id' => $orderId]);
        $orderRow = $order->fetch(PDO::FETCH_ASSOC);
        $mode = $_GET['mode'] ?? 'customer'; // customer, kot, combined

        if (!$orderRow) {
            $this->redirect('/pos.php');
            return;
        }

        $items = $pdo->prepare("
            SELECT oi.*, r.name AS dish_name
            FROM order_items oi
            JOIN recipes r ON r.id = oi.recipe_id
            WHERE oi.order_id = :id
        ");
        $items->execute(['id' => $orderId]);
        $itemList = $items->fetchAll(PDO::FETCH_ASSOC);

        // Fetch modifiers for each item
        foreach ($itemList as &$item) {
            $modifiers = $pdo->prepare("
                SELECT m.name, m.price_adjustment
                FROM order_item_modifiers oim
                JOIN item_modifiers m ON m.id = oim.modifier_id
                WHERE oim.order_item_id = :oi_id
            ");
            $modifiers->execute(['oi_id' => $item['id']]);
            $item['modifiers'] = $modifiers->fetchAll(PDO::FETCH_ASSOC);
        }
        unset($item);

        $payments = $pdo->prepare("SELECT * FROM payments WHERE order_id = :id");
        $payments->execute(['id' => $orderId]);
        $payList = $payments->fetchAll(PDO::FETCH_ASSOC);

        $this->view('receipt', [
            'mode' => $mode,
            'title' => 'Receipt: Order #' . $orderId,
            'order' => $orderRow,
            'items' => $itemList,
            'payments' => $payList,
        ]);
    }

    private function calculateAvailability(PDO $pdo, array $recipes, ?int $locationId): array
    {
        if (!$locationId)
            return [];

        // Fetch current stock levels for all items at this location WITH their unit info
        $itemStock = [];
        $itemUnits = [];
        $stockStmt = $pdo->prepare("
            SELECT sb.item_id, SUM(sb.quantity) as total_qty, i.unit_id
            FROM stock_batches sb
            JOIN items i ON i.id = sb.item_id
            WHERE sb.location_id = :loc
            GROUP BY sb.item_id, i.unit_id
        ");
        $stockStmt->execute(['loc' => $locationId]);
        foreach ($stockStmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $itemId = (int) $row['item_id'];
            $itemStock[$itemId] = (float) $row['total_qty'];
            $itemUnits[$itemId] = (int) $row['unit_id'];
        }

        // Fetch recipe ingredients FRESH from database WITH their unit info
        $recipeIngredients = $pdo->query("
            SELECT ri.recipe_id, ri.item_id, ri.quantity, ri.unit_id
            FROM recipe_items ri
        ")->fetchAll(PDO::FETCH_GROUP | PDO::FETCH_ASSOC);

        $availability = [];
        foreach ($recipes as $r) {
            $rid = (int) $r['id'];
            $ingredients = $recipeIngredients[$rid] ?? [];
            if (empty($ingredients)) {
                // No ingredients defined = unlimited availability
                $availability[$rid] = 999;
                continue;
            }
            $maxPortions = 999999;
            foreach ($ingredients as $ing) {
                $itemId = (int) $ing['item_id'];
                $requiredQty = (float) $ing['quantity'];
                $requiredUnit = (int) $ing['unit_id'];
                $onHandQty = $itemStock[$itemId] ?? 0;
                $stockUnit = $itemUnits[$itemId] ?? $requiredUnit;

                // Convert both to base units for comparison
                $onHandBase = \App\Services\UnitConverter::toBaseUnit($onHandQty, $stockUnit);
                $requiredBase = \App\Services\UnitConverter::toBaseUnit($requiredQty, $requiredUnit);

                if ($requiredBase > 0) {
                    $possible = floor($onHandBase / $requiredBase);
                } else {
                    $possible = 999999;
                }

                if ($possible < $maxPortions) {
                    $maxPortions = $possible;
                }
            }
            $availability[$rid] = (int) max(0, $maxPortions);
        }
        return $availability;
    }
    public function activeOrders(): void
    {
        if (!Auth::check()) {
            $this->redirect('/login.php');
            return;
        }

        $pdo = Database::pdo();

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $action = $_POST['action'] ?? '';
            $orderId = (int) ($_POST['order_id'] ?? 0);

            if ($action === 'settle_order' && $orderId > 0) {
                $method = $_POST['payment_method'] ?? 'cash';
                $waiterId = (int) ($_POST['waiter_id'] ?? 0);
                $tip = (float) ($_POST['tip'] ?? 0);

                try {
                    $pdo->beginTransaction();

                    // Optional customer update
                    $customerId = (int) ($_POST['customer_id'] ?? 0);

                    // Fetch order
                    $oStmt = $pdo->prepare("SELECT * FROM orders WHERE id = :id FOR UPDATE");
                    $oStmt->execute(['id' => $orderId]);
                    $order = $oStmt->fetch(PDO::FETCH_ASSOC);

                    if (!$order)
                        throw new RuntimeException("Order not found.");
                    if ($order['status'] === 'paid')
                        throw new RuntimeException("Order already paid.");

                    // Link Customer if provided (and not already linked or overriding)
                    if ($customerId > 0) {
                        $pdo->prepare("UPDATE orders SET customer_id = :c WHERE id = :id")
                            ->execute(['c' => $customerId, 'id' => $orderId]);
                        $order['customer_id'] = $customerId;
                    }

                    // Credit Logic
                    if ($method === 'credit') {
                        if (empty($order['customer_id'])) {
                            throw new RuntimeException("Customer required for Credit settlement.");
                        }
                        $cid = $order['customer_id'];

                        $cust = $pdo->prepare("SELECT allow_credit, credit_limit, current_balance FROM customers WHERE id = :id");
                        $cust->execute(['id' => $cid]);
                        $cc = $cust->fetch(PDO::FETCH_ASSOC);

                        if (!$cc || !$cc['allow_credit'])
                            throw new RuntimeException("Customer not approved for credit.");

                        $newBal = $cc['current_balance'] + $order['total'];
                        if ($cc['credit_limit'] > 0 && $newBal > $cc['credit_limit']) {
                            throw new RuntimeException("Credit limit exceeded. Limit: {$cc['credit_limit']}");
                        }

                        $pdo->prepare("UPDATE customers SET current_balance = :b WHERE id = :id")
                            ->execute(['b' => $newBal, 'id' => $cid]);

                        $pdo->prepare("INSERT INTO credit_ledger (customer_id, order_id, type, amount, balance_after, note, created_by) VALUES (:cid, :oid, 'debit', :amt, :bal, 'Dine-In Settle', :uid)")
                            ->execute([
                                'cid' => $cid,
                                'oid' => $orderId,
                                'amt' => $order['total'],
                                'bal' => $newBal,
                                'uid' => Auth::user()->id
                            ]);
                    }

                    // 1. Mark order as paid, update waiter and tip
                    $pdo->prepare("UPDATE orders SET status = 'paid', waiter_id = COALESCE(NULLIF(:wid, 0), waiter_id), tip_amount = tip_amount + :tip, updated_at = NOW() WHERE id = :id")
                        ->execute(['wid' => $waiterId ?: 0, 'tip' => $tip, 'id' => $orderId]);

                    // 2. Insert payment
                    // Check if payment already exists? (Maybe partial? Ignoring for now, assuming full settle)
                    $pdo->prepare("INSERT INTO payments (order_id, method, amount) VALUES (:o, :m, :a)")
                        ->execute(['o' => $orderId, 'm' => $method, 'a' => $order['total']]);

                    // 3. Update customer total spent if applicable
                    if (!empty($order['customer_id'])) {
                        $pdo->prepare("UPDATE customers SET total_spent = total_spent + :amt WHERE id = :id")
                            ->execute(['id' => $order['customer_id'], 'amt' => $order['total']]);
                    }

                    $pdo->commit();
                    header("Location: /pos-active.php?message=" . urlencode("Order #$orderId settled successfully (Cash)"));
                    exit;
                } catch (\Throwable $e) {
                    if ($pdo->inTransaction())
                        $pdo->rollBack();
                    header("Location: /pos-active.php?error=" . urlencode($e->getMessage()));
                    exit;
                }
            }
        }

        // Fetch orders that are not yet paid
        $orders = $pdo->query("
            SELECT o.*, t.name as table_name, s.name as waiter_name
            FROM orders o
            LEFT JOIN dining_tables t ON t.id = o.table_id
            LEFT JOIN staff s ON s.id = o.waiter_id
            WHERE o.status IN ('open', 'sent')
            ORDER BY o.created_at DESC
        ")->fetchAll(PDO::FETCH_ASSOC);

        $allCustomers = $pdo->query("SELECT id, name, phone FROM customers ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
        $staff = $pdo->query("SELECT id, name FROM staff WHERE role = 'Waiter' OR department_id = 4 ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

        $this->view('pos_active', [
            'title' => 'Active Tables',
            'orders' => $orders,
            'allCustomers' => $allCustomers,
            'staff' => $staff,
        ]);
    }
}
