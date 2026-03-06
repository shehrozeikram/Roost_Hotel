<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use PDO;

class PrepController extends Controller
{
    public function index(): void
    {
        if (!Auth::check()) {
            $this->redirect('/login.php');
            return;
        }

        if (!Auth::can('kitchen')) {
            http_response_code(403);
            echo 'Forbidden: Prep access restricted.';
            exit;
        }

        $pdo = Database::pdo();
        
        $forecast = $_POST['forecast'] ?? []; // recipe_id => qty
        $results = [];
        $totalIngredients = [];

        if (!empty($forecast)) {
            foreach ($forecast as $rid => $qty) {
                $qty = (float) $qty;
                if ($qty <= 0) continue;

                $rid = (int) $rid;
                
                // Get recipe details and ingredients
                $stmt = $pdo->prepare("
                    SELECT r.name AS recipe_name, i.name AS item_name, i.id AS item_id, ri.quantity, u.symbol
                    FROM recipe_items ri
                    JOIN recipes r ON r.id = ri.recipe_id
                    JOIN items i ON i.id = ri.item_id
                    JOIN units u ON u.id = ri.unit_id
                    WHERE ri.recipe_id = :rid
                ");
                $stmt->execute(['rid' => $rid]);
                $ingredients = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if ($ingredients) {
                    foreach ($ingredients as $ing) {
                        $needed = $ing['quantity'] * $qty;
                        $itemId = $ing['item_id'];
                        
                        if (!isset($totalIngredients[$itemId])) {
                            $totalIngredients[$itemId] = [
                                'name' => $ing['item_name'],
                                'needed' => 0,
                                'symbol' => $ing['symbol'],
                                'on_hand' => 0
                            ];
                        }
                        $totalIngredients[$itemId]['needed'] += $needed;
                    }
                }
            }

            // Fetch on-hand stock for needed items
            if (!empty($totalIngredients)) {
                $itemIds = array_keys($totalIngredients);
                $in = implode(',', array_fill(0, count($itemIds), '?'));
                $stockStmt = $pdo->prepare("
                    SELECT item_id, SUM(quantity) AS total
                    FROM stock_batches
                    WHERE item_id IN ($in)
                    GROUP BY item_id
                ");
                $stockStmt->execute($itemIds);
                foreach ($stockStmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
                    $totalIngredients[$row['item_id']]['on_hand'] = (float)$row['total'];
                }
            }
        }

        $recipes = $pdo->query("SELECT id, name FROM recipes ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

        $this->view('prep', [
            'title' => 'Kitchen Prep Sheets',
            'recipes' => $recipes,
            'forecast' => $forecast,
            'totalIngredients' => $totalIngredients,
        ]);
    }
}
