<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use PDO;
use RuntimeException;

class CashController extends Controller
{
    public function index(): void
    {
        if (!Auth::check()) {
            $this->redirect('/login.php');
            return;
        }

        if (!Auth::can('cash')) {
            http_response_code(403);
            echo 'Forbidden: Cash Drawer access restricted.';
            exit;
        }

        $pdo = Database::pdo();
        $message = null;
        $error = null;

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $action = $_POST['action'] ?? '';
            try {
                if ($action === 'open') {
                    $opening = (float) ($_POST['opening_balance'] ?? 0);
                    $note = trim($_POST['note'] ?? '');
                    $pdo->prepare("INSERT INTO cash_drawers (opened_by, opening_balance, note) VALUES (1, :ob, :n)")
                        ->execute(['ob' => $opening, 'n' => $note]);
                    $message = 'Drawer opened.';
                } elseif ($action === 'close') {
                    $drawerId = (int) ($_POST['drawer_id'] ?? 0);
                    $closing = (float) ($_POST['closing_balance'] ?? 0);
                    $reason = trim($_POST['variance_reason'] ?? '');
                    if ($drawerId <= 0) {
                        throw new RuntimeException('No open drawer selected.');
                    }

                    // Calculate expected balance: Opening + Cash In - Cash Out + Cash Payments
                    $drawer = $pdo->prepare("SELECT opening_balance, opened_at FROM cash_drawers WHERE id = :id");
                    $drawer->execute(['id' => $drawerId]);
                    $d = $drawer->fetch();
                    
                    $mStmt = $pdo->prepare("SELECT direction, SUM(amount) as total FROM cash_movements WHERE drawer_id = :id GROUP BY direction");
                    $mStmt->execute(['id' => $drawerId]);
                    $moms = $mStmt->fetchAll(PDO::FETCH_KEY_PAIR);
                    $cashIn = (float)($moms['in'] ?? 0);
                    $cashOut = (float)($moms['out'] ?? 0);

                    $pStmt = $pdo->prepare("SELECT SUM(amount) FROM payments WHERE method = 'cash' AND created_at >= :since");
                    $pStmt->execute(['since' => $d['opened_at']]);
                    $cashPay = (float)$pStmt->fetchColumn();

                    $expected = (float)$d['opening_balance'] + $cashIn - $cashOut + $cashPay;

                    $pdo->prepare("UPDATE cash_drawers SET closing_balance = :cb, expected_balance = :eb, variance_reason = :r, closed_at = NOW() WHERE id = :id AND closed_at IS NULL")
                        ->execute(['cb' => $closing, 'eb' => $expected, 'r' => $reason, 'id' => $drawerId]);
                    $message = 'Drawer closed. Expected: Rs ' . number_format($expected, 2) . ', Counted: Rs ' . number_format($closing, 2);
                } elseif ($action === 'move') {
                    $drawerId = (int) ($_POST['drawer_id'] ?? 0);
                    $dir = $_POST['direction'] ?? 'in';
                    $amount = (float) ($_POST['amount'] ?? 0);
                    $reason = trim($_POST['reason'] ?? '');
                    if ($drawerId <= 0 || $amount <= 0) {
                        throw new RuntimeException('Drawer and positive amount required.');
                    }
                    $pdo->prepare("INSERT INTO cash_movements (drawer_id, direction, amount, reason) VALUES (:d, :dir, :a, :r)")
                        ->execute(['d' => $drawerId, 'dir' => $dir, 'a' => $amount, 'r' => $reason]);
                    $message = 'Cash movement recorded.';
                }
            } catch (\Throwable $e) {
                $error = $e->getMessage();
            }
        }

        $openDrawer = $pdo->query("SELECT * FROM cash_drawers WHERE closed_at IS NULL ORDER BY opened_at DESC LIMIT 1")->fetch(PDO::FETCH_ASSOC);
        $recent = $pdo->query("SELECT * FROM cash_drawers ORDER BY opened_at DESC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);
        $movements = [];
        if ($openDrawer) {
            $stmt = $pdo->prepare("SELECT * FROM cash_movements WHERE drawer_id = :d ORDER BY created_at DESC");
            $stmt->execute(['d' => $openDrawer['id']]);
            $movements = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        $this->view('cash', [
            'title' => 'Cash Drawer',
            'openDrawer' => $openDrawer,
            'recent' => $recent,
            'movements' => $movements,
            'message' => $message,
            'error' => $error,
        ]);
    }

    public function zReport(): void
    {
        if (!Auth::check()) {
            $this->redirect('/login.php');
            return;
        }

        $pdo = Database::pdo();
        $drawerId = (int) ($_GET['id'] ?? 0);
        if ($drawerId <= 0) {
            $this->redirect('/cash.php');
            return;
        }

        $drawer = $pdo->prepare("SELECT * FROM cash_drawers WHERE id = :id");
        $drawer->execute(['id' => $drawerId]);
        $d = $drawer->fetch(PDO::FETCH_ASSOC);

        if (!$d) {
            $this->redirect('/cash.php');
            return;
        }

        $movements = $pdo->prepare("SELECT * FROM cash_movements WHERE drawer_id = :id ORDER BY created_at ASC");
        $movements->execute(['id' => $drawerId]);
        $moveList = $movements->fetchAll(PDO::FETCH_ASSOC);

        $end = $d['closed_at'] ?: date('Y-m-d H:i:s');
        $payments = $pdo->prepare("SELECT method, SUM(amount) as total, COUNT(*) as count FROM payments WHERE created_at BETWEEN :s AND :e GROUP BY method");
        $payments->execute(['s' => $d['opened_at'], 'e' => $end]);
        $paySummary = $payments->fetchAll(PDO::FETCH_ASSOC);

        $this->view('z_report', [
            'title' => 'Z-Report: Drawer #' . $drawerId,
            'drawer' => $d,
            'movements' => $moveList,
            'payments' => $paySummary,
        ]);
    }
}
