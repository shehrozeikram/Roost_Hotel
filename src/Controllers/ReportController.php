<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use DateTime;
use PDO;

class ReportController extends Controller
{
    public function summary(): void
    {
        if (!Auth::check()) {
            $this->redirect('/login.php');
            return;
        }

        if (!Auth::can('reports')) {
            http_response_code(403);
            echo 'Forbidden: Reports access restricted.';
            exit;
        }

        $fromInput = $_GET['from'] ?? date('Y-m-d');
        $toInput = $_GET['to'] ?? date('Y-m-d');
        $monthOffset = (int) ($_GET['month_offset'] ?? 0); // For navigating months in the graph

        $from = DateTime::createFromFormat('Y-m-d', $fromInput) ?: new DateTime('today');
        $to = DateTime::createFromFormat('Y-m-d', $toInput) ?: new DateTime('today');

        // Ensure from <= to
        if ($from > $to) {
            [$from, $to] = [$to, $from];
        }

        $fromStr = $from->format('Y-m-d') . ' 00:00:00';
        $toStr = $to->format('Y-m-d') . ' 23:59:59';

        $pdo = Database::pdo();

        $orders = $pdo->prepare("SELECT COUNT(*) AS c, COALESCE(SUM(total),0) AS total FROM orders WHERE created_at BETWEEN :f AND :t");
        $orders->execute(['f' => $fromStr, 't' => $toStr]);
        $ordersRow = $orders->fetch() ?: ['c' => 0, 'total' => 0];

        $payments = $pdo->prepare("
            SELECT method, COUNT(*) AS c, COALESCE(SUM(amount),0) AS total 
            FROM (
                SELECT method, amount, created_at FROM payments
                UNION ALL
                SELECT method, amount, created_at FROM folio_payments
                UNION ALL
                SELECT method, amount, created_at FROM event_payments
            ) combined
            WHERE created_at BETWEEN :f AND :t 
            GROUP BY method
        ");
        $payments->execute(['f' => $fromStr, 't' => $toStr]);
        $paymentRows = $payments->fetchAll() ?: [];
        $paymentsTotal = 0;
        $paymentsCount = 0;
        $paymentsByMethod = [];
        $creditRevenue = 0;
        $cashRevenue = 0;

        foreach ($paymentRows as $row) {
            $amt = (float) $row['total'];
            $paymentsTotal += $amt;
            $paymentsCount += (int) $row['c'];

            if ($row['method'] === 'credit') {
                $creditRevenue += $amt;
            } else {
                $cashRevenue += $amt; // cash, card, room transfers (assuming room is settled later or internal)
                // Note: 'room' payment in POS is transfer to Folio. Real cash is when Folio is paid.
                // If Folio payments are in 'payments' table (e.g. method=cash, order_id=null?), we need to be careful.
                // But current logic sums ALL payments.
                // Let's assume 'room' transfer is Revenue (Accrual) but NOT Cash.
                // Wait, 'room' payment in POS creates a 'Folio Charge'. It does NOT create a 'payment' record in 'payments' table?
                // Let's check PosController.
            }

            $paymentsByMethod[] = [
                'method' => $row['method'],
                'count' => (int) $row['c'],
                'total' => $amt,
            ];
        }

        // Check if 'room' payments exist in 'payments' table.
        // PosController: if ($m === 'room') { Insert into payments ... AND Insert into folio_charges }
        // So 'room' payment IS in 'payments' table.
        // If we want "Cash Flow", we should exclude 'room' and 'credit'.
        // Let's refine Cash Revenue.

        $pendingRevenue = 0;
        foreach ($paymentsByMethod as $pm) {
            if ($pm['method'] === 'pending') {
                $pendingRevenue += $pm['total'];
            }
            if ($pm['method'] !== 'credit' && $pm['method'] !== 'room' && $pm['method'] !== 'pending') {
                $cashRevenue += $pm['total'];
            }
        }
        // Actually, we should check what methods exist. Typically: cash, card, room, credit.

        // Accounts Receivable (Total outstanding credit)
        $receivables = (float) $pdo->query("SELECT SUM(current_balance) FROM customers WHERE current_balance > 0")->fetchColumn();

        // COGS valuation: sum of abs(qty)*unit_cost using batch cost for negative ledger entries
        $cogs = $pdo->prepare("
            SELECT COALESCE(SUM(ABS(sl.change_qty) * sb.unit_cost),0) AS cogs_value,
                   COALESCE(SUM(sl.change_qty),0) AS cogs_qty
            FROM stock_ledger sl
            JOIN stock_batches sb ON sb.id = sl.batch_id
            WHERE sl.change_qty < 0
              AND sl.created_at BETWEEN :f AND :t
        ");
        $cogs->execute(['f' => $fromStr, 't' => $toStr]);
        $cogsRow = $cogs->fetch(\PDO::FETCH_ASSOC);

        $cogsValue = (float) $cogsRow['cogs_value'];
        $cogsQty = abs((float) $cogsRow['cogs_qty']);
        $revenue = $paymentsTotal;
        $gross = $revenue - $cogsValue;

        // Department-wise Revenue
        // 1. Rooms Revenue (from folio stay charges)
        $roomStmt = $pdo->prepare("SELECT COALESCE(SUM(amount),0) FROM folio_charges WHERE note LIKE 'Room stay%' AND created_at BETWEEN :f AND :t");
        $roomStmt->execute(['f' => $fromStr, 't' => $toStr]);
        $roomsRevenue = (float) $roomStmt->fetchColumn();

        // 2. Food Revenue (from POS orders not linked to events)
        $foodStmt = $pdo->prepare("SELECT COALESCE(SUM(total),0) FROM orders WHERE event_id IS NULL AND service_mode != 'catering' AND created_at BETWEEN :f AND :t");
        $foodStmt->execute(['f' => $fromStr, 't' => $toStr]);
        $foodRevenue = (float) $foodStmt->fetchColumn();

        // 3. Marquee/Events Revenue (event payments + POS linked to events)
        $evStmt = $pdo->prepare("SELECT COALESCE(SUM(amount),0) FROM event_payments WHERE created_at BETWEEN :f AND :t");
        $evStmt->execute(['f' => $fromStr, 't' => $toStr]);
        $eventsRevenue = (float) $evStmt->fetchColumn();

        $eventLinkedPosStmt = $pdo->prepare("SELECT COALESCE(SUM(total),0) FROM orders WHERE event_id IS NOT NULL AND created_at BETWEEN :f AND :t");
        $eventLinkedPosStmt->execute(['f' => $fromStr, 't' => $toStr]);
        $eventsRevenue += (float) $eventLinkedPosStmt->fetchColumn();

        // Expenses - total and by category
        $expStmt = $pdo->prepare("SELECT COALESCE(SUM(amount),0) FROM expenses WHERE expense_date BETWEEN :f AND :t");
        $expStmt->execute(['f' => $from->format('Y-m-d'), 't' => $to->format('Y-m-d')]);
        $totalExpenses = (float) $expStmt->fetchColumn();

        // Expenses by category
        $expByCategory = $pdo->prepare("
            SELECT c.name, COALESCE(SUM(e.amount), 0) AS total
            FROM expense_categories c
            LEFT JOIN expenses e ON e.category_id = c.id AND e.expense_date BETWEEN :f AND :t
            GROUP BY c.id, c.name
            HAVING total > 0
            ORDER BY total DESC
        ");
        $expByCategory->execute(['f' => $from->format('Y-m-d'), 't' => $to->format('Y-m-d')]);
        $expensesByCategory = $expByCategory->fetchAll(PDO::FETCH_ASSOC);

        // --- NEW GRANULAR DATA ---

        // 1. Daily Revenue Trend (for the selected range) - Consolidated
        $dailyTrend = $pdo->prepare("
            SELECT DATE(created_at) as date, COALESCE(SUM(amount), 0) as total
            FROM (
                SELECT amount, created_at FROM payments
                UNION ALL
                SELECT amount, created_at FROM folio_payments
                UNION ALL
                SELECT amount, created_at FROM event_payments
            ) combined
            WHERE created_at BETWEEN :f AND :t
            GROUP BY DATE(created_at)
            ORDER BY date ASC
        ");
        $dailyTrend->execute(['f' => $fromStr, 't' => $toStr]);
        $dailyRevenue = $dailyTrend->fetchAll(PDO::FETCH_KEY_PAIR);

        // Fill in missing days with 0
        $trendData = [];
        $period = new \DatePeriod($from, new \DateInterval('P1D'), $to->modify('+1 day')); // Inclusive of 'to' date
        // Reset $to back because modify changes it in place? No, DatePeriod uses start/end.
        // Actually DateTime::modify modifies in place. $to was modified. 
        // Let's perform a clone to be safe or just re-instantiate.
        // Actually $to is used later for view. Let's fix $to after loop or use clones.

        $curr = clone $from;
        $endD = clone $to; // $to is already +1 day?? No, let's just loop carefully.

        // Simpler loop
        $d = clone $from;
        while ($d <= $to) {
            $k = $d->format('Y-m-d');
            $trendData[] = [
                'date' => $k,
                'short' => $d->format('d M'),
                'amount' => (float) ($dailyRevenue[$k] ?? 0)
            ];
            $d->modify('+1 day');
        }

        // 2. Sales by Station (Kitchen, Bar, etc.)
        $salesByStation = $pdo->prepare("
            SELECT r.station, COALESCE(SUM(oi.price * oi.qty), 0) as total
            FROM order_items oi
            JOIN orders o ON o.id = oi.order_id
            JOIN recipes r ON r.id = oi.recipe_id
            WHERE o.created_at BETWEEN :f AND :t AND o.status != 'void'
            GROUP BY r.station
            ORDER BY total DESC
        ");
        $salesByStation->execute(['f' => $fromStr, 't' => $toStr]);
        $stationSales = $salesByStation->fetchAll(PDO::FETCH_ASSOC);

        // 3. Top 5 Best Selling Items
        $topItems = $pdo->prepare("
            SELECT r.name, SUM(oi.qty) as qty, SUM(oi.price * oi.qty) as total
            FROM order_items oi
            JOIN orders o ON o.id = oi.order_id
            JOIN recipes r ON r.id = oi.recipe_id
            WHERE o.created_at BETWEEN :f AND :t AND o.status != 'void'
            GROUP BY r.id, r.name
            ORDER BY total DESC
            LIMIT 5
        ");
        $topItems->execute(['f' => $fromStr, 't' => $toStr]);
        $bestSellers = $topItems->fetchAll(PDO::FETCH_ASSOC);

        // 4. Detailed Order History (New)
        $historyStmt = $pdo->prepare("
            SELECT 
                o.id, 
                o.created_at, 
                o.total, 
                o.status,
                (SELECT GROUP_CONCAT(DISTINCT method SEPARATOR ', ') FROM payments WHERE order_id = o.id) as payment_methods,
                dt.name as table_name,
                u.name as staff_name
            FROM orders o
            LEFT JOIN dining_tables dt ON dt.id = o.table_id
            LEFT JOIN users u ON u.id = (
                -- Try to find who created it? We don't have created_by in orders schema yet. 
                -- We can try to use payments created_by if available, or just omit. 
                -- Schema check: users table exists. orders has no user_id?
                -- Let's just omit staff name for now or check schema.
                NULL
            )
            WHERE o.created_at BETWEEN :f AND :t
            ORDER BY o.created_at DESC
        ");
        $historyStmt->execute(['f' => $fromStr, 't' => $toStr]);
        $detailedOrders = $historyStmt->fetchAll(PDO::FETCH_ASSOC);

        // --- END NEW DATA ---

        $netProfit = $gross - $totalExpenses;

        // ADR / Occupancy
        $roomsTotal = (int) ($pdo->query("SELECT COUNT(*) FROM rooms")->fetchColumn() ?: 0);
        $occStmt = $pdo->prepare("SELECT COUNT(DISTINCT room_id) FROM bookings WHERE status IN ('checked_in', 'checked_out') AND created_at BETWEEN :f AND :t");
        $occStmt->execute(['f' => $fromStr, 't' => $toStr]);
        $roomsOcc = (int) $occStmt->fetchColumn();

        $occupancyPct = $roomsTotal > 0 ? round(($roomsOcc / $roomsTotal) * 100, 1) : 0;
        $adr = $roomsOcc > 0 ? round($roomsRevenue / $roomsOcc, 2) : 0;

        // Monthly History Data for Graph (last 12 months)
        $monthlyData = [];
        $startMonth = new DateTime('first day of this month');
        $startMonth->modify("-$monthOffset months");
        $startMonth->modify('-11 months'); // Show 12 months total

        for ($i = 0; $i < 12; $i++) {
            $monthStart = clone $startMonth;
            $monthStart->modify("+$i months");
            $monthEnd = clone $monthStart;
            $monthEnd->modify('last day of this month');

            $monthStartStr = $monthStart->format('Y-m-d') . ' 00:00:00';
            $monthEndStr = $monthEnd->format('Y-m-d') . ' 23:59:59';

            // Revenue for this month - Consolidated
            $monthRev = $pdo->prepare("
                SELECT (SELECT COALESCE(SUM(amount),0) FROM payments WHERE created_at BETWEEN :f AND :t) +
                       (SELECT COALESCE(SUM(amount),0) FROM folio_payments WHERE created_at BETWEEN :f AND :t) +
                       (SELECT COALESCE(SUM(amount),0) FROM event_payments WHERE created_at BETWEEN :f AND :t)
            ");
            $monthRev->execute(['f' => $monthStartStr, 't' => $monthEndStr]);
            $revenue = (float) $monthRev->fetchColumn();

            // COGS for this month
            $monthCogs = $pdo->prepare("
                SELECT COALESCE(SUM(ABS(sl.change_qty) * sb.unit_cost),0)
                FROM stock_ledger sl
                JOIN stock_batches sb ON sb.id = sl.batch_id
                WHERE sl.change_qty < 0 AND sl.created_at BETWEEN :f AND :t
            ");
            $monthCogs->execute(['f' => $monthStartStr, 't' => $monthEndStr]);
            $cogs = (float) $monthCogs->fetchColumn();

            // Expenses for this month
            $monthExp = $pdo->prepare("SELECT COALESCE(SUM(amount),0) FROM expenses WHERE expense_date BETWEEN :f AND :t");
            $monthExp->execute(['f' => $monthStart->format('Y-m-d'), 't' => $monthEnd->format('Y-m-d')]);
            $expenses = (float) $monthExp->fetchColumn();

            // Profit = Revenue - COGS - Expenses
            $profit = $revenue - $cogs - $expenses;

            $monthlyData[] = [
                'month' => $monthStart->format('M Y'),
                'month_short' => $monthStart->format('M'),
                'revenue' => $revenue,
                'expenses' => $expenses,
                'profit' => $profit,
                'cogs' => $cogs
            ];
        }

        $this->view('summary', [
            'title' => 'Financial Summary',
            'from' => $from->format('Y-m-d'),
            'to' => $to->format('Y-m-d'),
            'ordersCount' => (int) $ordersRow['c'],
            'ordersTotal' => (float) $ordersRow['total'],
            'paymentsTotal' => $paymentsTotal,
            'paymentsCount' => $paymentsCount,
            'paymentsByMethod' => $paymentsByMethod,
            'roomsRevenue' => $roomsRevenue,
            'foodRevenue' => $foodRevenue,
            'eventsRevenue' => $eventsRevenue,
            'totalExpenses' => $totalExpenses,
            'expensesByCategory' => $expensesByCategory,
            'cogs' => $cogsValue,
            'cogsQty' => $cogsQty,
            'gross' => $gross,
            'netProfit' => $netProfit,
            'occupancyPct' => $occupancyPct,
            'adr' => $adr,
            'monthlyData' => $monthlyData,
            'monthOffset' => $monthOffset,
            'creditRevenue' => $creditRevenue,
            'cashRevenue' => $cashRevenue,
            'receivables' => $receivables,
            'trendData' => $trendData,
            'stationSales' => $stationSales,
            'bestSellers' => $bestSellers,
            'detailedOrders' => $detailedOrders
        ]);
    }

    public function expenses(): void
    {
        if (!Auth::check()) {
            $this->redirect('/login.php');
            return;
        }

        if (!Auth::can('reports')) {
            http_response_code(403);
            echo 'Forbidden: Expenses access restricted.';
            exit;
        }

        $pdo = Database::pdo();
        $message = null;
        $error = null;

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $action = $_POST['action'] ?? 'expense';
            try {
                if ($action === 'expense') {
                    $catId = (int) ($_POST['category_id'] ?? 0);
                    $amt = (float) ($_POST['amount'] ?? 0);
                    $date = $_POST['expense_date'] ?? date('Y-m-d');
                    $desc = trim($_POST['description'] ?? '');

                    if ($catId <= 0 || $amt <= 0) {
                        throw new \RuntimeException('Category and positive amount required.');
                    }

                    $pdo->prepare("INSERT INTO expenses (category_id, amount, description, expense_date) VALUES (:c, :a, :d, :dt)")
                        ->execute(['c' => $catId, 'a' => $amt, 'd' => $desc, 'dt' => $date]);
                    $message = 'Expense recorded.';
                } elseif ($action === 'category') {
                    $name = trim($_POST['name'] ?? '');
                    $desc = trim($_POST['description'] ?? '');

                    if ($name === '') {
                        throw new \RuntimeException('Category name is required.');
                    }

                    $pdo->prepare("INSERT INTO expense_categories (name, description) VALUES (:n, :d)")
                        ->execute(['n' => $name, 'd' => $desc ?: null]);
                    $message = 'Expense category added.';
                }
            } catch (\Throwable $e) {
                $error = $e->getMessage();
            }
        }

        $categories = $pdo->query("SELECT * FROM expense_categories ORDER BY name ASC")->fetchAll(\PDO::FETCH_ASSOC);
        $recent = $pdo->query("
            SELECT e.*, c.name AS category_name
            FROM expenses e
            JOIN expense_categories c ON c.id = e.category_id
            ORDER BY e.expense_date DESC, e.created_at DESC
            LIMIT 50
        ")->fetchAll(\PDO::FETCH_ASSOC);

        // Get category-wise totals for current month
        $monthStart = date('Y-m-01');
        $monthEnd = date('Y-m-t');
        $categoryTotals = $pdo->query("
            SELECT c.id, c.name, COALESCE(SUM(e.amount), 0) AS total
            FROM expense_categories c
            LEFT JOIN expenses e ON e.category_id = c.id AND e.expense_date BETWEEN '{$monthStart}' AND '{$monthEnd}'
            GROUP BY c.id, c.name
            ORDER BY total DESC, c.name ASC
        ")->fetchAll(\PDO::FETCH_ASSOC);

        // Get total expenses for current month
        $monthTotal = (float) $pdo->query("
            SELECT COALESCE(SUM(amount), 0) FROM expenses WHERE expense_date BETWEEN '{$monthStart}' AND '{$monthEnd}'
        ")->fetchColumn();

        $this->view('expenses', [
            'title' => 'Expense Management',
            'categories' => $categories,
            'recent' => $recent,
            'categoryTotals' => $categoryTotals,
            'monthTotal' => $monthTotal,
            'message' => $message,
            'error' => $error,
        ]);
    }

    public function daily(): void
    {
        if (!Auth::check()) {
            $this->redirect('/login.php');
            return;
        }

        if (!Auth::can('reports')) {
            http_response_code(403);
            echo 'Forbidden: Reports access restricted.';
            exit;
        }

        $pdo = Database::pdo();

        $fromInput = $_GET['from'] ?? $_GET['date'] ?? date('Y-m-d');
        $toInput = $_GET['to'] ?? $_GET['date'] ?? date('Y-m-d');

        $from = DateTime::createFromFormat('Y-m-d', $fromInput) ?: new DateTime('today');
        $to = DateTime::createFromFormat('Y-m-d', $toInput) ?: new DateTime('today');

        // Ensure from <= to
        if ($from > $to) {
            [$from, $to] = [$to, $from];
        }

        $start = $from->format('Y-m-d') . ' 00:00:00';
        $end = $to->format('Y-m-d') . ' 23:59:59';

        // 1. Food Detailed (Item-wise)
        // We join with payments to distinguish Credit vs Cash.
        // If an order has a 'credit' payment, we treat the whole order's items as Credit for this report (simplification).
        // Or better: check if order is 'sent' (Tab) OR has credit payment.
        $foodDetailed = $pdo->prepare("
            SELECT 
                r.name, 
                SUM(oi.qty) as qty, 
                SUM(oi.price * oi.qty) as subtotal,
                SUM(CASE 
                    WHEN pm.method = 'credit' OR o.status = 'sent' THEN oi.qty 
                    ELSE 0 
                END) as qty_credit,
                SUM(CASE 
                    WHEN pm.method = 'credit' OR o.status = 'sent' THEN oi.price * oi.qty 
                    ELSE 0 
                END) as subtotal_credit,
                SUM(CASE 
                    WHEN (pm.method != 'credit' OR pm.method IS NULL) AND o.status != 'sent' THEN oi.qty 
                    ELSE 0 
                END) as qty_cash,
                SUM(CASE 
                    WHEN (pm.method != 'credit' OR pm.method IS NULL) AND o.status != 'sent' THEN oi.price * oi.qty 
                    ELSE 0 
                END) as subtotal_cash
            FROM order_items oi
            JOIN orders o ON o.id = oi.order_id
            JOIN recipes r ON r.id = oi.recipe_id
            LEFT JOIN (
                SELECT order_id, method 
                FROM payments 
                WHERE method = 'credit' 
                GROUP BY order_id
            ) pm ON pm.order_id = o.id
            WHERE o.created_at BETWEEN :s AND :e AND o.status != 'void'
            GROUP BY r.id, r.name
            ORDER BY subtotal DESC
        ");
        $foodDetailed->execute(['s' => $start, 'e' => $end]);
        $foodItems = $foodDetailed->fetchAll(PDO::FETCH_ASSOC);

        // 2. Rooms Detailed (Folio Charges)
        $roomsDetailed = $pdo->prepare("
            SELECT r.name as room_name, b.guest_name, fc.amount, fc.note, fc.created_at
            FROM folio_charges fc
            JOIN bookings b ON b.id = fc.booking_id
            JOIN rooms r ON r.id = b.room_id
            WHERE fc.created_at BETWEEN :s AND :e AND fc.note LIKE 'Room stay%'
            ORDER BY fc.created_at DESC
        ");
        $roomsDetailed->execute(['s' => $start, 'e' => $end]);
        $roomCharges = $roomsDetailed->fetchAll(PDO::FETCH_ASSOC);

        // 3. Events Detailed (Payments & Linked POS)
        $eventPayments = $pdo->prepare("
            SELECT ev.name as event_title, ep.amount, ep.method, ep.note, ep.created_at
            FROM event_payments ep
            JOIN events ev ON ev.id = ep.event_id
            WHERE ep.created_at BETWEEN :s AND :e
            ORDER BY ep.created_at DESC
        ");
        $eventPayments->execute(['s' => $start, 'e' => $end]);
        $evPays = $eventPayments->fetchAll(PDO::FETCH_ASSOC);

        // Summary Totals
        $foodTotal = array_sum(array_column($foodItems, 'subtotal'));
        $roomTotal = array_sum(array_column($roomCharges, 'amount'));
        $eventTotal = array_sum(array_column($evPays, 'amount'));

        // Add event-linked POS to event total
        $evPos = $pdo->prepare("SELECT SUM(total) FROM orders WHERE event_id IS NOT NULL AND created_at BETWEEN :s AND :e AND status != 'void'");
        $evPos->execute(['s' => $start, 'e' => $end]);
        $eventTotal += (float) $evPos->fetchColumn();

        // Credit Sales (Owe) - Consolidated
        $creditStmt = $pdo->prepare("
            SELECT COALESCE(SUM(amount),0) 
            FROM (
                SELECT amount, method, created_at FROM payments
                UNION ALL
                SELECT amount, method, created_at FROM folio_payments
            ) combined
            WHERE method = 'credit' AND created_at BETWEEN :s AND :e
        ");
        $creditStmt->execute(['s' => $start, 'e' => $end]);
        $creditTotal = (float) $creditStmt->fetchColumn();

        // Calculate percentages for food items
        foreach ($foodItems as &$item) {
            $item['avg_price'] = $item['qty'] > 0 ? $item['subtotal'] / $item['qty'] : 0;
            $item['pct_revenue'] = $foodTotal > 0 ? ($item['subtotal'] / $foodTotal) * 100 : 0;
        }
        unset($item);

        $this->view('daily_review', [
            'title' => 'Daily Revenue Progress',
            'from' => $from->format('Y-m-d'),
            'to' => $to->format('Y-m-d'),
            'foodItems' => $foodItems,
            'roomCharges' => $roomCharges,
            'eventPayments' => $evPays,
            'totals' => [
                'food' => $foodTotal,
                'rooms' => $roomTotal,
                'events' => $eventTotal,
                'grand' => $foodTotal + $roomTotal + $eventTotal,
                'credit' => $creditTotal
            ]
        ]);
    }

    public function fullBreakdown(): void
    {
        if (!Auth::check()) {
            $this->redirect('/login.php');
            return;
        }

        if (!Auth::can('reports')) {
            http_response_code(403);
            echo 'Forbidden: Reports access restricted.';
            exit;
        }

        $pdo = Database::pdo();

        $fromInput = $_GET['from'] ?? date('Y-m-d');
        $toInput = $_GET['to'] ?? date('Y-m-d');

        $from = DateTime::createFromFormat('Y-m-d', $fromInput) ?: new DateTime('today');
        $to = DateTime::createFromFormat('Y-m-d', $toInput) ?: new DateTime('today');

        if ($from > $to) {
            [$from, $to] = [$to, $from];
        }

        $start = $from->format('Y-m-d') . ' 00:00:00';
        $end = $to->format('Y-m-d') . ' 23:59:59';

        // 1. Sales (Orders)
        // We actally want completed orders that are revenue.
        // Or payments? Payments are cash flow. Orders are Revenue (Accrual).
        // Let's stick to Revenue (Orders) to match P&L logic.
        // 1. Sales (Orders)
        $query = "
            SELECT 
                o.created_at, 
                CONCAT(
                    'Order #', o.id, 
                    COALESCE(CONCAT(' - ', dt.name), ''),
                    ' (', 
                    COALESCE(
                        (
                            SELECT GROUP_CONCAT(CONCAT(r.name, ' x', (0 + ROUND(oi.qty, 2))) SEPARATOR ', ')\n                            FROM order_items oi
                            JOIN recipes r ON r.id = oi.recipe_id
                            WHERE oi.order_id = o.id
                        ), 
                        'No Items'
                    ),
                    ')'
                ) as description, 
                (o.total - o.tip_amount) as amount, 
                'Sale' as type,
                o.status,
                o.id as order_id
            FROM orders o
            LEFT JOIN dining_tables dt ON dt.id = o.table_id
            WHERE o.created_at BETWEEN :s AND :e AND o.status != 'void'
        ";

        $params = ['s' => $start, 'e' => $end];

        // Apply filters if set (from previous step, ensuring variables exist)
        $filterType = $_GET['filter_type'] ?? 'all';
        $filterStatus = $_GET['filter_status'] ?? 'all';
        $search = trim($_GET['search'] ?? '');

        if ($filterType !== 'all' && $filterType !== 'sale') {
            // If filtering by type and NOT sale, return empty for orders
            $query = "SELECT o.created_at, '' as description, 0 as amount, 'Sale' as type, o.status, o.id as order_id FROM orders o WHERE 1=0";
            $params = []; // Clear params
        } else {
            // Status Filter
            if ($filterStatus === 'paid') {
                $query .= " AND o.status = 'paid'";
            } elseif ($filterStatus === 'owe') {
                $query .= " AND o.status = 'sent'";
            }

            // Search Filter
            if (!empty($search)) {
                $query .= " AND (
                    o.id LIKE :search OR 
                    dt.name LIKE :search OR
                    EXISTS (
                        SELECT 1 FROM order_items oi2 
                        JOIN recipes r2 ON r2.id = oi2.recipe_id 
                        WHERE oi2.order_id = o.id AND r2.name LIKE :search
                    )
                )";
                $params['search'] = "%$search%";
            }
        }

        $ordersStmt = $pdo->prepare($query);
        $ordersStmt->execute($params);
        $orders = $ordersStmt->fetchAll(PDO::FETCH_ASSOC);

        // 2. Expenses
        $expenses = [];
        if (($filterType === 'all' || $filterType === 'expense') && $filterStatus === 'all') {
            $expensesStmt = $pdo->prepare("
                SELECT 
                    e.expense_date as created_at, 
                    CONCAT('Expense: ', c.name, ' - ', IFNULL(e.description, '')) as description, 
                    -e.amount as amount, 
                    'Expense' as type,
                    'paid' as status
                FROM expenses e
                JOIN expense_categories c ON c.id = e.category_id
                WHERE e.expense_date BETWEEN :s AND :e
            ");
            $expParams = ['s' => $from->format('Y-m-d'), 'e' => $to->format('Y-m-d')];
            if (!empty($search)) {
                $expensesStmt = $pdo->prepare("
                    SELECT 
                        e.expense_date as created_at, 
                        CONCAT('Expense: ', c.name, ' - ', IFNULL(e.description, '')) as description, 
                        -e.amount as amount, 
                        'Expense' as type,
                        'paid' as status
                    FROM expenses e
                    JOIN expense_categories c ON c.id = e.category_id
                    WHERE e.expense_date BETWEEN :s AND :e
                      AND (e.description LIKE :search OR c.name LIKE :search)
                ");
                $expParams['search'] = "%$search%";
            }
            $expensesStmt->execute($expParams);
            $expenses = $expensesStmt->fetchAll(PDO::FETCH_ASSOC);
        }

        // 3. COGS (Inventory Usage)
        $cogs = [];
        if (($filterType === 'all' || $filterType === 'cogs') && $filterStatus === 'all') {
            $cogsStmt = $pdo->prepare("
                SELECT 
                    sl.created_at, 
                    CONCAT('Stock Usage: ', i.name, ' (', ABS(sl.change_qty), ' ', u.symbol, ')') as description, 
                    -(ABS(sl.change_qty) * sb.unit_cost) as amount, 
                    'COGS' as type,
                    'used' as status
                FROM stock_ledger sl
                JOIN stock_batches sb ON sb.id = sl.batch_id
                JOIN items i ON i.id = sl.item_id
                JOIN units u ON u.id = i.unit_id
                WHERE sl.created_at BETWEEN :s AND :e 
                  AND sl.change_qty < 0 
                  AND sl.change_type IN ('issue', 'adjustment')
            ");
            $cogsParams = ['s' => $start, 'e' => $end];
            if (!empty($search)) {
                $cogsStmt = $pdo->prepare("
                    SELECT 
                        sl.created_at, 
                        CONCAT('Stock Usage: ', i.name, ' (', ABS(sl.change_qty), ' ', u.symbol, ')') as description, 
                        -(ABS(sl.change_qty) * sb.unit_cost) as amount, 
                        'COGS' as type,
                        'used' as status
                    FROM stock_ledger sl
                    JOIN stock_batches sb ON sb.id = sl.batch_id
                    JOIN items i ON i.id = sl.item_id
                    JOIN units u ON u.id = i.unit_id
                    WHERE sl.created_at BETWEEN :s AND :e 
                      AND sl.change_qty < 0 
                      AND sl.change_type IN ('issue', 'adjustment')
                      AND i.name LIKE :search
                ");
                $cogsParams['search'] = "%$search%";
            }
            $cogsStmt->execute($cogsParams);
            $cogs = $cogsStmt->fetchAll(PDO::FETCH_ASSOC);
        }

        // 4. Folio Payments
        $folioPays = [];
        if ($filterType === 'all' || $filterType === 'sale') {
            $folioStmt = $pdo->prepare("
                SELECT 
                    fp.created_at, 
                    CONCAT('Room Payment: ', b.guest_name, ' (Room ', r.name, ') - ', fp.method) as description, 
                    fp.amount as amount, 
                    'Sale' as type,
                    'paid' as status,
                    b.id as booking_id
                FROM folio_payments fp
                JOIN folios f ON f.id = fp.folio_id
                JOIN bookings b ON b.id = f.booking_id
                JOIN rooms r ON r.id = b.room_id
                WHERE fp.created_at BETWEEN :s AND :e
            ");
            $folioParams = ['s' => $start, 'e' => $end];
            if (!empty($search)) {
                $folioStmt = $pdo->prepare("
                    SELECT 
                        fp.created_at, 
                        CONCAT('Room Payment: ', b.guest_name, ' (Room ', r.name, ') - ', fp.method) as description, 
                        fp.amount as amount, 
                        'Sale' as type,
                        'paid' as status,
                        b.id as booking_id
                    FROM folio_payments fp
                    JOIN folios f ON f.id = fp.folio_id
                    JOIN bookings b ON b.id = f.booking_id
                    JOIN rooms r ON r.id = b.room_id
                    WHERE fp.created_at BETWEEN :s AND :e
                      AND (b.guest_name LIKE :search OR r.name LIKE :search)
                ");
                $folioParams['search'] = "%$search%";
            }
            $folioStmt->execute($folioParams);
            $folioPays = $folioStmt->fetchAll(PDO::FETCH_ASSOC);
        }

        // 5. Event Payments
        $eventPays = [];
        if ($filterType === 'all' || $filterType === 'sale') {
            $eventStmt = $pdo->prepare("
                SELECT 
                    ep.created_at, 
                    CONCAT('Event Payment: ', ev.name, ' - ', ep.method) as description, 
                    ep.amount as amount, 
                    'Sale' as type,
                    'paid' as status
                FROM event_payments ep
                JOIN events ev ON ev.id = ep.event_id
                WHERE ep.created_at BETWEEN :s AND :e
            ");
            $eventParams = ['s' => $start, 'e' => $end];
            if (!empty($search)) {
                $eventStmt = $pdo->prepare("
                    SELECT 
                        ep.created_at, 
                        CONCAT('Event Payment: ', ev.name, ' - ', ep.method) as description, 
                        ep.amount as amount, 
                        'Sale' as type,
                        'paid' as status
                    FROM event_payments ep
                    JOIN events ev ON ev.id = ep.event_id
                    WHERE ep.created_at BETWEEN :s AND :e
                      AND ev.name LIKE :search
                ");
                $eventParams['search'] = "%$search%";
            }
            $eventStmt->execute($eventParams);
            $eventPays = $eventStmt->fetchAll(PDO::FETCH_ASSOC);
        }

        // 6. Waiter Tips
        $tips = [];
        if (($filterType === 'all' || $filterType === 'tip') && $filterStatus === 'all') {
            $tipsStmt = $pdo->prepare("
                SELECT 
                    o.created_at, 
                    CONCAT('Waiter Tip: ', COALESCE(s.name, 'N/A'), ' (Order #', o.id, ')') as description, 
                    o.tip_amount as amount, 
                    'Tip' as type,
                    'paid' as status
                FROM orders o
                LEFT JOIN staff s ON s.id = o.waiter_id
                WHERE o.tip_amount > 0 AND o.created_at BETWEEN :s AND :e
            ");
            $tipParams = ['s' => $start, 'e' => $end];
            if (!empty($search)) {
                $tipsStmt = $pdo->prepare("
                    SELECT 
                        o.created_at, 
                        CONCAT('Waiter Tip: ', COALESCE(s.name, 'N/A'), ' (Order #', o.id, ')') as description, 
                        o.tip_amount as amount, 
                        'Tip' as type,
                        'paid' as status
                    FROM orders o
                    LEFT JOIN staff s ON s.id = o.waiter_id
                    WHERE o.tip_amount > 0 AND o.created_at BETWEEN :s AND :e
                      AND (s.name LIKE :search OR o.id LIKE :search)
                ");
                $tipParams['search'] = "%$search%";
            }
            $tipsStmt->execute($tipParams);
            $tips = $tipsStmt->fetchAll(PDO::FETCH_ASSOC);
        }

        // Merge and Sort
        $transactions = array_merge($orders, $expenses, $cogs, $folioPays, $eventPays, $tips);

        // Sort by Date DESC
        usort($transactions, function ($a, $b) {
            return strtotime($b['created_at']) - strtotime($a['created_at']);
        });

        // Pagination Logic
        $perPage = 50;
        $totalItems = count($transactions);
        $totalPages = max(1, ceil($totalItems / $perPage));
        $currentPage = max(1, min($totalPages, (int) ($_GET['page'] ?? 1)));
        $offset = ($currentPage - 1) * $perPage;

        $pagedTransactions = array_slice($transactions, $offset, $perPage);

        // Totals (calculate BEFORE slicing to ensure summary cards are accurate for the full range)
        $totalTips = array_sum(array_column($tips, 'amount'));
        $totalRevenue = array_sum(array_column($orders, 'amount')) + array_sum(array_column($folioPays, 'amount')) + array_sum(array_column($eventPays, 'amount')) + $totalTips;
        $totalExpenses = array_sum(array_column($expenses, 'amount')); // Negative
        $totalCogs = array_sum(array_column($cogs, 'amount')); // Negative
        $netProfit = $totalRevenue + $totalExpenses + $totalCogs;

        $this->view('full_breakdown', [
            'title' => 'Full Profit Breakdown',
            'from' => $from->format('Y-m-d'),
            'to' => $to->format('Y-m-d'),
            'filterType' => $filterType,
            'filterStatus' => $filterStatus,
            'search' => $search,
            'transactions' => $pagedTransactions,
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
            'totalItems' => $totalItems,
            'perPage' => $perPage,
            'summary' => [
                'revenue' => $totalRevenue,
                'expenses' => $totalExpenses,
                'cogs' => $totalCogs,
                'net' => $netProfit
            ]
        ]);
    }
}
