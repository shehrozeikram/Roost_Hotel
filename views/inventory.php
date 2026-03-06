<div class="section-header">
    <h1 class="section-title">Stock & Inventory</h1>
    <div style="display:flex; gap:12px;">
        <div class="pill" style="background:#fef2f2; color:#ef4444; border:none;">Low Stock: <?= $lowCount ?></div>
        <div class="pill" style="background:#fffbeb; color:#f59e0b; border:none;">Expiring: <?= $expCount ?></div>
    </div>
</div>

<?php if (!empty($message)): ?>
    <div class="card"
        style="border-left:4px solid var(--success); margin-bottom:24px; background:#f0fdf4; color:#166534; font-weight:600;">
        <?= htmlspecialchars($message) ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="card"
        style="border-left:4px solid var(--danger); margin-bottom:24px; background:#fef2f2; color:#991b1b; font-weight:600;">
        <?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="grid grid-2" style="margin-bottom:32px;">
    <div class="card">
        <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">📥 Receive Stock</h2>
        <form method="post" action="/inventory.php" style="display:grid; gap:16px;">
            <input type="hidden" name="action" value="receive">
            <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 12px;">
                <div class="input-group">
                    <label>Item</label>
                    <select name="item_id" required>
                        <option value="">Select item</option>
                        <?php foreach ($itemsList as $i): ?>
                            <option value="<?= (int) $i['id'] ?>"><?= htmlspecialchars($i['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="input-group">
                    <label>Location</label>
                    <select name="location_id" required>
                        <option value="">Select location</option>
                        <?php foreach ($locations as $l): ?>
                            <option value="<?= (int) $l['id'] ?>"><?= htmlspecialchars($l['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="grid" style="grid-template-columns: 1fr 1fr 1fr; gap: 12px;">
                <div class="input-group">
                    <label>Quantity</label>
                    <input type="number" step="0.001" min="0.001" name="quantity" required placeholder="0.000">
                </div>
                <div class="input-group">
                    <label>Unit</label>
                    <select name="unit_id" required>
                        <option value="">Select unit</option>
                        <?php foreach ($units as $u): ?>
                            <option value="<?= (int) $u['id'] ?>"><?= htmlspecialchars($u['symbol']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="input-group">
                    <label>Unit Cost (Rs)</label>
                    <input type="number" step="0.01" min="0" name="unit_cost" required placeholder="0.00">
                </div>
            </div>
            <div class="input-group">
                <label>Expiry Date (Optional)</label>
                <input type="date" name="expires_at">
            </div>
            <button class="btn" type="submit"
                style="background: var(--success); box-shadow: 0 4px 14px 0 rgba(16,185,129,0.39);">Confirm
                Receipt</button>
        </form>
    </div>

    <div class="card">
        <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">⚖️ Adjust Stock</h2>
        <form method="post" action="/inventory.php" style="display:grid; gap:16px;">
            <input type="hidden" name="action" value="adjust">
            <div class="input-group">
                <label>Item</label>
                <select name="item_id" required>
                    <option value="">Select item</option>
                    <?php foreach ($itemsList as $i): ?>
                        <option value="<?= (int) $i['id'] ?>"><?= htmlspecialchars($i['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="grid" style="grid-template-columns: 1fr 1fr 1fr; gap: 12px;">
                <div class="input-group">
                    <label>Location</label>
                    <select name="location_id" required>
                        <option value="">Select location</option>
                        <?php foreach ($locations as $l): ?>
                            <option value="<?= (int) $l['id'] ?>"><?= htmlspecialchars($l['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="input-group">
                    <label>Adjustment Qty</label>
                    <input type="number" step="0.001" name="delta_qty" required placeholder="+/- 0.000">
                </div>
                <div class="input-group">
                    <label>Unit</label>
                    <select name="unit_id" required>
                        <option value="">Select unit</option>
                        <?php foreach ($units as $u): ?>
                            <option value="<?= (int) $u['id'] ?>"><?= htmlspecialchars($u['symbol']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="input-group">
                <label>Reason</label>
                <select name="reason_id" required>
                    <option value="">Select reason</option>
                    <?php foreach ($reasons as $r): ?>
                        <option value="<?= htmlspecialchars($r['name']) ?>"><?= htmlspecialchars($r['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button class="btn" type="submit"
                style="background: var(--warning); box-shadow: 0 4px 14px 0 rgba(245,158,11,0.39);">Apply
                Adjustment</button>
        </form>
    </div>
</div>

<div class="card" style="margin-bottom: 32px;">
    <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">📊 Itemized Stock Levels</h2>
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>SKU/UPC</th>
                    <th>Category</th>
                    <th style="text-align:right;">On Hand</th>
                    <th style="text-align:right;">Min/Max</th>
                    <th style="text-align:center;">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <?php
                    $isLow = $item['min_qty'] > 0 && $item['total_qty'] < $item['min_qty'];
                    $isOver = $item['max_qty'] > 0 && $item['total_qty'] > $item['max_qty'];
                    ?>
                    <tr>
                        <td style="font-weight: 600;"><?= htmlspecialchars($item['name']) ?></td>
                        <td class="muted">
                            <span
                                style="font-family: monospace; font-size: 12px;"><?= htmlspecialchars($item['sku'] ?? '-') ?></span><br>
                            <small
                                style="font-size: 10px; color: var(--muted);"><?= htmlspecialchars($item['upc'] ?? '-') ?></small>
                        </td>
                        <td><span class="pill"
                                style="background: #f1f5f9; color: var(--muted); border: none;"><?= htmlspecialchars($item['category'] ?? '-') ?></span>
                        </td>
                        <td style="text-align:right; font-weight: 700;">
                            <?= number_format((float) $item['total_qty'], 2) ?> <span class="muted"
                                style="font-size: 11px; font-weight: 400;"><?= htmlspecialchars($item['symbol']) ?></span>
                        </td>
                        <td style="text-align:right; font-size: 13px;">
                            <span class="muted"><?= number_format((float) $item['min_qty'], 1) ?></span> / <span
                                class="muted"><?= $item['max_qty'] > 0 ? number_format((float) $item['max_qty'], 1) : '∞' ?></span>
                        </td>
                        <td style="text-align:center;">
                            <?php if ($isLow): ?>
                                <span class="badge" title="Low Stock">LOW</span>
                            <?php elseif ($isOver): ?>
                                <span class="badge" style="background:var(--warning); color:#000;"
                                    title="Over Stock">OVER</span>
                            <?php else: ?>
                                <div
                                    style="width: 8px; height: 8px; border-radius: 50%; background: var(--success); margin: 0 auto;">
                                </div>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="grid grid-2">
    <div class="card" id="batches">
        <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">📦 Recent Batches</h2>
        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>Item</th>
                        <th style="text-align:right;">Qty</th>
                        <th style="text-align:right;">Cost</th>
                        <th>Expiry</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($batches as $b): ?>
                        <tr>
                            <td>
                                <div style="font-weight: 600;"><?= htmlspecialchars($b['item_name']) ?></div>
                                <div class="muted" style="font-size: 11px;"><?= htmlspecialchars($b['location_name']) ?>
                                </div>
                            </td>
                            <td style="text-align:right; font-weight: 600;"><?= number_format((float) $b['quantity'], 2) ?>
                            </td>
                            <td style="text-align:right;">Rs <?= number_format((float) $b['unit_cost'], 0) ?></td>
                            <td class="muted" style="font-size: 12px;">
                                <?= $b['expires_at'] ? date('M j, y', strtotime($b['expires_at'])) : '—' ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card" id="ledger">
        <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">📜 Audit Ledger</h2>
        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>Activity</th>
                        <th style="text-align:right;">Qty</th>
                        <th>Type</th>
                        <th style="text-align:right;">Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ledger as $row): ?>
                        <tr>
                            <td>
                                <div style="font-weight: 600;"><?= htmlspecialchars($row['item_name']) ?></div>
                                <div class="muted" style="font-size: 11px;">
                                    <?= htmlspecialchars($row['reference'] ?? '-') ?></div>
                            </td>
                            <td
                                style="text-align:right; font-weight: 700; color: <?= ($row['change_qty'] < 0) ? 'var(--danger)' : 'var(--success)' ?>;">
                                <?= ($row['change_qty'] > 0 ? '+' : '') . number_format((float) $row['change_qty'], 2) ?>
                            </td>
                            <td><span class="pill"
                                    style="font-size: 10px;"><?= strtoupper(htmlspecialchars($row['change_type'])) ?></span>
                            </td>
                            <td class="muted" style="text-align:right; font-size: 11px;">
                                <?= date('H:i', strtotime($row['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>