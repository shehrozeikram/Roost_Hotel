<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use PDO;
use RuntimeException;

class StaffController extends Controller
{
    public function index(): void
    {
        if (!Auth::check()) {
            $this->redirect('/login.php');
            return;
        }

        if (!Auth::can('staff')) {
            http_response_code(403);
            echo 'Forbidden: Staff access restricted.';
            exit;
        }

        $pdo = Database::pdo();
        $message = null;
        $error = null;

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $action = $_POST['action'] ?? '';
            try {
                if ($action === 'department') {
                    $name = trim($_POST['name'] ?? '');
                    if ($name === '') {
                        throw new RuntimeException('Department name is required.');
                    }
                    $pdo->prepare("INSERT INTO departments (name) VALUES (:n)")->execute(['n' => $name]);
                    $message = 'Department added.';
                } elseif ($action === 'staff') {
                    $name = trim($_POST['name'] ?? '');
                    $role = trim($_POST['role'] ?? '');
                    $salary = (float) ($_POST['base_salary'] ?? 0);
                    $phone = trim($_POST['phone'] ?? '');
                    $address = trim($_POST['address'] ?? '');
                    $joinDate = $_POST['join_date'] ?? date('Y-m-d');
                    $dept = trim($_POST['department'] ?? '');
                    $deptId = (int) ($_POST['department_id'] ?? 0);
                    if ($name === '') {
                        throw new RuntimeException('Name is required.');
                    }
                    $pdo->prepare("INSERT INTO staff (name, phone, address, join_date, role, base_salary, department, department_id) VALUES (:n, :ph, :adr, :jd, :r, :s, :d, :did)")
                        ->execute(['n' => $name, 'ph' => $phone, 'adr' => $address, 'jd' => $joinDate, 'r' => $role ?: null, 's' => $salary, 'd' => $dept ?: null, 'did' => $deptId ?: null]);
                    $message = 'Staff record created.';
                } elseif ($action === 'update_staff') {
                    $staffId = (int) ($_POST['staff_id'] ?? 0);
                    $name = trim($_POST['name'] ?? '');
                    $role = trim($_POST['role'] ?? '');
                    $salary = (float) ($_POST['base_salary'] ?? 0);
                    $phone = trim($_POST['phone'] ?? '');
                    $address = trim($_POST['address'] ?? '');
                    $joinDate = $_POST['join_date'] ?? '';
                    $dept = trim($_POST['department'] ?? '');
                    $deptId = (int) ($_POST['department_id'] ?? 0);
                    
                    if ($staffId <= 0 || $name === '') {
                        throw new RuntimeException('Staff ID and name are required.');
                    }
                    
                    $pdo->prepare("UPDATE staff SET name = :n, phone = :ph, address = :adr, join_date = :jd, role = :r, base_salary = :s, department = :d, department_id = :did WHERE id = :id")
                        ->execute(['n' => $name, 'ph' => $phone, 'adr' => $address, 'jd' => $joinDate, 'r' => $role ?: null, 's' => $salary, 'd' => $dept ?: null, 'did' => $deptId ?: null, 'id' => $staffId]);
                    $message = 'Staff record updated.';
                } elseif ($action === 'roster') {
                    $staffId = (int) ($_POST['staff_id'] ?? 0);
                    $date = $_POST['work_date'] ?? '';
                    $start = $_POST['start_time'] ?? '';
                    $end = $_POST['end_time'] ?? '';
                    if ($staffId <= 0 || !$date || !$start || !$end) {
                        throw new RuntimeException('Staff, date, start and end times are required.');
                    }
                    $pdo->prepare("INSERT INTO rosters (staff_id, work_date, start_time, end_time) VALUES (:s, :d, :st, :en) ON DUPLICATE KEY UPDATE start_time=VALUES(start_time), end_time=VALUES(end_time)")
                        ->execute(['s' => $staffId, 'd' => $date, 'st' => $start, 'en' => $end]);
                    $message = 'Roster updated.';
                } elseif ($action === 'clock') {
                    $staffId = (int) ($_POST['staff_id'] ?? 0);
                    $dir = $_POST['direction'] ?? 'in';
                    if ($staffId <= 0) {
                        throw new RuntimeException('Select a staff member.');
                    }
                    if ($dir === 'in') {
                        $pdo->prepare("INSERT INTO shifts (staff_id, clock_in, marked_by_user_id) VALUES (:s, NOW(), :m)")
                            ->execute(['s' => $staffId, 'm' => Auth::user()->id]);
                        $message = 'Clock-in recorded.';
                    } else {
                        $pdo->prepare("UPDATE shifts SET clock_out = NOW(), marked_by_user_id = :m WHERE staff_id = :s AND clock_out IS NULL ORDER BY clock_in DESC LIMIT 1")
                            ->execute(['s' => $staffId, 'm' => Auth::user()->id]);
                        $message = 'Clock-out recorded.';
                    }
                } elseif ($action === 'leave') {
                    $staffId = (int) ($_POST['staff_id'] ?? 0);
                    $leaveTypeId = (int) ($_POST['leave_type_id'] ?? 0);
                    $start = $_POST['start_date'] ?? '';
                    $end = $_POST['end_date'] ?? '';
                    $note = trim($_POST['note'] ?? '');
                    if ($staffId <= 0 || !$start || !$end) {
                        throw new RuntimeException('Staff and start/end dates required.');
                    }
                    $daysCount = (int) ((strtotime($end) - strtotime($start)) / 86400) + 1;
                    
                    // Check if leave_types table exists
                    $hasLeaveTypes = false;
                    try {
                        $pdo->query("SELECT 1 FROM leave_types LIMIT 1");
                        $hasLeaveTypes = true;
                    } catch (\PDOException $e) {
                        $hasLeaveTypes = false;
                    }
                    
                    if ($hasLeaveTypes && $leaveTypeId > 0) {
                        $pdo->prepare("INSERT INTO leave_requests (staff_id, leave_type_id, start_date, end_date, days_count, note) VALUES (:s, :lt, :st, :en, :dc, :n)")
                            ->execute(['s' => $staffId, 'lt' => $leaveTypeId, 'st' => $start, 'en' => $end, 'dc' => $daysCount, 'n' => $note]);
                    } else {
                        // Fallback if leave_types table doesn't exist
                        $pdo->prepare("INSERT INTO leave_requests (staff_id, start_date, end_date, note) VALUES (:s, :st, :en, :n)")
                            ->execute(['s' => $staffId, 'st' => $start, 'en' => $end, 'n' => $note]);
                    }
                    $message = 'Leave request added.';
                } elseif ($action === 'leave_status') {
                    $leaveId = (int) ($_POST['leave_id'] ?? 0);
                    $status = $_POST['status'] ?? 'pending';
                    if ($leaveId <= 0 || !in_array($status, ['pending', 'approved', 'rejected'], true)) {
                        throw new RuntimeException('Leave and valid status required.');
                    }
                    $pdo->beginTransaction();
                    
                    // Get leave details
                    $leave = $pdo->prepare("SELECT staff_id, leave_type_id, days_count, start_date, end_date FROM leave_requests WHERE id = :id");
                    $leave->execute(['id' => $leaveId]);
                    $leaveData = $leave->fetch(PDO::FETCH_ASSOC);
                    
                    if ($leaveData) {
                        $pdo->prepare("UPDATE leave_requests SET status = :st WHERE id = :id")
                            ->execute(['st' => $status, 'id' => $leaveId]);
                        
                        // Update leave balance if approved
                        if ($status === 'approved' && $leaveData['leave_type_id']) {
                            $year = (int) date('Y', strtotime($leaveData['start_date']));
                            $days = (int) $leaveData['days_count'];
                            
                            // Update or insert leave balance
                            $pdo->prepare("
                                INSERT INTO staff_leave_balance (staff_id, leave_type_id, year, used_days, balance_days)
                                VALUES (:s, :lt, :y, :u, -:u)
                                ON DUPLICATE KEY UPDATE 
                                    used_days = used_days + :u,
                                    balance_days = allocated_days - (used_days + :u)
                            ")->execute(['s' => $leaveData['staff_id'], 'lt' => $leaveData['leave_type_id'], 'y' => $year, 'u' => $days]);
                        }
                    }
                    
                    $pdo->commit();
                    $message = 'Leave status updated.';
                } elseif ($action === 'salary_payment') {
                    $staffId = (int) ($_POST['staff_id'] ?? 0);
                    $paymentMonth = $_POST['payment_month'] ?? date('Y-m-01');
                    $deductions = (float) ($_POST['deductions'] ?? 0);
                    $bonuses = (float) ($_POST['bonuses'] ?? 0);
                    $paymentDate = $_POST['payment_date'] ?? date('Y-m-d');
                    $paymentMethod = $_POST['payment_method'] ?? 'bank_transfer';
                    $note = trim($_POST['note'] ?? '');
                    
                    if ($staffId <= 0) {
                        throw new RuntimeException('Staff member is required.');
                    }
                    
                    // Get staff details
                    $staff = $pdo->prepare("SELECT base_salary, join_date FROM staff WHERE id = :id");
                    $staff->execute(['id' => $staffId]);
                    $staffData = $staff->fetch(PDO::FETCH_ASSOC);
                    
                    if (!$staffData) {
                        throw new RuntimeException('Staff member not found.');
                    }
                    
                    $baseSalary = (float) $staffData['base_salary'];
                    $joinDate = $staffData['join_date'];
                    
                    // Calculate pro-rated salary based on joining date
                    $monthStart = date('Y-m-01', strtotime($paymentMonth));
                    $monthEnd = date('Y-m-t', strtotime($paymentMonth));
                    $daysInMonth = (int) date('t', strtotime($paymentMonth));
                    
                    // If joined during the month, calculate days worked
                    $workStartDate = max($monthStart, $joinDate);
                    $daysWorked = (int) ((strtotime($monthEnd) - strtotime($workStartDate)) / 86400) + 1;
                    if ($daysWorked > $daysInMonth) $daysWorked = $daysInMonth;
                    
                    $proRatedAmount = ($baseSalary / $daysInMonth) * $daysWorked;
                    $netAmount = $proRatedAmount - $deductions + $bonuses;
                    
                    if ($netAmount < 0) {
                        $errorDetails = sprintf(
                            'Net amount cannot be negative. Calculation: Pro-rated (Rs %.2f) - Deductions (Rs %.2f) + Bonuses (Rs %.2f) = Rs %.2f. ' .
                            'Please adjust deductions or bonuses.',
                            $proRatedAmount, $deductions, $bonuses, $netAmount
                        );
                        throw new RuntimeException($errorDetails);
                    }
                    
                    $pdo->beginTransaction();
                    
                    // Record salary payment
                    $pdo->prepare("
                        INSERT INTO salary_payments (staff_id, payment_month, base_salary, days_worked, days_in_month, pro_rated_amount, deductions, bonuses, net_amount, payment_date, payment_method, note)
                        VALUES (:s, :pm, :bs, :dw, :dim, :pr, :ded, :bon, :net, :pd, :pmeth, :n)
                    ")->execute([
                        's' => $staffId,
                        'pm' => $monthStart,
                        'bs' => $baseSalary,
                        'dw' => $daysWorked,
                        'dim' => $daysInMonth,
                        'pr' => $proRatedAmount,
                        'ded' => $deductions,
                        'bon' => $bonuses,
                        'net' => $netAmount,
                        'pd' => $paymentDate,
                        'pmeth' => $paymentMethod,
                        'n' => $note
                    ]);
                    
                    $salaryPaymentId = (int) $pdo->lastInsertId();
                    
                    // Create expense entry for P&L
                    $salaryCategoryId = $pdo->query("SELECT id FROM expense_categories WHERE name = 'Staff Salaries' LIMIT 1")->fetchColumn();
                    if ($salaryCategoryId) {
                        $staffName = $pdo->query("SELECT name FROM staff WHERE id = {$staffId}")->fetchColumn();
                        $pdo->prepare("INSERT INTO expenses (category_id, amount, description, expense_date) VALUES (:c, :a, :d, :dt)")
                            ->execute([
                                'c' => (int)$salaryCategoryId,
                                'a' => $netAmount,
                                'd' => "Salary payment for {$staffName} - " . date('F Y', strtotime($paymentMonth)),
                                'dt' => $paymentDate
                            ]);
                        $expenseId = (int) $pdo->lastInsertId();
                        
                        // Link expense to salary payment
                        $pdo->prepare("UPDATE salary_payments SET expense_id = :e WHERE id = :id")
                            ->execute(['e' => $expenseId, 'id' => $salaryPaymentId]);
                    }
                    
                    $pdo->commit();
                    $message = "Salary payment recorded. Net amount: Rs " . number_format($netAmount, 2);
                }
            } catch (\Throwable $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                $error = $e->getMessage();
            }
        }

