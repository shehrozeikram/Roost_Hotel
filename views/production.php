<?php if (!empty($message)): ?>
    <div class="card" style="border-left:4px solid #10b981; margin-bottom:12px;"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="card" style="border-left:4px solid #ef4444; margin-bottom:12px; color:#b91c1c;"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card" style="margin-bottom: 24px;">
    <h2 style="margin-top:0;">Recent Production Output</h2>
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Item Produced</th>
                    <th>Location</th>
                    <th style="text-align:right;">Net Yield</th>
                    <th>Reference</th>
                    <th>When</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recent)): ?>
                    <tr><td colspan="6" class="muted" style="padding:8px;">No production batches yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($recent as $r): ?>
                        <tr>
                            <td><?= (int)$r['id'] ?></td>
                            <td><?= htmlspecialchars($r['item_name']) ?></td>
                            <td class="muted"><?= htmlspecialchars($r['location_name']) ?></td>
                            <td style="text-align:right; color:#10b981; font-weight:600;">+<?= number_format((float)$r['change_qty'], 3) ?></td>
                            <td class="muted"><?= htmlspecialchars($r['reference']) ?></td>
                            <td class="muted"><?= htmlspecialchars($r['created_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="grid grid-2" style="margin-bottom:16px; align-items: flex-start;">
    <details class="card" style="padding: 0; border: 1px solid var(--border); overflow: hidden;">
        <summary style="padding: 16px 24px; cursor: pointer; font-weight: 700; font-size: 1.1rem; background: #f8fafc; color: #334155; border-bottom: 1px solid transparent; transition: background 0.2s;">
            📝 Record Production Batch
        </summary>
        <div style="padding: 20px 24px 24px 24px; border-top: 1px solid var(--border);">
            <p class="muted">Consume ingredients and produce intermediate items.</p>
            <form method="post" action="/production.php" style="display:grid; gap:12px;">
                <input type="hidden" name="action" value="production">
                <div>
                    <label class="muted">Production Recipe</label><br>
                    <select name="recipe_id" id="recipe_id" required style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;">
                        <option value="">Select recipe</option>
                        <?php foreach ($recipes as $r): ?>
                            <option value="<?= (int)$r['id'] ?>"><?= htmlspecialchars($r['name']) ?> (Produces <?= htmlspecialchars($r['output_item']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="muted">Stock Location</label><br>
                    <select name="location_id" required style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;">
                        <option value="">Select location</option>
                        <?php foreach ($locations as $l): ?>
                            <option value="<?= (int)$l['id'] ?>"><?= htmlspecialchars($l['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="muted">Batch Quantity (Multiplier)</label><br>
                    <input type="number" step="0.001" min="0.001" name="qty" id="qty" value="1" required style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;">
                </div>
                <div>
                    <label class="muted">Note</label><br>
                    <input name="note" style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;" placeholder="Optional">
                </div>
                <div><button class="btn" type="submit">Complete Batch</button></div>
            </form>
        </div>
    </details>

    <details class="card" style="padding: 0; border: 1px solid var(--border); overflow: hidden;">
        <summary style="padding: 16px 24px; cursor: pointer; font-weight: 700; font-size: 1.1rem; background: #f8fafc; color: #334155; border-bottom: 1px solid transparent; transition: background 0.2s;">
            💡 Suggested Batches
        </summary>
        <div style="padding: 20px 24px 24px 24px; border-top: 1px solid var(--border);">
            <p class="muted">Items below their kitchen par levels (<?= count($suggested) ?> items).</p>
            <?php if (empty($suggested)): ?>
                <div class="muted">All kitchen items are at or above par levels.</div>
            <?php else: ?>
                <div style="overflow-x:auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th style="text-align:right;">On Hand</th>
                                <th style="text-align:right;">Par</th>
                                <th style="text-align:right;">Gap</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($suggested as $s): ?>
                                <?php $gap = $s['kitchen_par_qty'] - $s['on_hand']; ?>
                                <tr>
                                    <td><?= htmlspecialchars($s['output_item']) ?></td>
                                    <td style="text-align:right;"><?= number_format($s['on_hand'], 2) ?></td>
                                    <td class="muted" style="text-align:right;"><?= number_format($s['kitchen_par_qty'], 2) ?></td>
                                    <td style="text-align:right; color:#ef4444; font-weight:700;"><?= number_format($gap, 2) ?></td>
                                    <td>
                                        <button class="btn" style="padding:6px 10px;" onclick="document.querySelector('details:first-of-type').open = true; document.getElementById('recipe_id').value='<?= $s['recipe_id'] ?>'; document.getElementById('qty').value='<?= ceil($gap) ?>'; window.scrollTo(0,0);">Fill</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </details>
</div>
<?php
// ensure recipes list has output item name
?>
