<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use PDO;
use RuntimeException;

class EventsController extends Controller
{
    public function index(): void
    {
        if (!Auth::check()) {
            $this->redirect('/login.php');
            return;
        }

        if (!Auth::can('events')) {
            http_response_code(403);
            echo 'Forbidden: Events access restricted.';
            exit;
        }

        $pdo = Database::pdo();
        $message = null;
        $error = null;

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $action = $_POST['action'] ?? '';
            try {
                if ($action === 'event') {
                    $name = trim($_POST['name'] ?? '');
                    $date = $_POST['event_date'] ?? '';
                    $slot = trim($_POST['slot'] ?? '');
                    $hallId = (int) ($_POST['hall_id'] ?? 0);
                    $guests = (int) ($_POST['guests'] ?? 0);
                    $package = trim($_POST['package'] ?? '');
                    $packagePrice = (float) ($_POST['package_price'] ?? 0);
                    $perGuest = (float) ($_POST['per_guest_rate'] ?? 0);
                    $extraGuestFee = (float) ($_POST['extra_guest_fee'] ?? 0);
                    $estCost = (float) ($_POST['estimated_cost'] ?? 0);
                    $cateringOption = $_POST['catering_option'] ?? 'not_included';
                    $cateringMenuItemsJson = $_POST['catering_menu_items'] ?? '';
                    if ($name === '' || !$date || $slot === '' || $hallId <= 0) {
                        throw new RuntimeException('Name, date, slot, and hall are required.');
                    }
                    if ($packagePrice < 0 || $perGuest < 0 || $extraGuestFee < 0 || $estCost < 0) {
                        throw new RuntimeException('Prices must be >= 0.');
                    }
                    if (!in_array($cateringOption, ['not_included', 'included'])) {
                        $cateringOption = 'not_included';
                    }
                    // hall capacity check
                    $cap = $pdo->prepare("SELECT capacity FROM marquee_halls WHERE id = :h LIMIT 1");
                    $cap->execute(['h' => $hallId]);
                    $capVal = (int) ($cap->fetchColumn() ?: 0);
                    // Check slot availability
                    $stmt = $pdo->prepare("SELECT COUNT(*) FROM events WHERE event_date = :d AND slot = :s AND hall_id = :h AND status = 'booked'");
                    $stmt->execute(['d' => $date, 's' => $slot, 'h' => $hallId]);
                    if ((int) $stmt->fetchColumn() > 0) {
                        throw new RuntimeException('This date/slot is already booked.');
                    }

                    $pdo->beginTransaction();
                    try {
                        $pdo->prepare("INSERT INTO events (name, event_date, slot, hall_id, guests, package, package_price, per_guest_rate, extra_guest_fee, estimated_cost, catering_option) VALUES (:n, :d, :s, :h, :g, :p, :pp, :pg, :eg, :ec, :co)")
                            ->execute(['n' => $name, 'd' => $date, 's' => $slot, 'h' => $hallId, 'g' => $guests, 'p' => $package, 'pp' => $packagePrice, 'pg' => $perGuest, 'eg' => $extraGuestFee, 'ec' => $estCost, 'co' => $cateringOption]);
                        $eventId = (int) $pdo->lastInsertId();

                        // Save catering menu items if catering is included
                        if ($cateringOption === 'included' && !empty($cateringMenuItemsJson)) {
                            $cateringItems = json_decode($cateringMenuItemsJson, true);
                            if (is_array($cateringItems)) {
                                $insertStmt = $pdo->prepare("INSERT INTO event_catering_menu_items (event_id, recipe_id, quantity_per_person, total_quantity, notes) VALUES (:e, :r, :qpp, :tq, :n)");
                                foreach ($cateringItems as $item) {
                                    if (isset($item['id']) && isset($item['quantity_per_person']) && isset($item['total_quantity'])) {
                                        $insertStmt->execute([
                                            'e' => $eventId,
                                            'r' => (int) $item['id'],
                                            'qpp' => (float) $item['quantity_per_person'],
                                            'tq' => (float) $item['total_quantity'],
                                            'n' => $item['notes'] ?? null
                                        ]);
                                    }
                                }
                            }
                        }

                        $pdo->commit();
                        $message = 'Event booked' . ($cateringOption === 'included' ? ' with catering menu items.' : '.');
                    } catch (\Throwable $e) {
                        $pdo->rollBack();
                        throw $e;
                    }
                } elseif ($action === 'payment') {
                    $eventId = (int) ($_POST['event_id'] ?? 0);
                    $amount = (float) ($_POST['amount'] ?? 0);
                    $method = $_POST['method'] ?? 'cash';
                    $note = trim($_POST['note'] ?? '');
                    if ($eventId <= 0 || $amount <= 0) {
                        throw new RuntimeException('Event and positive amount required.');
                    }

                    // Credit Logic
                    if ($method === 'credit') {
                        $customerId = (int) ($_POST['customer_id'] ?? 0);
                        if (!$customerId)
                            throw new RuntimeException('Customer is required for credit payments.');

                        $cust = $pdo->prepare("SELECT allow_credit, credit_limit, current_balance FROM customers WHERE id = :id");
                        $cust->execute(['id' => $customerId]);
                        $cc = $cust->fetch(PDO::FETCH_ASSOC);

                        if (!$cc || !$cc['allow_credit'])
                            throw new RuntimeException('Customer not approved for credit.');

                        $newBal = $cc['current_balance'] + $amount;
                        if ($cc['credit_limit'] > 0 && $newBal > $cc['credit_limit']) {
                            throw new RuntimeException("Credit limit exceeded. Limit: {$cc['credit_limit']}, Bal: {$cc['current_balance']}");
                        }

                        $pdo->beginTransaction();
                        try {
                            $pdo->prepare("UPDATE customers SET current_balance = :b WHERE id = :id")
                                ->execute(['b' => $newBal, 'id' => $customerId]);

                            $pdo->prepare("INSERT INTO credit_ledger (customer_id, type, amount, balance_after, note, created_by) VALUES (:cid, 'debit', :amt, :bal, :n, :uid)")
                                ->execute([
                                    'cid' => $customerId,
                                    'amt' => $amount,
                                    'bal' => $newBal,
                                    'n' => "Event Payment (Event #$eventId)",
                                    'uid' => Auth::user()->id
                                ]);

                            // Continue to insert event payment
                        } catch (\Throwable $ex) {
                            $pdo->rollBack();
                            throw $ex;
                        }
                    }

                    $pdo->prepare("INSERT INTO event_payments (event_id, amount, method, note) VALUES (:e, :a, :m, :n)")
                        ->execute(['e' => $eventId, 'a' => $amount, 'm' => $method, 'n' => $note]);

                    if ($pdo->inTransaction())
                        $pdo->commit();
                    $message = 'Payment recorded.';
                } elseif ($action === 'task') {
                    $eventId = (int) ($_POST['event_id'] ?? 0);
                    $task = trim($_POST['task'] ?? '');
                    if ($eventId <= 0 || $task === '') {
                        throw new RuntimeException('Event and task required.');
                    }
                    $pdo->prepare("INSERT INTO event_tasks (event_id, task) VALUES (:e, :t)")
                        ->execute(['e' => $eventId, 't' => $task]);
                    $message = 'Task added.';
                } elseif ($action === 'addon') {
                    $eventId = (int) ($_POST['event_id'] ?? 0);
                    $name = trim($_POST['name'] ?? '');
                    $price = (float) ($_POST['price'] ?? 0);
                    if ($eventId <= 0 || $name === '' || $price < 0) {
                        throw new RuntimeException('Event, name, and price (>=0) are required.');
                    }
                    $pdo->prepare("INSERT INTO event_addons (event_id, name, price) VALUES (:e, :n, :p)")
                        ->execute(['e' => $eventId, 'n' => $name, 'p' => $price]);
                    $message = 'Addon added.';
                } elseif ($action === 'task_done') {
                    $taskId = (int) ($_POST['task_id'] ?? 0);
                    if ($taskId <= 0) {
                        throw new RuntimeException('Task ID required.');
                    }
                    $pdo->prepare("UPDATE event_tasks SET status = 'done' WHERE id = :id")->execute(['id' => $taskId]);
                    $message = 'Task marked done.';
                } elseif ($action === 'cost_item') {
                    $eventId = (int) ($_POST['event_id'] ?? 0);
                    $name = trim($_POST['name'] ?? '');
                    $cost = (float) ($_POST['cost'] ?? 0);
                    if ($eventId <= 0 || $name === '' || $cost < 0) {
                        throw new RuntimeException('Event, name, and cost (>=0) are required.');
                    }
                    $pdo->prepare("INSERT INTO event_cost_items (event_id, name, cost) VALUES (:e, :n, :c)")
                        ->execute(['e' => $eventId, 'n' => $name, 'c' => $cost]);
                    $message = 'Cost item added.';
                } elseif ($action === 'catering') {
                    $eventId = (int) ($_POST['event_id'] ?? 0);
                    $recipeId = (int) ($_POST['recipe_id'] ?? 0);
                    $qty = (float) ($_POST['qty'] ?? 0);
                    $locationId = (int) ($_POST['location_id'] ?? 0);
                    $note = trim($_POST['note'] ?? '');
                    if ($eventId <= 0 || $recipeId <= 0 || $qty <= 0 || $locationId <= 0) {
                        throw new RuntimeException('Event, recipe, location, and qty are required.');
                    }

                    $pdo->beginTransaction();
                    try {
                        // Create POS order for catering revenue/tracking
                        $pdo->prepare("INSERT INTO orders (service_mode, status, subtotal, tax, total, event_id) VALUES ('catering', 'open', 0, 0, 0, :e)")
                            ->execute(['e' => $eventId]);
                        $orderId = (int) $pdo->lastInsertId();

                        $stock = new \App\Services\StockService();
                        $stock->deductForRecipe($recipeId, $qty, $locationId, 'EVENT#' . $eventId . '-POS#' . $orderId);

                        $pdo->prepare("INSERT INTO event_catering_orders (event_id, recipe_id, qty, location_id, note, pos_order_id) VALUES (:e, :r, :q, :l, :n, :oid)")
                            ->execute(['e' => $eventId, 'r' => $recipeId, 'q' => $qty, 'l' => $locationId, 'n' => $note, 'oid' => $orderId]);

                        $pdo->commit();
                        $message = 'Catering order posted, stock deducted, and linked to POS order #' . $orderId;
                    } catch (\Throwable $ex) {
                        $pdo->rollBack();
                        throw $ex;
                    }
                }
            } catch (\Throwable $e) {
                $error = $e->getMessage();
            }
        }

