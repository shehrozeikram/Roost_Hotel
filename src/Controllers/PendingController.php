<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use PDO;
use RuntimeException;

class PendingController extends Controller
{
    public function index(): void
    {
        if (!Auth::check()) {
            $this->redirect('/login.php');
            return;
        }

        $pdo = Database::pdo();
        $message = $_GET['message'] ?? null;
        $error = $_GET['error'] ?? null;

        // Fetch all "pending" payments
        // We need to join with orders/customers to get names and phone numbers
        $query = "
            SELECT 
                p.id as payment_id,
                p.amount,
                p.created_at,
                'POS' as source,
                o.id as reference_id,
                c.name as customer_name,
                c.phone as customer_phone
            FROM payments p
            JOIN orders o ON o.id = p.order_id
            LEFT JOIN customers c ON c.id = o.customer_id
            WHERE p.method = 'pending'
            
            UNION ALL
            
            SELECT 
                fp.id as payment_id,
                fp.amount,
                fp.created_at,
                'Folio' as source,
                fp.folio_id as reference_id,
                b.guest_name as customer_name,
                NULL as customer_phone -- phone not directly in bookings, could join with customers if linked
            FROM folio_payments fp
            JOIN folios f ON f.id = fp.folio_id
            JOIN bookings b ON b.id = f.booking_id
            WHERE fp.method = 'pending'
            
            UNION ALL
            
            SELECT 
                ep.id as payment_id,
                ep.amount,
                ep.created_at,
                'Event' as source,
                ep.event_id as reference_id,
                e.name as customer_name,
                NULL as customer_phone
            FROM event_payments ep
            JOIN events e ON e.id = ep.event_id
            WHERE ep.method = 'pending'
            
            ORDER BY created_at DESC
        ";

        $pendingBills = $pdo->query($query)->fetchAll(PDO::FETCH_ASSOC);

        $this->view('pending_bills', [
            'title' => 'Pending Bills',
            'pendingBills' => $pendingBills,
            'message' => $message,
            'error' => $error
        ]);
    }

    public function settle(): void
    {
        if (!Auth::check()) {
            $this->redirect('/login.php');
            return;
        }

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            $this->redirect('/pending-bills.php');
            return;
        }

        $pdo = Database::pdo();
        $paymentId = (int) ($_POST['payment_id'] ?? 0);
        $source = $_POST['source'] ?? '';
        $method = $_POST['settle_method'] ?? 'cash';

        if ($paymentId <= 0 || !in_array($source, ['POS', 'Folio', 'Event'])) {
            header("Location: /pending-bills.php?error=" . urlencode("Invalid settlement data."));
            exit;
        }

        try {
            $pdo->beginTransaction();

            $table = '';
            if ($source === 'POS')
                $table = 'payments';
            elseif ($source === 'Folio')
                $table = 'folio_payments';
            elseif ($source === 'Event')
                $table = 'event_payments';

            // Update the pending payment to the new method
            $stmt = $pdo->prepare("UPDATE {$table} SET method = :m, created_at = NOW() WHERE id = :id AND method = 'pending'");
            $stmt->execute(['m' => $method, 'id' => $paymentId]);

            if ($stmt->rowCount() === 0) {
                throw new RuntimeException("Pending bill not found or already settled.");
            }

            $pdo->commit();
            header("Location: /pending-bills.php?message=" . urlencode("Bill settled successfully via {$method}."));
            exit;
        } catch (\Throwable $e) {
            if ($pdo->inTransaction())
                $pdo->rollBack();
            header("Location: /pending-bills.php?error=" . urlencode($e->getMessage()));
            exit;
        }
    }
}
