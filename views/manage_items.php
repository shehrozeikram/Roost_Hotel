<div class="section-header">
    <h1 class="section-title">Inventory Item Setup</h1>
    <div class="pill">Procurement & Admin Only</div>
</div>

<?php if (!empty($message)): ?>
    <div class="card" style="border-left:4px solid var(--success); margin-bottom:24px; background:#f0fdf4; color:#166534; font-weight:600;"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="card" style="border-left:4px solid var(--danger); margin-bottom:24px; background:#fef2f2; color:#991b1b; font-weight:600;"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card" style="margin-bottom:32px;">
    <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">📦 Define New Stock Item</h2>
    <form method="post" action="/manage-items.php" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:16px;">
        <div class="input-group">
            <label>Item Name</label>
            <input name="name" required placeholder="e.g. Tomato Sauce">
        </div>
        <div class="input-group">
            <label>Category</label>
            <input name="category" placeholder="e.g. Spices">
        </div>
        <div class="input-group">
            <label>Base Unit</label>
            <select name="unit_id" required>
                <?php foreach ($units as $u): ?>
                    <option value="<?= (int)$u['id'] ?>"><?= htmlspecialchars($u['name']) ?> (<?= htmlspecialchars($u['symbol']) ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="input-group">
            <label>Min / Max Stock</label>
            <div style="display:flex; gap:8px;">
                <input type="number" step="0.001" name="min_qty" placeholder="Min">
                <input type="number" step="0.001" name="max_qty" placeholder="Max">
            </div>
        </div>
        <div class="input-group">
            <label>SKU / UPC</label>
            <div style="display:flex; gap:8px;">
                <input name="sku" placeholder="SKU">
                <input name="upc" placeholder="Barcode">
            </div>
        </div>
        <div style="display:flex; align-items:flex-end; padding-bottom:16px;">
            <button class="btn" type="submit" style="width:100%;">Add to Master List</button>
        </div>
    </form>
</div>

<div class="card">
    <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">📜 Inventory Master List</h2>
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>Item Name</th>
                    <th>Category</th>
                    <th>SKU/UPC</th>
                    <th>Unit</th>
                    <th style="text-align:right;">Min/Max</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $i): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($i['name']) ?></strong></td>
                        <td><?= htmlspecialchars($i['category'] ?? '-') ?></td>
                        <td class="muted"><?= htmlspecialchars($i['sku'] ?? '-') ?> / <?= htmlspecialchars($i['upc'] ?? '-') ?></td>
                        <td><span class="pill"><?= htmlspecialchars($i['unit_name']) ?></span></td>
                        <td style="text-align:right;" class="muted"><?= (float)$i['min_qty'] ?> / <?= (float)$i['max_qty'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
