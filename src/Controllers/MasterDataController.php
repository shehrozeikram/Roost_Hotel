<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use PDO;
use RuntimeException;

class MasterDataController extends Controller
{
    public function recipes(): void
    {
        Auth::requireRole(['admin', 'chef']);
        $pdo = Database::pdo();
        $message = null;
        $error = null;

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $action = $_POST['action'] ?? '';
            try {
                if ($action === 'create_recipe') {
                    $name = trim($_POST['name'] ?? '');
                    $station = $_POST['station'] ?? 'Main Kitchen';
                    $yieldQty = (float) ($_POST['yield_qty'] ?? 1);
                    $yieldUnitId = (int) ($_POST['yield_unit_id'] ?? 0);
                    $price = (float) ($_POST['price'] ?? 0);
                    $isActive = isset($_POST['is_active']) ? 1 : 0;
                    $outputItemId = (int) ($_POST['output_item_id'] ?? 0) ?: null;

                    // Handle image upload
                    $uploadedImage = $this->handleImageUpload($_FILES['image_file'] ?? null);
                    $imageUrl = $uploadedImage ?: (trim($_POST['image_url'] ?? '/images/dish.jpg') ?: '/images/dish.jpg');

                    if ($name === '' || $yieldUnitId <= 0) {
                        throw new RuntimeException('Recipe name and yield unit are required.');
                    }

                    $sortOrder = (int) ($_POST['sort_order'] ?? 0);

                    $pdo->prepare("INSERT INTO recipes (name, station, image_url, yield_qty, yield_unit_id, price, is_active, output_item_id, sort_order) VALUES (:n, :s, :img, :yq, :yu, :p, :a, :oi, :so)")
                        ->execute(['n' => $name, 's' => $station, 'img' => $imageUrl, 'yq' => $yieldQty, 'yu' => $yieldUnitId, 'p' => $price, 'a' => $isActive, 'oi' => $outputItemId, 'so' => $sortOrder]);

                    $recipeId = (int) $pdo->lastInsertId();

                    // Audit Log
                    $pdo->prepare("INSERT INTO pos_audit_log (user_id, action, details) VALUES (:u, 'CREATE_RECIPE', :d)")
                        ->execute(['u' => Auth::user()->id, 'd' => "Created recipe #$recipeId: $name"]);

                    $message = 'Recipe created.';
                } elseif ($action === 'add_ingredient') {
                    $recipeId = (int) ($_POST['recipe_id'] ?? 0);
                    $itemId = (int) ($_POST['item_id'] ?? 0);
                    $qty = (float) ($_POST['quantity'] ?? 0);
                    $unitId = (int) ($_POST['unit_id'] ?? 0);

                    if ($recipeId <= 0 || $itemId <= 0 || $qty <= 0 || $unitId <= 0) {
                        throw new RuntimeException('All ingredient fields are required.');
                    }

                    $pdo->prepare("INSERT INTO recipe_items (recipe_id, item_id, quantity, unit_id) VALUES (:r, :i, :q, :u)")
                        ->execute(['r' => $recipeId, 'i' => $itemId, 'q' => $qty, 'u' => $unitId]);

                    // Audit Log
                    $pdo->prepare("INSERT INTO pos_audit_log (user_id, action, details) VALUES (:u, 'ADD_INGREDIENT', :d)")
                        ->execute(['u' => Auth::user()->id, 'd' => "Added item #$itemId (qty $qty) to recipe #$recipeId"]);

                    $message = 'Ingredient added to recipe.';
                } elseif ($action === 'remove_ingredient') {
                    $id = (int) ($_POST['ingredient_id'] ?? 0);
                    if ($id > 0) {
                        // Get details before deleting for audit
                        $old = $pdo->prepare("SELECT recipe_id, item_id, quantity FROM recipe_items WHERE id = :id");
                        $old->execute(['id' => $id]);
                        $o = $old->fetch();

                        $pdo->prepare("DELETE FROM recipe_items WHERE id = :id")->execute(['id' => $id]);

                        // Audit Log
                        $pdo->prepare("INSERT INTO pos_audit_log (user_id, action, details) VALUES (:u, 'REMOVE_INGREDIENT', :d)")
                            ->execute(['u' => Auth::user()->id, 'd' => "Removed item #{$o['item_id']} from recipe #{$o['recipe_id']}"]);

                        $message = 'Ingredient removed.';
                    }
                } elseif ($action === 'update_ingredient') {
                    $id = (int) ($_POST['ingredient_id'] ?? 0);
                    $qty = (float) ($_POST['quantity'] ?? 0);
                    if ($id > 0 && $qty > 0) {
                        $pdo->prepare("UPDATE recipe_items SET quantity = :q WHERE id = :id")->execute(['q' => $qty, 'id' => $id]);

                        // Audit Log
                        $pdo->prepare("INSERT INTO pos_audit_log (user_id, action, details) VALUES (:u, 'UPDATE_INGREDIENT', :d)")
                            ->execute(['u' => Auth::user()->id, 'd' => "Updated ingredient ID #$id quantity to $qty"]);

                        $message = 'Quantity updated.';
                    }
                } elseif ($action === 'update_recipe') {
                    $id = (int) ($_POST['recipe_id'] ?? 0);
                    $name = trim($_POST['name'] ?? '');
                    $station = $_POST['station'] ?? 'Main Kitchen';
                    $yieldQty = (float) ($_POST['yield_qty'] ?? 1);
                    $yieldUnitId = (int) ($_POST['yield_unit_id'] ?? 0);
                    $price = (float) ($_POST['price'] ?? 0);
                    $isActive = isset($_POST['is_active']) ? 1 : 0;
                    $outputItemId = (int) ($_POST['output_item_id'] ?? 0) ?: null;

                    // Handle image upload - if a new file is uploaded, use it; otherwise keep the existing image
                    $uploadedImage = $this->handleImageUpload($_FILES['image_file'] ?? null);
                    $imageUrl = $uploadedImage ?: (trim($_POST['image_url'] ?? '/images/dish.jpg') ?: '/images/dish.jpg');

                    if ($id > 0 && $name !== '' && $yieldUnitId > 0) {
                        $sortOrder = (int) ($_POST['sort_order'] ?? 0);
                        $pdo->prepare("UPDATE recipes SET name = :n, station = :s, image_url = :img, yield_qty = :yq, yield_unit_id = :yu, price = :p, is_active = :a, output_item_id = :oi, sort_order = :so WHERE id = :id")
                            ->execute(['n' => $name, 's' => $station, 'img' => $imageUrl, 'yq' => $yieldQty, 'yu' => $yieldUnitId, 'p' => $price, 'a' => $isActive, 'oi' => $outputItemId, 'so' => $sortOrder, 'id' => $id]);

                        // Audit Log
                        $pdo->prepare("INSERT INTO pos_audit_log (user_id, action, details) VALUES (:u, 'UPDATE_RECIPE', :d)")
                            ->execute(['u' => Auth::user()->id, 'd' => "Updated recipe #$id details"]);

                        $message = 'Recipe details updated.';
                    }
                } elseif ($action === 'delete_recipe') {
                    $id = (int) ($_POST['recipe_id'] ?? 0);
                    if ($id > 0) {
                        // Check if this recipe is used in any orders
                        $stmt = $pdo->prepare("SELECT COUNT(*) FROM order_items WHERE recipe_id = :rid");
                        $stmt->execute(['rid' => $id]);
                        if ((int) $stmt->fetchColumn() > 0) {
                            throw new RuntimeException('Cannot delete a recipe that has been ordered. Please de-activate it instead (Note: Deactivation feature not yet implemented).');
                        }

                        // Get name for audit
                        $old = $pdo->prepare("SELECT name FROM recipes WHERE id = :id");
                        $old->execute(['id' => $id]);
                        $name = $old->fetchColumn();

                        // Delete recipe items first (BOM)
                        $pdo->prepare("DELETE FROM recipe_items WHERE recipe_id = :rid")->execute(['rid' => $id]);
                        // Delete recipe
                        $pdo->prepare("DELETE FROM recipes WHERE id = :id")->execute(['id' => $id]);

                        // Audit Log
                        $pdo->prepare("INSERT INTO pos_audit_log (user_id, action, details) VALUES (:u, 'DELETE_RECIPE', :d)")
                            ->execute(['u' => Auth::user()->id, 'd' => "Deleted recipe #$id: $name"]);

                        $message = 'Recipe deleted successfully.';
                    }
                } elseif ($action === 'reorder_recipes') {
                    $order = $_POST['order'] ?? [];
                    if (!empty($order) && is_array($order)) {
                        $pdo->beginTransaction();
                        try {
                            foreach ($order as $index => $id) {
                                $pdo->prepare("UPDATE recipes SET sort_order = :s WHERE id = :id")
                                    ->execute(['s' => $index, 'id' => (int) $id]);
                            }
                            $pdo->commit();
                            // No audit log per row for performance, maybe one for the whole action
                            $pdo->prepare("INSERT INTO pos_audit_log (user_id, action, details) VALUES (:u, 'REORDER_RECIPES', :d)")
                                ->execute(['u' => Auth::user()->id, 'd' => "Reordered " . count($order) . " menu items"]);
                            echo json_encode(['status' => 'success']);
                            exit;
                        } catch (\Throwable $e) {
                            $pdo->rollBack();
                            throw $e;
                        }
                    }
                }

            } catch (\Throwable $e) {
                $error = $e->getMessage();
            }
        }

