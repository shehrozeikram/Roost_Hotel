<?php

namespace App\Services;

use App\Core\Database;
use PDO;
use RuntimeException;

class StockService
{
    /**
     * Deduct ingredients for a recipe based on ordered quantity.
     * Assumes recipe ingredient units match item base unit (no conversion here).
     */
    public function deductForRecipe(int $recipeId, float $qty, int $locationId, string $reference): void
    {
        $pdo = Database::pdo();
        $isNested = $pdo->inTransaction();
        if (!$isNested) {
            $pdo->beginTransaction();
        }

        try {
            // Load recipe info (including output item)
            $stmt = $pdo->prepare('
                SELECT ri.item_id, ri.quantity as recipe_qty, ri.unit_id as recipe_unit_id, 
                       i.unit_id as item_unit_id, r.output_item_id, r.yield_qty, r.wastage_pct
                FROM recipe_items ri
                JOIN items i ON i.id = ri.item_id
                JOIN recipes r ON r.id = ri.recipe_id
                WHERE ri.recipe_id = :rid
            ');
            $stmt->execute(['rid' => $recipeId]);
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (!$rows) {
                throw new RuntimeException('Recipe has no ingredients.');
            }

            // Deduct ingredients
            foreach ($rows as $ing) {
                $qtyPerPortion = (float) $ing['recipe_qty'];

                // Convert recipe quantity to item's base stock unit
                $convertedQty = UnitConverter::convert($qtyPerPortion, (int) $ing['recipe_unit_id'], (int) $ing['item_unit_id']);

                $requiredQty = $convertedQty * $qty;
                $this->consumeStock((int) $ing['item_id'], $locationId, $requiredQty, $reference, 'issue', 'Recipe deduction');
            }

            // If this is a production recipe, add the output item
            $recipe = $rows[0];
            if (!empty($recipe['output_item_id'])) {
                $yield = (float) $recipe['yield_qty'] * $qty;
                $wastage = $yield * ((float) $recipe['wastage_pct'] / 100);
                $netYield = $yield - $wastage;

                $this->addStock((int) $recipe['output_item_id'], $locationId, $netYield, $reference, 'receipt', 'Production output');
            }

            if (!$isNested) {
                $pdo->commit();
            }
        } catch (\Throwable $e) {
            if (!$isNested && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Add stock for an item (e.g. from production or manual receipt).
     */
    public function addStock(int $itemId, int $locationId, float $quantity, string $reference, string $type = 'receipt', string $note = ''): void
    {
        $pdo = Database::pdo();

        // Calculate unit cost from ingredients if possible, or leave 0 for now
        $unitCost = 0;

        $stmt = $pdo->prepare('INSERT INTO stock_batches (item_id, location_id, quantity, unit_cost) VALUES (:i, :l, :q, :c)');
        $stmt->execute(['i' => $itemId, 'l' => $locationId, 'q' => $quantity, 'c' => $unitCost]);
        $batchId = (int) $pdo->lastInsertId();

        $ledger = $pdo->prepare('INSERT INTO stock_ledger (item_id, location_id, batch_id, change_qty, change_type, reference, note) VALUES (:i, :l, :b, :q, :t, :r, :n)');
        $ledger->execute([
            'i' => $itemId,
            'l' => $locationId,
            'b' => $batchId,
            'q' => $quantity,
            't' => $type,
            'r' => $reference,
            'n' => $note
        ]);
    }

    /**
     * Issue (deduct) a raw item quantity from stock.
     */
    public function issueItem(int $itemId, int $locationId, float $quantity, string $reference, string $note = 'Manual issue'): void
    {
        $pdo = Database::pdo();
        $isNested = $pdo->inTransaction();
        if (!$isNested) {
            $pdo->beginTransaction();
        }
        try {
            $this->consumeStock($itemId, $locationId, $quantity, $reference, 'adjustment', $note);
            if (!$isNested) {
                $pdo->commit();
            }
        } catch (\Throwable $e) {
            if (!$isNested && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Core stock consumption with FEFO.
     */
    private function consumeStock(int $itemId, int $locationId, float $requiredQty, string $reference, string $changeType = 'issue', string $note = ''): void
    {
        $pdo = Database::pdo();

        // Fetch batches FEFO (expiry first), then id
        $stmt = $pdo->prepare('
            SELECT id, quantity
            FROM stock_batches
            WHERE item_id = :item AND location_id = :loc AND quantity > 0
            ORDER BY (expires_at IS NULL), expires_at ASC, id ASC
            FOR UPDATE
        ');
        $stmt->execute(['item' => $itemId, 'loc' => $locationId]);
        $batches = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $remaining = $requiredQty;

        foreach ($batches as $batch) {
            if ($remaining <= 0) {
                break;
            }
            $available = (float) $batch['quantity'];
            $take = min($available, $remaining);

            // Update batch
            $update = $pdo->prepare('UPDATE stock_batches SET quantity = quantity - :q WHERE id = :id');
            $update->execute(['q' => $take, 'id' => $batch['id']]);

            // Ledger entry
            $ledger = $pdo->prepare('
                INSERT INTO stock_ledger (item_id, location_id, batch_id, change_qty, change_type, reference, note)
                VALUES (:item, :loc, :batch, :chg, :type, :ref, :note)
            ');
            $ledger->execute([
                'item' => $itemId,
                'loc' => $locationId,
                'batch' => $batch['id'],
                'chg' => -$take,
                'type' => $changeType,
                'ref' => $reference,
                'note' => $note,
            ]);

            $remaining -= $take;
        }

        if ($remaining > 0) {
            throw new RuntimeException('Insufficient stock for item ID ' . $itemId);
        }
    }
}
