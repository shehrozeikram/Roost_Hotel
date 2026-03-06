<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use PDO;
use RuntimeException;

class RoomsController extends Controller
{
    public function index(): void
    {
        if (!Auth::check()) {
            $this->redirect('/login.php');
            return;
        }

        if (!Auth::can('rooms')) {
            http_response_code(403);
            echo 'Forbidden: Hotel Room access restricted.';
            exit;
        }

        $pdo = Database::pdo();
        $message = null;
        $error = null;

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $action = $_POST['action'] ?? '';
            try {
                if ($action === 'room') {
                    $name = trim($_POST['name'] ?? '');
                    $type = trim($_POST['room_type'] ?? '');
                    if ($name === '') {
                        throw new RuntimeException('Room name is required.');
                    }
                    $stmt = $pdo->prepare("INSERT INTO rooms (name, room_type) VALUES (:n, :t)");
                    $stmt->execute(['n' => $name, 't' => $type ?: null]);
                    $message = 'Room added.';
                } elseif ($action === 'update_room') {
                    $id = (int) ($_POST['room_id'] ?? 0);
                    $name = trim($_POST['name'] ?? '');
                    $type = trim($_POST['room_type'] ?? '');
                    if ($id <= 0 || $name === '') {
                        throw new RuntimeException('Invalid data for room update.');
                    }
                    $stmt = $pdo->prepare("UPDATE rooms SET name = :n, room_type = :t WHERE id = :id");
                    $stmt->execute(['n' => $name, 't' => $type ?: null, 'id' => $id]);
                    $message = 'Room updated.';
                } elseif ($action === 'delete_room') {
                    $id = (int) ($_POST['room_id'] ?? 0);
                    if ($id <= 0) {
                        throw new RuntimeException('Invalid room ID.');
                    }
                    // Check for active bookings before delete
                    $stmt = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE room_id = :id AND status IN ('reserved', 'checked_in')");
                    $stmt->execute(['id' => $id]);
                    if ((int) $stmt->fetchColumn() > 0) {
                        throw new RuntimeException('Cannot delete room with active bookings.');
                    }
                    $stmt = $pdo->prepare("DELETE FROM rooms WHERE id = :id");
                    $stmt->execute(['id' => $id]);
                    $message = 'Room deleted.';
                } elseif ($action === 'booking') {
                    $roomId = (int) ($_POST['room_id'] ?? 0);
                    $guest = trim($_POST['guest_name'] ?? '');
                    $cnic = trim($_POST['guest_cnic'] ?? '');
                    $address = trim($_POST['guest_address'] ?? '');
                    $in = $_POST['check_in'] ?? '';
                    $out = $_POST['check_out'] ?? '';
                    $rate = (float) ($_POST['nightly_rate'] ?? 0);
                    $taxRate = (float) ($_POST['tax_rate'] ?? 0);
                    if ($roomId <= 0 || $guest === '' || !$in || !$out) {
                        throw new RuntimeException('Room, guest, check-in, and check-out are required.');
                    }
                    if ($rate < 0 || $taxRate < 0) {
                        throw new RuntimeException('Rate and tax must be >= 0.');
                    }
                    // availability check: no overlapping bookings for same room where status not cancelled/checked_out
                    $overlap = $pdo->prepare("
                        SELECT COUNT(*) FROM bookings
                        WHERE room_id = :r AND status IN ('reserved','checked_in')
                          AND NOT (check_out <= :ci OR check_in >= :co)
                    ");
                    $overlap->execute(['r' => $roomId, 'ci' => $in, 'co' => $out]);
                    if ((int) $overlap->fetchColumn() > 0) {
                        throw new RuntimeException('Room is not available for those dates.');
                    }
                    $pdo->beginTransaction();
                    $pdo->prepare("INSERT INTO bookings (room_id, guest_name, guest_cnic, guest_address, nightly_rate, tax_rate, check_in, check_out, status) VALUES (:r, :g, :cnic, :addr, :nr, :tr, :ci, :co, 'reserved')")
                        ->execute(['r' => $roomId, 'g' => $guest, 'cnic' => $cnic ?: null, 'addr' => $address ?: null, 'nr' => $rate, 'tr' => $taxRate, 'ci' => $in, 'co' => $out]);
                    $bookingId = (int) $pdo->lastInsertId();
                    $pdo->prepare("INSERT INTO folios (booking_id, balance) VALUES (:b, 0)")
                        ->execute(['b' => $bookingId]);
                    $pdo->commit();
                    $message = "Booking #{$bookingId} created.";
                } elseif ($action === 'checkin') {
                    $bookingId = (int) ($_POST['booking_id'] ?? 0);
                    if ($bookingId <= 0) {
                        throw new RuntimeException('Booking ID required.');
                    }
                    $pdo->beginTransaction();
                    $pdo->prepare("UPDATE bookings SET status = 'checked_in' WHERE id = :id")->execute(['id' => $bookingId]);
                    $pdo->prepare("UPDATE rooms SET status = 'occupied' WHERE id = (SELECT room_id FROM bookings WHERE id = :id)")->execute(['id' => $bookingId]);
                    $pdo->commit();
                    $message = "Booking #{$bookingId} checked in; room marked occupied.";
                } elseif ($action === 'checkout') {
                    $bookingId = (int) ($_POST['booking_id'] ?? 0);
                    if ($bookingId <= 0) {
                        throw new RuntimeException('Booking ID required.');
                    }
                    // post stay charges to folio
                    $stay = $pdo->prepare("SELECT b.id, b.nightly_rate, b.tax_rate, b.check_in, b.check_out, f.id AS folio_id FROM bookings b JOIN folios f ON f.booking_id = b.id WHERE b.id = :id LIMIT 1");
                    $stay->execute(['id' => $bookingId]);
                    $stayRow = $stay->fetch(PDO::FETCH_ASSOC);
                    if ($stayRow) {
                        $nights = (strtotime($stayRow['check_out']) - strtotime($stayRow['check_in'])) / 86400;
                        $nights = max(1, (int) $nights);
                        $subtotal = $stayRow['nightly_rate'] * $nights;
                        $tax = $subtotal * ($stayRow['tax_rate'] / 100);
                        $total = $subtotal + $tax;
                        $pdo->prepare("INSERT INTO folio_charges (order_id, booking_id, folio_id, room_ref, amount, note) VALUES (NULL, :b, :f, :r, :a, :n)")
                            ->execute([
                                'b' => $bookingId,
                                'f' => $stayRow['folio_id'],
                                'r' => 'ROOM',
                                'a' => $total,
                                'n' => "Room stay {$nights} nights",
                            ]);
                    }
                    $pdo->beginTransaction();
                    $pdo->prepare("UPDATE bookings SET status = 'checked_out' WHERE id = :id")->execute(['id' => $bookingId]);
                    $pdo->prepare("UPDATE rooms SET status = 'dirty' WHERE id = (SELECT room_id FROM bookings WHERE id = :id)")->execute(['id' => $bookingId]);
                    $pdo->commit();
                    $message = "Booking #{$bookingId} checked out; room marked dirty.";
                } elseif ($action === 'hk_task') {
                    $roomId = (int) ($_POST['room_id'] ?? 0);
                    $note = trim($_POST['note'] ?? '');
                    if ($roomId <= 0) {
                        throw new RuntimeException('Room is required for housekeeping task.');
                    }
                    $pdo->prepare("INSERT INTO housekeeping_tasks (room_id, note) VALUES (:r, :n)")
                        ->execute(['r' => $roomId, 'n' => $note]);
                    $message = "Housekeeping task added.";
                } elseif ($action === 'hk_done') {
                    $taskId = (int) ($_POST['task_id'] ?? 0);
                    $roomId = (int) ($_POST['room_id'] ?? 0);
                    if ($taskId <= 0) {
                        throw new RuntimeException('Task ID required.');
                    }
                    $pdo->prepare("UPDATE housekeeping_tasks SET status = 'done' WHERE id = :id")->execute(['id' => $taskId]);
                    if ($roomId > 0) {
                        $pdo->prepare("UPDATE rooms SET status = 'available' WHERE id = :r")->execute(['r' => $roomId]);
                    }
                    $message = "Housekeeping task completed.";
                } elseif ($action === 'hk_progress') {
                    $roomId = (int) ($_POST['room_id'] ?? 0);
                    if ($roomId <= 0) {
                        throw new RuntimeException('Room required.');
                    }
                    $pdo->prepare("UPDATE rooms SET status = 'maintenance' WHERE id = :r")->execute(['r' => $roomId]);
                    $message = "Room set to in-progress/maintenance.";
                } elseif ($action === 'hk_clean') {
                    $roomId = (int) ($_POST['room_id'] ?? 0);
                    if ($roomId <= 0) {
                        throw new RuntimeException('Room required.');
                    }
                    $pdo->prepare("UPDATE rooms SET status = 'available' WHERE id = :r")->execute(['r' => $roomId]);
                    $message = "Room set to clean/available.";
                } elseif ($action === 'maint_open') {
                    $roomId = (int) ($_POST['room_id'] ?? 0);
                    $note = trim($_POST['note'] ?? '');
                    if ($roomId <= 0) {
                        throw new RuntimeException('Room required.');
                    }
                    $pdo->prepare("INSERT INTO maintenance_tickets (room_id, note) VALUES (:r, :n)")
                        ->execute(['r' => $roomId, 'n' => $note]);
                    $pdo->prepare("UPDATE rooms SET status = 'maintenance' WHERE id = :r")->execute(['r' => $roomId]);
                    $message = "Maintenance ticket opened.";
                } elseif ($action === 'maint_status') {
                    $ticketId = (int) ($_POST['ticket_id'] ?? 0);
                    $status = $_POST['status'] ?? 'open';
                    if ($ticketId <= 0 || !in_array($status, ['open', 'in_progress', 'closed'], true)) {
                        throw new RuntimeException('Ticket and valid status required.');
                    }
                    $pdo->prepare("UPDATE maintenance_tickets SET status = :st WHERE id = :id")->execute(['st' => $status, 'id' => $ticketId]);
                    $message = "Maintenance ticket updated.";
                }
            } catch (\Throwable $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                $error = $e->getMessage();
            }
        }

        $rooms = $pdo->query("SELECT * FROM rooms ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
        $bookings = $pdo->query("
            SELECT b.id, r.name AS room, b.guest_name, b.check_in, b.check_out, b.status, b.created_at
            FROM bookings b
            JOIN rooms r ON r.id = b.room_id
            ORDER BY b.created_at DESC
            LIMIT 20
        ")->fetchAll(PDO::FETCH_ASSOC);

        $tasks = $pdo->query("
            SELECT hk.id, hk.room_id, hk.status, hk.note, hk.created_at, r.name AS room_name
            FROM housekeeping_tasks hk
            JOIN rooms r ON r.id = hk.room_id
            WHERE hk.status != 'done'
            ORDER BY hk.created_at DESC
        ")->fetchAll(PDO::FETCH_ASSOC);

        $maint = $pdo->query("
            SELECT m.id, m.room_id, m.status, m.note, m.created_at, r.name AS room_name
            FROM maintenance_tickets m
            JOIN rooms r ON r.id = m.room_id
            WHERE m.status != 'closed'
            ORDER BY m.created_at DESC
        ")->fetchAll(PDO::FETCH_ASSOC);

        // Fetch Available Rooms for Quick Booking (Default: Today -> Tomorrow)
        $todayStr = date('Y-m-d');
        $tomorrowStr = date('Y-m-d', strtotime('+1 day'));
        $availStmt = $pdo->prepare("
            SELECT * FROM rooms 
            WHERE status IN ('available', 'dirty')
              AND id NOT IN (
                SELECT room_id FROM bookings 
                WHERE status IN ('checked_in', 'reserved') 
                AND check_out > :today 
                AND check_in < :tomorrow
            )
            ORDER BY name ASC
        ");
        $availStmt->execute(['today' => $todayStr, 'tomorrow' => $tomorrowStr]);
        $availableRooms = $availStmt->fetchAll(PDO::FETCH_ASSOC);

        $this->view('rooms', [
            'title' => 'Rooms & Bookings',
            'rooms' => $rooms,
            'availableRooms' => $availableRooms,
            'bookings' => $bookings,
            'tasks' => $tasks,
            'maint' => $maint,
            'message' => $message,
            'error' => $error,
        ]);
    }

    public function folio(): void
    {
        if (!Auth::check()) {
            $this->redirect('/login.php');
            return;
        }

        $pdo = Database::pdo();
        $bookingId = (int) ($_GET['booking_id'] ?? ($_POST['booking_id'] ?? 0));
        if ($bookingId <= 0) {
            http_response_code(400);
            echo 'Missing booking_id';
            return;
        }

        $booking = $pdo->prepare("
            SELECT b.id, b.guest_name, b.guest_cnic, b.guest_address, b.check_in, b.check_out, b.status, r.name AS room
            FROM bookings b
            JOIN rooms r ON r.id = b.room_id
            WHERE b.id = :id
            LIMIT 1
        ");
        $booking->execute(['id' => $bookingId]);
        $bookingRow = $booking->fetch(PDO::FETCH_ASSOC);
        if (!$bookingRow) {
            http_response_code(404);
            echo 'Booking not found';
            return;
        }

        $folio = $pdo->prepare("SELECT id, balance, created_at FROM folios WHERE booking_id = :b LIMIT 1");
        $folio->execute(['b' => $bookingId]);
        $folioRow = $folio->fetch(PDO::FETCH_ASSOC);
        $folioId = $folioRow['id'] ?? null;

        $allCustomers = $pdo->query("SELECT id, name, phone FROM customers ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

        $message = null;
        $error = null;

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $action = $_POST['action'] ?? 'add_payment';
            try {
                if ($action === 'add_payment') {
                    $amount = (float) ($_POST['amount'] ?? 0);
                    $method = $_POST['method'] ?? 'cash';
                    $note = trim($_POST['note'] ?? '');
                    if ($folioId === null) {
                        throw new RuntimeException('Folio not found for booking.');
                    }
                    if ($amount <= 0) {
                        throw new RuntimeException('Payment amount must be > 0.');
                    }

                    // Credit Logic
                    if ($method === 'credit') {
                        $cid = (int) ($_POST['customer_id'] ?? 0);
                        if (!$cid)
                            throw new RuntimeException('Customer required for Credit settlement.');

                        $cust = $pdo->prepare("SELECT allow_credit, credit_limit, current_balance FROM customers WHERE id = :id");
                        $cust->execute(['id' => $cid]);
                        $cc = $cust->fetch(PDO::FETCH_ASSOC);

                        if (!$cc || !$cc['allow_credit'])
                            throw new RuntimeException('Customer not approved for credit.');

                        $newBal = $cc['current_balance'] + $amount;
                        if ($cc['credit_limit'] > 0 && $newBal > $cc['credit_limit']) {
                            throw new RuntimeException("Credit limit exceeded. Limit: {$cc['credit_limit']}");
                        }

                        $pdo->beginTransaction();
                        try {
                            $pdo->prepare("UPDATE customers SET current_balance = :b WHERE id = :id")
                                ->execute(['b' => $newBal, 'id' => $cid]);

                            $pdo->prepare("INSERT INTO credit_ledger (customer_id, type, amount, balance_after, note, created_by) VALUES (:cid, 'debit', :amt, :bal, :n, :uid)")
                                ->execute([
                                    'cid' => $cid,
                                    'amt' => $amount,
                                    'bal' => $newBal,
                                    'n' => "Folio Payment #" . $folioId,
                                    'uid' => Auth::user()->id
                                ]);
                        } catch (\Throwable $ex) {
                            $pdo->rollBack();
                            throw $ex;
                        }
                    }

                    $pdo->prepare("INSERT INTO folio_payments (folio_id, amount, method, note) VALUES (:f, :a, :m, :n)")
                        ->execute(['f' => $folioId, 'a' => $amount, 'm' => $method, 'n' => $note]);

                    if ($pdo->inTransaction())
                        $pdo->commit();

                    $message = 'Payment recorded.';
                } elseif ($action === 'add_charge') {
                    $amount = (float) ($_POST['amount'] ?? 0);
                    $note = trim($_POST['note'] ?? '');
                    $roomRef = trim($_POST['room_ref'] ?? 'MANUAL');

                    if ($amount <= 0 || $note === '') {
                        throw new RuntimeException('Amount and Note are required for charge.');
                    }

                    $pdo->prepare("INSERT INTO folio_charges (booking_id, folio_id, room_ref, amount, note) VALUES (:b, :f, :r, :a, :n)")
                        ->execute([
                            'b' => $bookingId,
                            'f' => $folioId,
                            'r' => $roomRef,
                            'a' => $amount,
                            'n' => $note
                        ]);
                    $message = 'Extra charge recorded.';
                }
            } catch (\Throwable $e) {
                if ($pdo->inTransaction())
                    $pdo->rollBack();
                $error = $e->getMessage();
            }
        }

        $charges = [];
        $chargesTotal = 0;
        if ($folioId) {
            $chargesStmt = $pdo->prepare("
                SELECT id, room_ref, amount, note, created_at
                FROM folio_charges
                WHERE folio_id = :f OR booking_id = :b
                ORDER BY created_at DESC
            ");
            $chargesStmt->execute(['f' => $folioId, 'b' => $bookingId]);
            $charges = $chargesStmt->fetchAll(PDO::FETCH_ASSOC);
            foreach ($charges as $c) {
                $chargesTotal += (float) $c['amount'];
            }
        }

        $payments = [];
        $paymentsTotal = 0;
        if ($folioId) {
            $pStmt = $pdo->prepare("SELECT id, amount, method, note, created_at FROM folio_payments WHERE folio_id = :f ORDER BY created_at DESC");
            $pStmt->execute(['f' => $folioId]);
            $payments = $pStmt->fetchAll(PDO::FETCH_ASSOC);
            foreach ($payments as $p) {
                $paymentsTotal += (float) $p['amount'];
            }
        }

        $balance = $chargesTotal - $paymentsTotal;

        $this->view('folio', [
            'title' => 'Folio',
            'booking' => $bookingRow,
            'folio' => $folioRow,
            'charges' => $charges,
            'payments' => $payments,
            'balance' => $balance,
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

        // Fetch bookings overlapping the window
        $stmt = $pdo->prepare("
            SELECT b.id, r.name AS room, b.guest_name, b.check_in, b.check_out, b.status
            FROM bookings b
            JOIN rooms r ON r.id = b.room_id
            WHERE b.check_out >= :start AND b.check_in <= :end
        ");
        $stmt->execute(['start' => $start->format('Y-m-d'), 'end' => $end->format('Y-m-d')]);
        $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Group by date
        $daysArr = [];
        for ($i = 0; $i < $days; $i++) {
            $d = (clone $start)->modify("+{$i} days");
            $key = $d->format('Y-m-d');
            $daysArr[$key] = [
                'date' => $d,
                'bookings' => [],
            ];
        }
        foreach ($bookings as $b) {
            $ci = new \DateTime($b['check_in']);
            $co = new \DateTime($b['check_out']);
            foreach ($daysArr as $k => &$day) {
                $current = $day['date'];
                if ($current >= $ci && $current < $co) {
                    $day['bookings'][] = $b;
                }
            }
            unset($day);
        }

        $prevDate = (clone $start)->modify('-30 days')->format('Y-m-d');
        $nextDate = (clone $start)->modify('+30 days')->format('Y-m-d');

        $this->view('rooms_calendar', [
            'title' => 'Rooms Calendar',
            'days' => $daysArr,
            'currentStart' => $start->format('Y-m-d'),
            'prevStart' => $prevDate,
            'nextStart' => $nextDate
        ]);
    }
    public function folioReceipt(): void
    {
        if (!Auth::check()) {
            $this->redirect('/login.php');
            return;
        }

        $pdo = Database::pdo();
        $bookingId = (int) ($_GET['booking_id'] ?? 0);
        if ($bookingId <= 0) {
            http_response_code(400);
            echo 'Missing booking_id';
            return;
        }

        $booking = $pdo->prepare("
            SELECT b.*, r.name AS room
            FROM bookings b
            JOIN rooms r ON r.id = b.room_id
            WHERE b.id = :id
            LIMIT 1
        ");
        $booking->execute(['id' => $bookingId]);
        $bookingRow = $booking->fetch(PDO::FETCH_ASSOC);

        if (!$bookingRow) {
            http_response_code(404);
            echo 'Booking not found';
            return;
        }

        $folio = $pdo->prepare("SELECT id, balance FROM folios WHERE booking_id = :b LIMIT 1");
        $folio->execute(['b' => $bookingId]);
        $folioRow = $folio->fetch(PDO::FETCH_ASSOC);
        $folioId = $folioRow['id'] ?? null;

        $charges = [];
        $chargesTotal = 0;
        $roomChargePosted = false;
        if ($folioId) {
            $chargesStmt = $pdo->prepare("
                SELECT id, room_ref, amount, note, created_at
                FROM folio_charges
                WHERE folio_id = :f OR booking_id = :b
                ORDER BY created_at ASC
            ");
            $chargesStmt->execute(['f' => $folioId, 'b' => $bookingId]);
            $charges = $chargesStmt->fetchAll(PDO::FETCH_ASSOC);
            foreach ($charges as $c) {
                $chargesTotal += (float) $c['amount'];
                if ($c['room_ref'] === 'ROOM') {
                    $roomChargePosted = true;
                }
            }
        }

        // If not posted, calculate dynamic room charge for "Full Bill"
        if (!$roomChargePosted) {
            $nights = (strtotime($bookingRow['check_out']) - strtotime($bookingRow['check_in'])) / 86400;
            $nights = max(1, (int) $nights);
            $subtotal = $bookingRow['nightly_rate'] * $nights;
            $tax = $subtotal * ($bookingRow['tax_rate'] / 100);
            $total = $subtotal + $tax;

            $charges[] = [
                'id' => 0,
                'room_ref' => 'ROOM',
                'amount' => $total,
                'note' => "Room stay {$nights} nights (ESTIMATED)",
                'created_at' => date('Y-m-d H:i:s')
            ];
            $chargesTotal += $total;
        }

        $payments = [];
        $paymentsTotal = 0;
        if ($folioId) {
            $pStmt = $pdo->prepare("SELECT id, amount, method, note, created_at FROM folio_payments WHERE folio_id = :f ORDER BY created_at ASC");
            $pStmt->execute(['f' => $folioId]);
            $payments = $pStmt->fetchAll(PDO::FETCH_ASSOC);
            foreach ($payments as $p) {
                $paymentsTotal += (float) $p['amount'];
            }
        }

        $this->view('folio_receipt', [
            'booking' => $bookingRow,
            'charges' => $charges,
            'payments' => $payments,
            'chargesTotal' => $chargesTotal,
            'paymentsTotal' => $paymentsTotal,
            'balance' => $chargesTotal - $paymentsTotal
        ]);
    }
}