        $staff = $pdo->query("SELECT s.*, d.name AS dept_name FROM staff s LEFT JOIN departments d ON d.id = s.department_id ORDER BY s.name ASC")->fetchAll(PDO::FETCH_ASSOC);
        $shifts = $pdo->query("
            SELECT sh.id, sh.staff_id, st.name, sh.clock_in, sh.clock_out,
                   u.name AS auditor_name,
                   ros.start_time AS scheduled_start,
                   CASE WHEN TIME(sh.clock_in) > DATE_ADD(ros.start_time, INTERVAL 15 MINUTE) THEN 1 ELSE 0 END AS is_late
            FROM shifts sh
            JOIN staff st ON st.id = sh.staff_id
            LEFT JOIN users u ON u.id = sh.marked_by_user_id
            LEFT JOIN rosters ros ON ros.staff_id = sh.staff_id AND ros.work_date = DATE(sh.clock_in)
            ORDER BY sh.clock_in DESC
            LIMIT 20
        ")->fetchAll(PDO::FETCH_ASSOC);

        $rosters = $pdo->query("
            SELECT r.*, st.name AS staff_name
            FROM rosters r
            JOIN staff st ON st.id = r.staff_id
            WHERE r.work_date >= CURDATE()
            ORDER BY r.work_date ASC, r.start_time ASC
            LIMIT 20
        ")->fetchAll(PDO::FETCH_ASSOC);

        $departments = $pdo->query("SELECT * FROM departments ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
        
        // Check if leave_types table exists, if not return empty array
        $leaveTypes = [];
        try {
            $leaveTypes = $pdo->query("SELECT * FROM leave_types ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            // Table doesn't exist yet - migration needs to be run
            $leaveTypes = [];
        }
        // Get leaves with leave type info if table exists
        $leaves = [];
        try {
            $leaves = $pdo->query("
                SELECT lr.id, lr.staff_id, lr.start_date, lr.end_date, lr.status, lr.note, lr.days_count, lr.created_at, 
                       st.name, lt.name AS leave_type_name, lt.is_paid
                FROM leave_requests lr
                JOIN staff st ON st.id = lr.staff_id
                LEFT JOIN leave_types lt ON lt.id = lr.leave_type_id
                ORDER BY lr.created_at DESC
                LIMIT 50
            ")->fetchAll(PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            // Fallback to basic query if leave_types or days_count column doesn't exist
            try {
                $leaves = $pdo->query("
                    SELECT lr.id, lr.staff_id, lr.start_date, lr.end_date, lr.status, lr.note, 
                           DATEDIFF(lr.end_date, lr.start_date) + 1 AS days_count, lr.created_at, 
                           st.name, NULL AS leave_type_name, NULL AS is_paid
                    FROM leave_requests lr
                    JOIN staff st ON st.id = lr.staff_id
                    ORDER BY lr.created_at DESC
                    LIMIT 50
                ")->fetchAll(PDO::FETCH_ASSOC);
            } catch (\PDOException $e2) {
                // Ultimate fallback - just basic columns
                $leaves = $pdo->query("
                    SELECT lr.id, lr.staff_id, lr.start_date, lr.end_date, lr.status, lr.note, 
                           DATEDIFF(lr.end_date, lr.start_date) + 1 AS days_count, lr.created_at, 
                           st.name, NULL AS leave_type_name, NULL AS is_paid
                    FROM leave_requests lr
                    JOIN staff st ON st.id = lr.staff_id
                    ORDER BY lr.created_at DESC
                    LIMIT 50
                ")->fetchAll(PDO::FETCH_ASSOC);
            }
        }
        
        // Get salary payments (if table exists)
        $salaryPayments = [];
        try {
            $salaryPayments = $pdo->query("
                SELECT sp.*, st.name AS staff_name
                FROM salary_payments sp
                JOIN staff st ON st.id = sp.staff_id
                ORDER BY sp.payment_month DESC, sp.created_at DESC
                LIMIT 20
            ")->fetchAll(PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            $salaryPayments = [];
        }
        
        // Get leave balances for current year (if tables exist)
        $leaveBalances = [];
        $currentYear = (int) date('Y');
        try {
            $leaveBalances = $pdo->query("
                SELECT slb.*, st.name AS staff_name, lt.name AS leave_type_name, lt.is_paid
                FROM staff_leave_balance slb
                JOIN staff st ON st.id = slb.staff_id
                JOIN leave_types lt ON lt.id = slb.leave_type_id
                WHERE slb.year = {$currentYear}
                ORDER BY st.name, lt.name
            ")->fetchAll(PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            $leaveBalances = [];
        }

        // Simple hours report (last 7 days)
        $hoursStmt = $pdo->query("
            SELECT st.id, st.name,
                   ROUND(SUM(TIMESTAMPDIFF(MINUTE, sh.clock_in, COALESCE(sh.clock_out, NOW())))/60, 2) AS hours
            FROM shifts sh
            JOIN staff st ON st.id = sh.staff_id
            WHERE sh.clock_in >= DATE_SUB(NOW(), INTERVAL 7 DAY)
            GROUP BY st.id, st.name
        ");
        $hours = $hoursStmt->fetchAll(PDO::FETCH_ASSOC);

        $openShifts = (int) ($pdo->query("SELECT COUNT(*) FROM shifts WHERE clock_out IS NULL")->fetchColumn() ?: 0);

        $this->view('staff', [
            'title' => 'Staff & Attendance',
            'staff' => $staff,
            'shifts' => $shifts,
            'rosters' => $rosters,
            'departments' => $departments,
            'leaveTypes' => $leaveTypes,
            'leaves' => $leaves,
            'salaryPayments' => $salaryPayments,
            'leaveBalances' => $leaveBalances,
            'hours' => $hours,
            'openShifts' => $openShifts,
            'message' => $message,
            'error' => $error,
        ]);
    }

    public function register(): void
    {
        if (!Auth::check()) {
            $this->redirect('/login.php');
            return;
        }

        if (!Auth::can('staff')) {
            http_response_code(403);
            echo 'Forbidden: Access restricted.';
            exit;
        }

        $pdo = Database::pdo();
        $month = $_GET['month'] ?? date('Y-m');
        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, (int)date('m', strtotime($month)), (int)date('Y', strtotime($month)));
        
        $staff = $pdo->query("SELECT id, name FROM staff ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
        
        $start = $month . '-01 00:00:00';
        $end = $month . '-' . $daysInMonth . ' 23:59:59';

        // Fetch shifts for the month
        $shiftStmt = $pdo->prepare("SELECT staff_id, DATE(clock_in) as date, clock_in, clock_out FROM shifts WHERE clock_in BETWEEN :s AND :e");
        $shiftStmt->execute(['s' => $start, 'e' => $end]);
        $shifts = $shiftStmt->fetchAll(PDO::FETCH_GROUP|PDO::FETCH_ASSOC);

        // Fetch leaves for the month
        $leaveStmt = $pdo->prepare("SELECT staff_id, start_date, end_date, status FROM leave_requests WHERE status='approved' AND (start_date <= :e AND end_date >= :s)");
        $leaveStmt->execute(['s' => $start, 'e' => $end]);
        $leavesRaw = $leaveStmt->fetchAll(PDO::FETCH_ASSOC);
        
        $leaves = [];
        foreach ($leavesRaw as $l) {
            $leaves[$l['staff_id']][] = $l;
        }

        // Fetch rosters for late check
        $rosterStmt = $pdo->prepare("SELECT staff_id, work_date, start_time FROM rosters WHERE work_date BETWEEN :s AND :e");
        $rosterStmt->execute(['s' => $start, 'e' => $end]);
        $rosters = [];
        foreach ($rosterStmt->fetchAll(PDO::FETCH_ASSOC) as $r) {
            $rosters[$r['staff_id']][$r['work_date']] = $r['start_time'];
        }

        $this->view('attendance_register', [
            'title' => 'Attendance Register',
            'staff' => $staff,
            'month' => $month,
            'daysInMonth' => $daysInMonth,
            'shifts' => $shifts,
            'leaves' => $leaves,
            'rosters' => $rosters
        ]);
    }
}