        $recipes = $pdo->query("SELECT r.*, i.name as output_item_name, u.symbol as unit_symbol FROM recipes r LEFT JOIN items i ON i.id = r.output_item_id JOIN units u ON u.id = r.yield_unit_id ORDER BY r.sort_order ASC, r.name ASC")->fetchAll(PDO::FETCH_ASSOC);
        $units = $pdo->query("SELECT * FROM units ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
        $items = $pdo->query("SELECT * FROM items ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

        $this->view('manage_recipes', [
            'title' => 'Menu & Recipe Management',
            'recipes' => $recipes,
            'units' => $units,
            'items' => $items,
            'message' => $message,
            'error' => $error
        ]);
    }

    public function items(): void
    {
        Auth::requireRole(['admin', 'procurement', 'chef']);
        $pdo = Database::pdo();
        $message = null;
        $error = null;

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            try {
                $name = trim($_POST['name'] ?? '');
                $sku = trim($_POST['sku'] ?? '');
                $upc = trim($_POST['upc'] ?? '');
                $unitId = (int) ($_POST['unit_id'] ?? 0);
                $cat = trim($_POST['category'] ?? '');
                $min = (float) ($_POST['min_qty'] ?? 0);
                $max = (float) ($_POST['max_qty'] ?? 0);

                if ($name === '' || $unitId <= 0)
                    throw new RuntimeException('Name and Unit are required.');

                $pdo->prepare("INSERT INTO items (name, sku, upc, unit_id, category, min_qty, max_qty) VALUES (:n, :s, :up, :u, :c, :mi, :ma)")
                    ->execute(['n' => $name, 's' => $sku, 'up' => $upc, 'u' => $unitId, 'c' => $cat, 'mi' => $min, 'ma' => $max]);
                $message = 'Inventory item added.';
            } catch (\Throwable $e) {
                $error = $e->getMessage();
            }
        }

        $items = $pdo->query("SELECT i.*, u.name as unit_name FROM items i JOIN units u ON u.id = i.unit_id ORDER BY i.name ASC")->fetchAll(PDO::FETCH_ASSOC);
        $units = $pdo->query("SELECT * FROM units ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

        $this->view('manage_items', [
            'title' => 'Inventory Item Management',
            'items' => $items,
            'units' => $units,
            'message' => $message,
            'error' => $error
        ]);
    }

    public function tables(): void
    {
        Auth::requireRole(['admin', 'manager']);
        $pdo = Database::pdo();
        $message = null;
        $error = null;

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $action = $_POST['action'] ?? '';
            try {
                if ($action === 'create') {
                    $name = trim($_POST['name'] ?? '');
                    $seats = (int) ($_POST['seats'] ?? 4);

                    if ($name === '') {
                        throw new RuntimeException('Table name is required.');
                    }
                    if ($seats <= 0) {
                        throw new RuntimeException('Number of seats must be greater than 0.');
                    }

                    $pdo->prepare("INSERT INTO dining_tables (name, seats) VALUES (:n, :s)")
                        ->execute(['n' => $name, 's' => $seats]);
                    $message = 'Table added successfully.';
                } elseif ($action === 'update') {
                    $id = (int) ($_POST['table_id'] ?? 0);
                    $name = trim($_POST['name'] ?? '');
                    $seats = (int) ($_POST['seats'] ?? 4);

                    if ($id <= 0 || $name === '') {
                        throw new RuntimeException('Table ID and name are required.');
                    }
                    if ($seats <= 0) {
                        throw new RuntimeException('Number of seats must be greater than 0.');
                    }

                    $pdo->prepare("UPDATE dining_tables SET name = :n, seats = :s WHERE id = :id")
                        ->execute(['n' => $name, 's' => $seats, 'id' => $id]);
                    $message = 'Table updated successfully.';
                } elseif ($action === 'delete') {
                    $id = (int) ($_POST['table_id'] ?? 0);
                    if ($id <= 0) {
                        throw new RuntimeException('Table ID is required.');
                    }

                    // Check if table has any orders
                    $orderCount = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE table_id = :id");
                    $orderCount->execute(['id' => $id]);
                    if ((int) $orderCount->fetchColumn() > 0) {
                        throw new RuntimeException('Cannot delete table with existing orders. Please void or complete all orders first.');
                    }

                    $pdo->prepare("DELETE FROM dining_tables WHERE id = :id")->execute(['id' => $id]);
                    $message = 'Table deleted successfully.';
                }
            } catch (\Throwable $e) {
                $error = $e->getMessage();
            }
        }

        $tables = $pdo->query("
            SELECT t.*, 
                   COUNT(DISTINCT o.id) AS order_count,
                   SUM(CASE WHEN o.status IN ('open', 'sent') THEN 1 ELSE 0 END) AS open_orders
            FROM dining_tables t
            LEFT JOIN orders o ON o.table_id = t.id
            GROUP BY t.id, t.name, t.seats, t.created_at
            ORDER BY t.name ASC
        ")->fetchAll(PDO::FETCH_ASSOC);

        $this->view('manage_tables', [
            'title' => 'Dining Table Management',
            'tables' => $tables,
            'message' => $message,
            'error' => $error
        ]);
    }

    private function handleImageUpload(?array $file): ?string
    {
        if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($file['type'], $allowedTypes)) {
            throw new RuntimeException('Invalid image type. Only JPG, PNG, and WebP are allowed.');
        }

        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'recipe_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $uploadDir = __DIR__ . '/../../public/uploads/recipes/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
            return '/uploads/recipes/' . $filename;
        }

        return null;
    }
}
