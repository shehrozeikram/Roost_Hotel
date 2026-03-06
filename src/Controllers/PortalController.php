<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use PDO;
use RuntimeException;

class PortalController extends Controller
{
    public function index(): void
    {
        if (!Auth::check()) {
            $this->redirect('/login.php');
            return;
        }

        $pdo = Database::pdo();
        $user = Auth::user();

        // Auto-link: If user is not linked to staff, try to find a staff member with same name (case-insensitive)
        if ($user->staff_id === null) {
            // 1. Try name match (exact or partial)
            $stmt = $pdo->prepare("
                SELECT s.id FROM staff s 
                LEFT JOIN users u ON u.staff_id = s.id 
                WHERE (LOWER(TRIM(s.name)) = LOWER(TRIM(:n)) OR LOWER(TRIM(s.name)) LIKE LOWER(TRIM(:n2)))
                AND u.id IS NULL 
                LIMIT 2
            ");
            $name = trim($user->name);
            $stmt->execute(['n' => $name, 'n2' => "%$name%"]);
            $matches = $stmt->fetchAll(PDO::FETCH_COLUMN);

            // 2. Fallback: Role match if name match fails and user has a specific role
            if (count($matches) !== 1 && !empty($user->role)) {
                $stmt = $pdo->prepare("
                    SELECT s.id FROM staff s 
                    LEFT JOIN users u ON u.staff_id = s.id 
                    WHERE LOWER(TRIM(s.role)) = LOWER(TRIM(:r))
                    AND u.id IS NULL 
                    LIMIT 2
                ");
                $stmt->execute(['r' => $user->role]);
                $matches = $stmt->fetchAll(PDO::FETCH_COLUMN);
            }

            if (count($matches) === 1) {
                $foundId = (int) $matches[0];
                $pdo->prepare("UPDATE users SET staff_id = :sid WHERE id = :uid")
                    ->execute(['sid' => $foundId, 'uid' => $user->id]);

                // Refresh and redirect
                $_SESSION['message'] = 'Your account has been automatically linked to your staff profile: ' . $user->name;
                $this->redirect('/portal.php');
                return;
            }
        }

        $staffId = $user->staff_id;

        $message = $_SESSION['message'] ?? null;
        unset($_SESSION['message']);
        $error = null;

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && $staffId) {
            $action = $_POST['action'] ?? '';
            try {
                if ($action === 'request_leave') {
                    $start = $_POST['start_date'] ?? '';
                    $end = $_POST['end_date'] ?? '';
                    $note = trim($_POST['note'] ?? '');

                    if (!$start || !$end) {
                        throw new RuntimeException('Start and end dates are required.');
                    }

                    $pdo->prepare("INSERT INTO leave_requests (staff_id, start_date, end_date, note, status) VALUES (:s, :st, :en, :n, 'pending')")
                        ->execute(['s' => $staffId, 'st' => $start, 'en' => $end, 'n' => $note]);
                    $message = 'Your leave request has been submitted for approval.';
                }
            } catch (\Throwable $e) {
                $error = $e->getMessage();
            }
        }

        $staffRecord = null;
        $myLeaves = [];
        $myShifts = [];

        if ($staffId) {
            $stmt = $pdo->prepare("SELECT s.*, d.name as dept_name FROM staff s LEFT JOIN departments d ON d.id = s.department_id WHERE s.id = :id");
            $stmt->execute(['id' => $staffId]);
            $staffRecord = $stmt->fetch(PDO::FETCH_ASSOC);

            $lStmt = $pdo->prepare("SELECT * FROM leave_requests WHERE staff_id = :id ORDER BY created_at DESC LIMIT 10");
            $lStmt->execute(['id' => $staffId]);
            $myLeaves = $lStmt->fetchAll(PDO::FETCH_ASSOC);

            $sStmt = $pdo->prepare("SELECT * FROM shifts WHERE staff_id = :id ORDER BY clock_in DESC LIMIT 10");
            $sStmt->execute(['id' => $staffId]);
            $myShifts = $sStmt->fetchAll(PDO::FETCH_ASSOC);
        }

        $this->view('portal', [
            'title' => 'My Staff Portal',
            'staff' => $staffRecord,
            'leaves' => $myLeaves,
            'shifts' => $myShifts,
            'message' => $message,
            'error' => $error
        ]);
    }
}
