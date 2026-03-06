<div class="section-header">
    <h1 class="section-title">Stock Transfers</h1>
</div>

<?php if (!empty($message)): ?>
    <div class="card" style="border-left:4px solid #10b981; margin-bottom:12px;"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="card" style="border-left:4px solid #ef4444; margin-bottom:12px; color:#b91c1c;"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<?php if ($mainStoreId && $kitchenId && !empty($mainStoreStock)): ?>
<div class="card" style="margin-bottom:24px; border: 2px solid var(--accent); background: linear-gradient(to bottom, #eff6ff, #fff);">
    <h2 style="margin-top:0; font-size: 18px; color: var(--accent);">🚚 Bulk Transfer: Main Store → Kitchen</h2>
    <div class="muted" style="margin-bottom: 16px; font-size: 13px;">Select items to transfer all available stock from Main Store to Kitchen</div>
    <form method="post" action="/transfers.php" id="bulk-transfer-form">
        <input type="hidden" name="action" value="bulk">
        <input type="hidden" name="from_location_id" value="<?= (int)$mainStoreId ?>">
        <input type="hidden" name="to_location_id" value="<?= (int)$kitchenId ?>">
        
        <div style="max-height: 400px; overflow-y: auto; border: 1px solid var(--border); border-radius: 8px; padding: 12px; background: #fff; margin-bottom: 16px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; padding-bottom: 8px; border-bottom: 1px solid var(--border);">
                <label style="font-weight: 700; cursor: pointer;">
                    <input type="checkbox" id="select-all" onchange="toggleAllItems(this)" style="margin-right: 8px;">
                    Select All (<?= count($mainStoreStock) ?> items)
                </label>
                <span class="muted" style="font-size: 12px;">Total: <strong id="selected-count">0</strong> selected</span>
            </div>
            <div style="display: grid; gap: 8px;">
                <?php foreach ($mainStoreStock as $stock): ?>
                    <label style="display: flex; align-items: center; padding: 10px; border: 1px solid var(--border); border-radius: 6px; cursor: pointer; transition: all 0.2s;" 
                           onmouseover="this.style.background='#f8fafc'" 
                           onmouseout="this.style.background='#fff'">
                        <input type="checkbox" name="item_ids[]" value="<?= (int)$stock['id'] ?>" class="item-checkbox" 
                               onchange="updateSelectedCount()" style="margin-right: 12px; cursor: pointer;">
                        <div style="flex: 1;">
                            <div style="font-weight: 600;"><?= htmlspecialchars($stock['name']) ?></div>
                            <div class="muted" style="font-size: 12px;">Available: <strong><?= number_format((float)$stock['available_qty'], 3) ?> <?= htmlspecialchars($stock['unit_symbol'] ?? '') ?></strong></div>
                        </div>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>
        
        <div style="display: flex; gap: 12px; align-items: center;">
            <input name="note" placeholder="Transfer note (optional)" style="flex: 1; padding: 10px; border: 1px solid var(--border); border-radius: 8px;" value="Bulk transfer from Main Store to Kitchen">
            <button class="btn" type="submit" style="background: var(--accent); font-weight: 700;">🚀 Transfer Selected Items</button>
        </div>
    </form>
</div>
<?php endif; ?>

<div class="card" style="margin-bottom:16px;">
    <h2 style="margin-top:0;">Create Single Transfer</h2>
    <form method="post" action="/transfers.php" style="display:grid; gap:10px; max-width:520px;">
        <input type="hidden" name="action" value="single">
        <div style="display:grid; grid-template-columns: repeat(2, minmax(0,1fr)); gap:10px;">
            <div>
                <label class="muted">From</label><br>
                <select name="from_location_id" required style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;">
                    <option value="">Select</option>
                    <?php foreach ($locations as $l): ?>
                        <option value="<?= (int)$l['id'] ?>"><?= htmlspecialchars($l['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="muted">To</label><br>
                <select name="to_location_id" required style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;">
                    <option value="">Select</option>
                    <?php foreach ($locations as $l): ?>
                        <option value="<?= (int)$l['id'] ?>"><?= htmlspecialchars($l['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div>
            <label class="muted">Item</label><br>
            <select name="item_id" required style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;">
                <option value="">Select</option>
                <?php foreach ($items as $i): ?>
                    <option value="<?= (int)$i['id'] ?>"><?= htmlspecialchars($i['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="muted">Quantity</label><br>
            <input type="number" step="0.001" min="0.001" name="qty" required style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;">
        </div>
        <div>
            <label class="muted">Note</label><br>
            <input name="note" style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;" placeholder="Optional">
        </div>
        <div><button class="btn" type="submit">Transfer</button></div>
    </form>
</div>

<div class="card">
    <h2 style="margin-top:0;">Recent Transfers</h2>
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Item</th>
                    <th>From</th>
                    <th>To</th>
                    <th style="text-align:right;">Qty</th>
                    <th>Note</th>
                    <th>When</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recent)): ?>
                    <tr><td colspan="7" class="muted" style="padding:8px;">None yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($recent as $t): ?>
                        <tr>
                            <td><?= (int)$t['id'] ?></td>
                            <td><?= htmlspecialchars($t['item_name']) ?></td>
                            <td class="muted"><?= htmlspecialchars($t['from_loc']) ?></td>
                            <td class="muted"><?= htmlspecialchars($t['to_loc']) ?></td>
                            <td style="text-align:right;"><?= number_format((float)$t['qty'], 3) ?></td>
                            <td class="muted"><?= htmlspecialchars($t['note'] ?? '-') ?></td>
                            <td class="muted"><?= htmlspecialchars($t['created_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if ($mainStoreId && $kitchenId && !empty($mainStoreStock)): ?>
<script>
function toggleAllItems(checkbox) {
    const items = document.querySelectorAll('.item-checkbox');
    items.forEach(item => {
        item.checked = checkbox.checked;
    });
    updateSelectedCount();
}

function updateSelectedCount() {
    const checked = document.querySelectorAll('.item-checkbox:checked').length;
    document.getElementById('selected-count').textContent = checked;
}

// Prevent form submission if no items selected
document.getElementById('bulk-transfer-form')?.addEventListener('submit', function(e) {
    const checked = document.querySelectorAll('.item-checkbox:checked').length;
    if (checked === 0) {
        e.preventDefault();
        alert('Please select at least one item to transfer.');
        return false;
    }
    if (!confirm(`Transfer ${checked} item(s) from Main Store to Kitchen?`)) {
        e.preventDefault();
        return false;
    }
});
</script>
<?php endif; ?>
