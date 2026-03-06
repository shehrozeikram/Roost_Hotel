<div class="section-header">
    <h1 class="section-title">Menu & Recipe Setup</h1>
    <div style="display:flex; gap:12px; align-items:center;">
        <button class="btn" onclick="document.getElementById('create-recipe-modal').style.display='flex'">➕ Create New
            Menu Item</button>
        <div class="pill">Chef & Admin Only</div>
    </div>
</div>

<?php if (!empty($message)): ?>
    <div class="card"
        style="border-left:4px solid var(--success); margin-bottom:24px; background:#f0fdf4; color:#166534; font-weight:600;">
        <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="card"
        style="border-left:4px solid var(--danger); margin-bottom:24px; background:#fef2f2; color:#991b1b; font-weight:600;">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<!-- CREATE RECIPE MODAL -->
<div id="create-recipe-modal"
    style="position:fixed; inset:0; background:rgba(0,0,0,0.5); display:none; align-items:center; justify-content:center; z-index:100;">
    <div class="card" style="width:600px; max-height: 90vh; overflow-y: auto;">
        <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">🍳 Create New Menu Item</h2>
        <form method="post" action="/manage-recipes.php" enctype="multipart/form-data" style="display:grid; gap:16px;">
            <input type="hidden" name="action" value="create_recipe">
            <div class="input-group">
                <label>Dish Name</label>
                <input name="name" required placeholder="e.g. Special Mutton Karahi">
            </div>
            <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 12px;">
                <div class="input-group">
                    <label>Sale Price (POS)</label>
                    <input type="number" step="0.01" name="price" value="0.00" placeholder="0.00">
                </div>
                <div class="input-group">
                    <label>Upload Image</label>
                    <input type="file" name="image_file" accept="image/*" style="font-size: 12px;">
                    <input type="hidden" name="image_url" value="/images/dish.jpg">
                </div>
            </div>
            <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 12px;">
                <div class="input-group">
                    <label>Yield Unit</label>
                    <select name="yield_unit_id" required>
                        <?php foreach ($units as $u): ?>
                            <option value="<?= (int) $u['id'] ?>" <?= $u['symbol'] == 'pc' ? 'selected' : '' ?>>
                                <?= htmlspecialchars($u['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="input-group" style="display:flex; align-items:center; gap:8px;">
                <input type="checkbox" name="is_active" id="create-is-active" checked value="1"
                    style="width:20px; height:20px; cursor:pointer;">
                <label for="create-is-active" style="cursor:pointer; font-weight:700;">Show in POS</label>
            </div>
            <div style="display:flex; gap:12px; justify-content:flex-end; margin-top:10px;">
                <button type="button" class="btn" style="background:#64748b;"
                    onclick="document.getElementById('create-recipe-modal').style.display='none'">Cancel</button>
                <button class="btn" type="submit">Create Menu Item</button>
            </div>
        </form>
    </div>
</div>

<style>
    .drag-handle {
        cursor: grab;
        color: #94a3b8;
        font-size: 18px;
        padding: 0 8px;
    }

    .drag-handle:active {
        cursor: grabbing;
    }

    tr.dragging {
        opacity: 0.5;
        background: #f1f5f9;
        border: 2px dashed var(--accent);
    }

    .drop-target {
        border-top: 2px solid var(--accent);
    }
</style>

<div class="card">
    <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">📜 Recipe List & Ingredient Details</h2>
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th style="width:40px;"></th>
                    <th>Recipe Name</th>
                    <th>Station</th>
                    <th>Yield</th>
                    <th>Price</th>
                    <th>POS Status</th>
                    <th>Details / Ingredients</th>
                    <th style="text-align:right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recipes as $r): ?>
                    <?php
                    $stmtIng = \App\Core\Database::pdo()->prepare("
                            SELECT ri.id, i.name as item_name, ri.quantity, u.symbol 
                            FROM recipe_items ri 
                            JOIN items i ON i.id = ri.item_id 
                            JOIN units u ON u.id = ri.unit_id 
                            WHERE ri.recipe_id = :rid
                        ");
                    $stmtIng->execute(['rid' => $r['id']]);
                    $ingredientsList = $stmtIng->fetchAll(PDO::FETCH_ASSOC);
                    ?>
                    <tr draggable="true" data-id="<?= (int) $r['id'] ?>" class="recipe-row">
                        <td class="drag-handle" title="Drag to reorder">☰</td>
                        <td>
                            <div style="display:flex; align-items:center; gap:12px;">
                                <img src="<?= htmlspecialchars($r['image_url'] ?: '/images/dish.jpg') ?>"
                                    style="width:40px; height:40px; border-radius:50%; object-fit:cover; border:1px solid var(--border);"
                                    onerror="this.src='/images/dish.jpg'">
                                <div>
                                    <div style="font-weight:700;"><?= htmlspecialchars($r['name']) ?></div>
                                    <div class="muted" style="font-size:11px;">
                                        <?= $r['output_item_name'] ? 'Intermediate: ' . htmlspecialchars($r['output_item_name']) : 'Sales Item' ?>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td><span class="pill"><?= htmlspecialchars($r['station']) ?></span></td>
                        <td><?= number_format((float) $r['yield_qty'], 1) ?>     <?= htmlspecialchars($r['unit_symbol']) ?></td>
                        <td style="font-weight:700; color:var(--accent);">Rs. <?= number_format((float) $r['price'], 2) ?>
                        </td>
                        <td>
                            <?php if ($r['is_active']): ?>
                                <span class="pill" style="background:#dcfce7; color:#166534; border:1px solid #bbf7d0;">✅
                                    Visible</span>
                            <?php else: ?>
                                <span class="pill" style="background:#f1f5f9; color:#64748b; border:1px solid #e2e8f0;">🚫
                                    Hidden</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <details style="border: 1px solid var(--border); border-radius: 8px;">
                                <summary
                                    style="font-size: 12px; color: var(--accent); padding: 6px 10px; font-weight: 600;">
                                    View Ingredients (<?= count($ingredientsList) ?> items)
                                </summary>
                                <div style="padding: 10px; background: #f8fafc; border-top: 1px solid var(--border);">
                                    <!-- Add New Ingredient Form -->
                                    <div
                                        style="background: #fff; padding: 12px; border-radius: 8px; margin-bottom: 12px; border: 2px dashed var(--accent);">
                                        <div
                                            style="font-weight: 700; font-size: 12px; margin-bottom: 8px; color: var(--accent);">
                                            ➕ Add New Ingredient</div>
                                        <form method="post" action="/manage-recipes.php"
                                            style="display:grid; grid-template-columns: 2fr 1fr 1fr auto; gap:8px; align-items:end;">
                                            <input type="hidden" name="action" value="add_ingredient">
                                            <input type="hidden" name="recipe_id" value="<?= (int) $r['id'] ?>">
                                            <select name="item_id" required style="padding: 6px; font-size: 12px;">
                                                <option value="">Select Ingredient</option>
                                                <?php foreach ($items as $i): ?>
                                                    <option value="<?= (int) $i['id'] ?>"><?= htmlspecialchars($i['name']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <input type="number" step="0.001" name="quantity" required placeholder="Qty"
                                                style="padding: 6px; font-size: 12px; text-align:right;">
                                            <select name="unit_id" required style="padding: 6px; font-size: 12px;">
                                                <?php foreach ($units as $u): ?>
                                                    <option value="<?= (int) $u['id'] ?>"><?= htmlspecialchars($u['symbol']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <button type="submit" class="btn"
                                                style="padding: 6px 12px; font-size: 12px; white-space:nowrap;">Add</button>
                                        </form>
                                    </div>

                                    <?php if (empty($ingredientsList)): ?>
                                        <div class="muted" style="font-size: 12px; text-align:center; padding: 20px;">No
                                            ingredients defined. Add your first ingredient above.</div>
                                    <?php else: ?>
                                        <table
                                            style="font-size: 12px; background: transparent; width: 100%; border-collapse: collapse;">
                                            <thead>
                                                <tr style="border-bottom: 1px solid var(--border);">
                                                    <th style="text-align:left; padding: 6px 0; font-weight: 700;">Ingredient
                                                    </th>
                                                    <th style="text-align:right; padding: 6px 0; font-weight: 700;">Quantity
                                                    </th>
                                                    <th
                                                        style="text-align:center; padding: 6px 0; font-weight: 700; width: 80px;">
                                                        Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($ingredientsList as $ing): ?>
                                                    <tr style="border-bottom: 1px solid #e5e7eb;">
                                                        <td style="padding: 8px 0; font-weight: 600;">
                                                            <?= htmlspecialchars($ing['item_name']) ?>
                                                        </td>
                                                        <td style="padding: 8px 0; text-align: right;">
                                                            <form method="post" action="/manage-recipes.php"
                                                                style="display:flex; gap:6px; align-items:center; justify-content:flex-end;">
                                                                <input type="hidden" name="action" value="update_ingredient">
                                                                <input type="hidden" name="ingredient_id"
                                                                    value="<?= (int) $ing['id'] ?>">
                                                                <input type="number" step="0.001" name="quantity"
                                                                    value="<?= (float) $ing['quantity'] ?>"
                                                                    style="width:80px; padding:6px; font-size:12px; text-align:right; border:1px solid var(--border); border-radius:4px;">
                                                                <span class="muted"
                                                                    style="font-size:11px;"><?= htmlspecialchars($ing['symbol']) ?></span>
                                                                <button type="submit" class="pill"
                                                                    style="padding:4px 10px; font-size:11px; cursor:pointer; background:var(--accent); color:#fff; border:none;">Update</button>
                                                            </form>
                                                        </td>
                                                        <td style="padding: 8px 0; text-align: center;">
                                                            <form method="post" action="/manage-recipes.php"
                                                                onsubmit="return confirm('Remove <?= htmlspecialchars($ing['item_name']) ?> from this recipe?');"
                                                                style="display:inline;">
                                                                <input type="hidden" name="action" value="remove_ingredient">
                                                                <input type="hidden" name="ingredient_id"
                                                                    value="<?= (int) $ing['id'] ?>">
                                                                <button type="submit"
                                                                    style="background:var(--danger); color:#fff; border:none; padding:4px 8px; border-radius:4px; cursor:pointer; font-size:11px;"
                                                                    title="Delete">🗑️ Remove</button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    <?php endif; ?>
                                </div>
                            </details>
                        </td>
                        <td style="text-align:right;">
                            <div style="display:flex; gap:8px; justify-content:flex-end;">
                                <button class="pill" onclick="editRecipe(<?= htmlspecialchars(json_encode($r)) ?>)"
                                    style="cursor:pointer; background:var(--bg); border:1px solid var(--border);">Edit</button>
                                <form method="post" action="/manage-recipes.php"
                                    onsubmit="return confirm('Permanently delete this recipe?');" style="display:inline;">
                                    <input type="hidden" name="action" value="delete_recipe">
                                    <input type="hidden" name="recipe_id" value="<?= (int) $r['id'] ?>">
                                    <button type="submit" class="pill"
                                        style="cursor:pointer; background:var(--danger); color:#fff; border:none; padding:4px 10px;">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- EDIT RECIPE MODAL -->
<div id="edit-recipe-modal"
    style="position:fixed; inset:0; background:rgba(0,0,0,0.5); display:none; align-items:center; justify-content:center; z-index:100;">
    <div class="card" style="width:500px;">
        <h2 style="margin-top:0;">Edit Recipe</h2>
        <form method="post" action="/manage-recipes.php" enctype="multipart/form-data" style="display:grid; gap:16px;">
            <input type="hidden" name="action" value="update_recipe">
            <input type="hidden" name="recipe_id" id="edit-recipe-id">
            <div class="input-group">
                <label>Dish Name</label>
                <input name="name" id="edit-recipe-name" required>
            </div>
            <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 12px;">
                <div class="input-group">
                    <label>Station</label>
                    <select name="station" id="edit-recipe-station">
                        <option value="Main Kitchen">Main Kitchen</option>
                        <option value="Grill">Grill</option>
                        <option value="Curry">Curry</option>
                        <option value="Rice">Rice</option>
                        <option value="Fast Food">Fast Food</option>
                    </select>
                </div>
                <div class="input-group">
                    <label>Yield Qty</label>
                    <input type="number" step="0.001" name="yield_qty" id="edit-recipe-yield">
                </div>
            </div>
            <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 12px;">
                <div class="input-group">
                    <label>Sale Price (POS)</label>
                    <input type="number" step="0.01" name="price" id="edit-recipe-price">
                </div>
                <div class="input-group">
                    <label>Change Image</label>
                    <input type="file" name="image_file" accept="image/*" style="font-size: 12px;">
                    <div class="muted" style="font-size: 10px; margin-top: 4px;">Leave empty to keep current.</div>
                    <input type="hidden" name="image_url" id="edit-recipe-image">
                </div>
            </div>
            <div class="input-group" style="display:flex; align-items:center; gap:8px;">
                <input type="checkbox" name="is_active" id="edit-recipe-active" value="1"
                    style="width:20px; height:20px; cursor:pointer;">
                <label for="edit-recipe-active" style="cursor:pointer; font-weight:700;">Show in POS</label>
            </div>
            <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 12px;">
                <div class="input-group">
                    <label>Yield Unit</label>
                    <select name="yield_unit_id" id="edit-recipe-unit">
                        <?php foreach ($units as $u): ?>
                            <option value="<?= (int) $u['id'] ?>"><?= htmlspecialchars($u['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="input-group">
                    <label>Output Item</label>
                    <select name="output_item_id" id="edit-recipe-output">
                        <option value="">None (Sales Item)</option>
                        <?php foreach ($items as $i): ?>
                            <option value="<?= (int) $i['id'] ?>"><?= htmlspecialchars($i['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" class="btn" style="background:#64748b;"
                    onclick="document.getElementById('edit-recipe-modal').style.display='none'">Cancel</button>
                <button type="submit" class="btn">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
    function editRecipe(recipe) {
        document.getElementById('edit-recipe-id').value = recipe.id;
        document.getElementById('edit-recipe-name').value = recipe.name;
        document.getElementById('edit-recipe-station').value = recipe.station;
        document.getElementById('edit-recipe-yield').value = recipe.yield_qty;
        document.getElementById('edit-recipe-price').value = recipe.price;
        document.getElementById('edit-recipe-image').value = recipe.image_url || '/images/dish.jpg';
        document.getElementById('edit-recipe-active').checked = recipe.is_active == 1;
        document.getElementById('edit-recipe-unit').value = recipe.yield_unit_id;
        document.getElementById('edit-recipe-output').value = recipe.output_item_id || '';
        document.getElementById('edit-recipe-modal').style.display = 'flex';
    }

    // Drag and Drop Logic
    document.addEventListener('DOMContentLoaded', () => {
        const tableBody = document.querySelector('tbody');
        let dragSrcEl = null;

        const setupRow = (row) => {
            row.addEventListener('dragstart', function (e) {
                this.classList.add('dragging');
                dragSrcEl = this;
                e.dataTransfer.effectAllowed = 'move';
            }, false);

            row.addEventListener('dragover', function (e) {
                if (e.preventDefault) { e.preventDefault(); }
                e.dataTransfer.dropEffect = 'move';

                const target = e.target.closest('.recipe-row');
                if (target && target !== dragSrcEl) {
                    const rect = target.getBoundingClientRect();
                    const next = (e.clientY - rect.top) / (rect.bottom - rect.top) > 0.5;
                    tableBody.insertBefore(dragSrcEl, next ? target.nextSibling : target);
                }
                return false;
            }, false);

            row.addEventListener('drop', function (e) {
                if (e.stopPropagation) { e.stopPropagation(); }
                saveNewOrder();
                return false;
            }, false);

            row.addEventListener('dragend', function (e) {
                this.classList.remove('dragging');
                // Remove visual cues
                document.querySelectorAll('.recipe-row').forEach(r => r.classList.remove('drop-target'));
            }, false);
        };

        document.querySelectorAll('.recipe-row').forEach(setupRow);

        function saveNewOrder() {
            const order = Array.from(tableBody.querySelectorAll('.recipe-row')).map(row => row.dataset.id);
            const formData = new FormData();
            formData.append('action', 'reorder_recipes');
            order.forEach(id => formData.append('order[]', id));

            fetch('/manage-recipes.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        console.log('Order saved successfully');
                    }
                })
                .catch(error => console.error('Error saving order:', error));
        }
    });
</script>