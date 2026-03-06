<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Services\StockService;
use PDO;
use RuntimeException;

class ProductionController extends Controller
{
    public function index(): void
    {
        if (!Auth::check()) {
            $this->redirect('/login.php');
            return;
        }

        if (!Auth::can('kitchen')) {
            http_response_code(403);
            echo 'Forbidden: Production access restricted.';
            exit;
        }

        $pdo = Database::pdo();
        $stock = new StockService();
        $message = null;
        $error = null;

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $recipeId = (int) ($_POST['recipe_id'] ?? 0);
            $qty = (float) ($_POST['qty'] ?? 0);
            $locationId = (int) ($_POST['location_id'] ?? 0);
            $note = trim($_POST['note'] ?? '');

            try {
                if ($recipeId <= 0 || $qty <= 0 || $locationId <= 0) {
                    throw new RuntimeException('Recipe, location, and quantity are required.');
                }

                $stock->deductForRecipe($recipeId, $qty, $locationId, 'PROD-' . date('YmdHis'));
                $message = 'Production batch completed successfully.';
            } catch (\Throwable $e) {
                $error = $e->getMessage();
            }
        }

        // Only show recipes that produce an item (output_item_id is not null)
        $recipes = $pdo->query("
            SELECT r.id, r.name, i.name AS output_item, u.symbol AS unit
            FROM recipes r
            JOIN items i ON i.id = r.output_item_id
            JOIN units u ON u.id = i.unit_id
            ORDER BY r.name ASC
        ")->fetchAll(PDO::FETCH_ASSOC);

        $locations = $pdo->query("SELECT id, name FROM stock_locations ORDER BY (name = 'Kitchen') DESC, name ASC")->fetchAll(PDO::FETCH_ASSOC);

        $recent = $pdo->query("
            SELECT sl.id, i.name AS item_name, sl.change_qty, sl.created_at, l.name AS location_name, sl.reference
            FROM stock_ledger sl
            JOIN items i ON i.id = sl.item_id
            JOIN stock_locations l ON l.id = sl.location_id
            WHERE sl.change_type = 'receipt' AND sl.note = 'Production output'
            ORDER BY sl.created_at DESC
            LIMIT 10
        ")->fetchAll(PDO::FETCH_ASSOC);

        // Suggested batches based on kitchen par levels
        $suggested = $pdo->query("
            SELECT r.id AS recipe_id, r.name AS recipe_name, i.name AS output_item, i.kitchen_par_qty, u.symbol,
                   COALESCE(SUM(b.quantity), 0) AS on_hand
            FROM recipes r
            JOIN items i ON i.id = r.output_item_id
            JOIN units u ON u.id = i.unit_id
            LEFT JOIN stock_batches b ON b.item_id = i.id
            GROUP BY r.id, r.name, i.name, i.kitchen_par_qty, u.symbol
            HAVING i.kitchen_par_qty > 0 AND on_hand < i.kitchen_par_qty
            ORDER BY (i.kitchen_par_qty - on_hand) DESC
        ")->fetchAll(PDO::FETCH_ASSOC);

        $this->view('production', [
            'title' => 'Production Batches',
            'recipes' => $recipes,
            'locations' => $locations,
            'recent' => $recent,
            'suggested' => $suggested,
            'message' => $message,
            'error' => $error,
        ]);
    }
}