        $events = $pdo->query("
            SELECT e.*, h.name AS hall_name, h.capacity
            FROM events e
            LEFT JOIN marquee_halls h ON h.id = e.hall_id
            ORDER BY e.event_date ASC, e.slot ASC
            LIMIT 20
        ")->fetchAll(PDO::FETCH_ASSOC);
        $halls = $pdo->query("SELECT id, name, capacity FROM marquee_halls ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
        $allCustomers = $pdo->query("SELECT id, name, phone FROM customers ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

        // Enrich events with payments/balance/profitability and addons
        $eventIds = array_column($events, 'id');
        $paymentsByEvent = [];
        $addonsByEvent = [];
        $costsByEvent = [];
        if ($eventIds) {
            $in = implode(',', array_fill(0, count($eventIds), '?'));
            $pstmt = $pdo->prepare("SELECT event_id, SUM(amount) AS total FROM event_payments WHERE event_id IN ($in) GROUP BY event_id");
            $pstmt->execute($eventIds);
            foreach ($pstmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
                $paymentsByEvent[(int) $row['event_id']] = (float) $row['total'];
            }
            $astmt = $pdo->prepare("SELECT event_id, SUM(price) AS total FROM event_addons WHERE event_id IN ($in) GROUP BY event_id");
            $astmt->execute($eventIds);
            foreach ($astmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
                $addonsByEvent[(int) $row['event_id']] = (float) $row['total'];
            }
            $cstmt = $pdo->prepare("SELECT event_id, SUM(cost) AS total FROM event_cost_items WHERE event_id IN ($in) GROUP BY event_id");
            $cstmt->execute($eventIds);
            foreach ($cstmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
                $costsByEvent[(int) $row['event_id']] = (float) $row['total'];
            }
        }
        foreach ($events as &$e) {
            $pay = $paymentsByEvent[$e['id']] ?? 0;
            $addons = $addonsByEvent[$e['id']] ?? 0;
            $capVal = isset($e['capacity']) ? (int) $e['capacity'] : 0;
            $extraGuests = $capVal > 0 ? max(0, ((int) $e['guests']) - $capVal) : 0;
            $totalPrice = ((float) $e['package_price'])
                + $addons
                + ((float) $e['per_guest_rate'] * (int) $e['guests'])
                + ($extraGuests * (float) $e['extra_guest_fee']);
            $costItems = $costsByEvent[$e['id']] ?? 0;
            $e['addons_total'] = $addons;
            $e['total_price'] = $totalPrice;
            $e['payments_total'] = $pay;
            $e['balance'] = $totalPrice - $pay;
            $e['cost_items_total'] = $costItems;
            $e['profit'] = $pay - (((float) $e['estimated_cost']) + $costItems);
        }
        unset($e);
        $payments = $pdo->query("
            SELECT ep.id, ep.event_id, ep.amount, ep.method, ep.note, ep.created_at, e.name, e.event_date, e.slot
            FROM event_payments ep
            JOIN events e ON e.id = ep.event_id
            ORDER BY ep.created_at DESC
            LIMIT 10
        ")->fetchAll(PDO::FETCH_ASSOC);
        $tasks = $pdo->query("
            SELECT t.id, t.event_id, t.task, t.status, t.created_at, e.name, e.event_date, e.slot
            FROM event_tasks t
            JOIN events e ON e.id = t.event_id
            WHERE t.status = 'open'
            ORDER BY t.created_at DESC
            LIMIT 10
        ")->fetchAll(PDO::FETCH_ASSOC);

        $addonsRecent = $pdo->query("
            SELECT ea.id, ea.event_id, ea.name, ea.price, ea.created_at, e.name AS event_name, e.event_date, e.slot
            FROM event_addons ea
            JOIN events e ON e.id = ea.event_id
            ORDER BY ea.created_at DESC
            LIMIT 10
        ")->fetchAll(PDO::FETCH_ASSOC);

        $cateringRecent = $pdo->query("
            SELECT c.id, c.event_id, c.qty, c.note, c.created_at, r.name AS recipe_name, e.name AS event_name, e.event_date, e.slot, l.name AS location_name, c.pos_order_id
            FROM event_catering_orders c
            JOIN recipes r ON r.id = c.recipe_id
            JOIN events e ON e.id = c.event_id
            JOIN stock_locations l ON l.id = c.location_id
            ORDER BY c.created_at DESC
            LIMIT 10
        ")->fetchAll(PDO::FETCH_ASSOC);

        $recipes = $pdo->query("SELECT id, name FROM recipes ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
        $locations = $pdo->query("SELECT id, name FROM stock_locations ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

        $this->view('events', [
            'title' => 'Events / Halls',
            'events' => $events,
            'payments' => $payments,
            'tasks' => $tasks,
            'addons' => $addonsRecent,
            'catering' => $cateringRecent,
            'halls' => $halls,
            'recipes' => $recipes,
            'locations' => $locations,
            'allCustomers' => $allCustomers,
            'message' => $message,
            'error' => $error,
        ]);
    }

    public function calendar(): void
    {
        if (!Auth::check()) {
            $this->redirect('/login.php');
            return;
        }

        $pdo = Database::pdo();

        $startInput = $_GET['start_date'] ?? date('Y-m-d');
        try {
            $start = new \DateTime($startInput);
        } catch (\Throwable $e) {
            $start = new \DateTime('today');
        }

        $days = 30;
        $end = (clone $start)->modify('+' . ($days - 1) . ' days');

        $stmt = $pdo->prepare("
            SELECT e.id, e.name, e.event_date, e.slot, h.name AS hall_name, e.status
            FROM events e
            LEFT JOIN marquee_halls h ON h.id = e.hall_id
            WHERE e.event_date BETWEEN :s AND :e
            ORDER BY e.event_date ASC, e.slot ASC
        ");
        $stmt->execute(['s' => $start->format('Y-m-d'), 'e' => $end->format('Y-m-d')]);
        $events = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $daysArr = [];
        for ($i = 0; $i < $days; $i++) {
            $d = (clone $start)->modify("+{$i} days");
            $key = $d->format('Y-m-d');
            $daysArr[$key] = [
                'date' => $d,
                'events' => [],
            ];
        }
        foreach ($events as $ev) {
            $key = $ev['event_date'];
            if (isset($daysArr[$key])) {
                $daysArr[$key]['events'][] = $ev;
            }
        }

        $prevDate = (clone $start)->modify('-30 days')->format('Y-m-d');
        $nextDate = (clone $start)->modify('+30 days')->format('Y-m-d');

        $this->view('events_calendar', [
            'title' => 'Events Calendar',
            'days' => $daysArr,
            'currentStart' => $start->format('Y-m-d'),
            'prevStart' => $prevDate,
            'nextStart' => $nextDate
        ]);
    }
}
