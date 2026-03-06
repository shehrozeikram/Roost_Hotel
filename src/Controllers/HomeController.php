<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use DateTime;
use PDO;

class HomeController extends Controller
{
    public function index(): void
    {
        $pdo = Database::pdo();
        $now = new DateTime('now');
        $start = $now->format('Y-m-d 00:00:00');
        $end = $now->format('Y-m-d 23:59:59');

        // Revenue today (POS + Folio + Events)
        $stmt = $pdo->prepare("SELECT 
            (SELECT COALESCE(SUM(amount),0) FROM payments WHERE created_at BETWEEN :s AND :e) +
            (SELECT COALESCE(SUM(amount),0) FROM folio_payments WHERE created_at BETWEEN :s AND :e) +
            (SELECT COALESCE(SUM(amount),0) FROM event_payments WHERE created_at BETWEEN :s AND :e) as total
        ");
        $stmt->execute(['s' => $start, 'e' => $end]);
        $revenue = (float) $stmt->fetchColumn();

        // COGS today (valued)
        $cogs = $pdo->prepare("
            SELECT COALESCE(SUM(ABS(sl.change_qty) * sb.unit_cost),0) AS cogs_value
            FROM stock_ledger sl
            JOIN stock_batches sb ON sb.id = sl.batch_id
            WHERE sl.change_qty < 0 AND sl.created_at BETWEEN :s AND :e
        ");
        $cogs->execute(['s' => $start, 'e' => $end]);
        $cogsValue = (float) ($cogs->fetchColumn() ?: 0);

        $gross = $revenue - $cogsValue;

        // Occupancy
        $roomsTotal = (int) ($pdo->query("SELECT COUNT(*) FROM rooms")->fetchColumn() ?: 0);
        $roomsOcc = (int) ($pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'checked_in'")->fetchColumn() ?: 0);
        $occupancy = $roomsTotal > 0 ? round(($roomsOcc / $roomsTotal) * 100, 1) : 0;

        // RevPAR and ADR (rough: total revenue / rooms)
        $adr = $roomsOcc > 0 ? round($revenue / $roomsOcc, 2) : 0;
        $revpar = $roomsTotal > 0 ? round($revenue / $roomsTotal, 2) : 0;

        // Consolidated Payment split today across all streams
        $cash = 0;
        $card = 0;
        $roomPay = 0;
        $credit = 0;
        $other = 0;

        $splitStmt = $pdo->prepare("
            SELECT method, SUM(amount) as total FROM (
                SELECT method, amount FROM payments WHERE created_at BETWEEN :s AND :e
                UNION ALL
                SELECT method, amount FROM folio_payments WHERE created_at BETWEEN :s AND :e
                UNION ALL
                SELECT method, amount FROM event_payments WHERE created_at BETWEEN :s AND :e
            ) combined
            GROUP BY method
        ");
        $splitStmt->execute(['s' => $start, 'e' => $end]);
        foreach ($splitStmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $m = strtolower($row['method']);
            if ($m === 'cash')
                $cash += (float) $row['total'];
            elseif ($m === 'card')
                $card += (float) $row['total'];
            elseif ($m === 'room')
                $roomPay += (float) $row['total'];
            elseif ($m === 'credit')
                $credit += (float) $row['total'];
            else
                $other += (float) $row['total'];
        }

        // Revenue split by rough categories (orders as Food, folio charges as Rooms, event payments as Events)
        $roomStmt = $pdo->prepare("SELECT COALESCE(SUM(amount),0) FROM folio_charges WHERE note LIKE 'Room stay%' AND created_at BETWEEN :s AND :e");
        $roomStmt->execute(['s' => $start, 'e' => $end]);
        $catRooms = (float) $roomStmt->fetchColumn();

        $foodStmt = $pdo->prepare("SELECT COALESCE(SUM(total),0) FROM orders WHERE event_id IS NULL AND service_mode != 'catering' AND created_at BETWEEN :s AND :e");
        $foodStmt->execute(['s' => $start, 'e' => $end]);
        $catFood = (float) $foodStmt->fetchColumn();

        $evStmt = $pdo->prepare("SELECT COALESCE(SUM(amount),0) FROM event_payments WHERE created_at BETWEEN :s AND :e");
        $evStmt->execute(['s' => $start, 'e' => $end]);
        $catEvents = (float) $evStmt->fetchColumn();
        $elPosStmt = $pdo->prepare("SELECT COALESCE(SUM(total),0) FROM orders WHERE event_id IS NOT NULL AND created_at BETWEEN :s AND :e");
        $elPosStmt->execute(['s' => $start, 'e' => $end]);
        $catEvents += (float) $elPosStmt->fetchColumn();

        // Marquee bookings count upcoming
        $marqueeUpcoming = (int) ($pdo->query("SELECT COUNT(*) FROM events WHERE status = 'booked' AND event_date >= CURDATE()")->fetchColumn() ?: 0);

        // Attendance anomalies: shifts without clock_out
        $openShifts = (int) ($pdo->query("SELECT COUNT(*) FROM shifts WHERE clock_out IS NULL")->fetchColumn() ?: 0);

        // Open POs
        $openPOs = (int) ($pdo->query("SELECT COUNT(*) FROM purchase_orders WHERE status = 'ordered' OR status = 'draft'")->fetchColumn() ?: 0);

        // Active Dine-In Tables
        $activeTables = (int) ($pdo->query("SELECT COUNT(DISTINCT table_id) FROM orders WHERE status IN ('open', 'sent') AND table_id IS NOT NULL")->fetchColumn() ?: 0);

        // Low stock (top 5)
        $lowStock = $pdo->query("
            SELECT i.name, i.min_qty, u.symbol, COALESCE(SUM(b.quantity),0) AS qty
            FROM items i
            JOIN units u ON u.id = i.unit_id
            LEFT JOIN stock_batches b ON b.item_id = i.id
            GROUP BY i.id, i.name, i.min_qty, u.symbol
            HAVING i.min_qty > 0 AND qty < i.min_qty
            ORDER BY qty ASC
            LIMIT 5
        ")->fetchAll();

        // Expiring soon (7 days)
        $expiring = $pdo->prepare("
            SELECT i.name, b.expires_at, b.quantity
            FROM stock_batches b
            JOIN items i ON i.id = b.item_id
            WHERE b.expires_at IS NOT NULL
              AND b.expires_at BETWEEN :today AND DATE_ADD(:today, INTERVAL 7 DAY)
            ORDER BY b.expires_at ASC
            LIMIT 5
        ");
        $today = $now->format('Y-m-d');
        $expiring->execute(['today' => $today]);
        $expiringList = $expiring->fetchAll();

        // Revenue last 7 days for trend chart (across all streams)
        $trend = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $ts = $date . ' 00:00:00';
            $te = $date . ' 23:59:59';
            $stmt = $pdo->prepare("SELECT 
                (SELECT COALESCE(SUM(amount),0) FROM payments WHERE created_at BETWEEN :s AND :e) +
                (SELECT COALESCE(SUM(amount),0) FROM folio_payments WHERE created_at BETWEEN :s AND :e) +
                (SELECT COALESCE(SUM(amount),0) FROM event_payments WHERE created_at BETWEEN :s AND :e)
            ");
            $stmt->execute(['s' => $ts, 'e' => $te]);
            $trend[] = [
                'day' => date('D', strtotime($date)),
                'amount' => (float) $stmt->fetchColumn()
            ];
        }

        $this->view('home', [
            'title' => 'Hotel Dashboard',
            'revenue' => $revenue,
            'cogs' => $cogsValue,
            'gross' => $gross,
            'adr' => $adr,
            'revpar' => $revpar,
            'roomsTotal' => $roomsTotal,
            'roomsOcc' => $roomsOcc,
            'occupancy' => $occupancy,
            'openPOs' => $openPOs,
            'marqueeUpcoming' => $marqueeUpcoming,
            'openShifts' => $openShifts,
            'lowStock' => $lowStock,
            'expiring' => $expiringList,
            'trend' => $trend,
            'activeTables' => $activeTables,
            'paymentSplit' => [
                'cash' => $cash,
                'card' => $card,
                'room' => $roomPay,
                'credit' => $credit
            ],
            'categories' => [
                'Rooms' => $catRooms,
                'Food' => $catFood,
                'Events' => $catEvents
            ]
        ]);
    }
}
