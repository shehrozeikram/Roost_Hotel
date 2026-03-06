<?php if (!empty($message)): ?>
    <div class="card" style="border-left:4px solid #10b981; margin-bottom:12px;"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="card" style="border-left:4px solid #ef4444; margin-bottom:12px; color:#b91c1c;">
        <?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card" style="margin-bottom:16px;">
    <h2 style="margin-top:0;">Record Wastage / Spoilage</h2>
    <p class="muted">Log items that were wasted, spoiled, or spilled to deduct them from stock.</p>
    <form method="post" action="/wastage.php" style="display:grid; gap:12px; max-width:520px;">
        <div>
            <label class="muted">Item</label><br>
            <select name="item_id" required
                style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;">
                <option value="">Select item</option>
                <?php foreach ($items as $i): ?>
                    <option value="<?= (int) $i['id'] ?>"><?= htmlspecialchars($i['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="muted">Location</label><br>
            <select name="location_id" required
                style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;">
                <option value="">Select location</option>
                <?php foreach ($locations as $l): ?>
                    <option value="<?= (int) $l['id'] ?>"><?= htmlspecialchars($l['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:12px;">
            <div>
                <label class="muted">Quantity Wasted</label><br>
                <input type="number" step="0.001" min="0.001" name="quantity" required
                    style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;">
            </div>
            <div>
                <label class="muted">Unit</label><br>
                <select name="unit_id" required
                    style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;">
                    <option value="">Select unit</option>
                    <?php foreach ($units as $u): ?>
                        <option value="<?= (int) $u['id'] ?>"><?= htmlspecialchars($u['symbol']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div>
            <label class="muted">Reason</label><br>
            <input name="reason" required
                style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;"
                placeholder="e.g. Expired, spilled, burnt">
        </div>
        <div><button class="btn" type="submit" style="background:#ef4444;">Deduct Wastage</button></div>
    </form>
</div>

<div class="card">
    <h2 style="margin-top:0;">Recent Wastage Logs</h2>
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Item</th>
                    <th>Location</th>
                    <th style="text-align:right;">Qty</th>
                    <th>Reason</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recent)): ?>
                    <tr>
                        <td colspan="5" class="muted" style="padding:8px;">No wastage logs found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($recent as $r): ?>
                        <tr>
                            <td class="muted"><?= htmlspecialchars($r['created_at']) ?></td>
                            <td><?= htmlspecialchars($r['item_name']) ?></td>
                            <td class="muted"><?= htmlspecialchars($r['location_name']) ?></td>
                            <td style="text-align:right; color:#ef4444; font-weight:600;">
                                -<?= number_format((float) $r['quantity'], 3) ?>         <?= htmlspecialchars($r['symbol']) ?></td>
                            <td><?= htmlspecialchars($r['reason']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>