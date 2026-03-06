<div class="card">
    <h1 style="margin-top:0;">Kitchen Prep Sheet</h1>
    <p class="muted">Forecast guest covers or dish counts to calculate required ingredients and intermediates.</p>
</div>

<div class="grid grid-2" style="margin-top:16px; align-items: flex-start;">
    <div class="card">
        <h2 style="margin-top:0;">Forecast Dishes</h2>
        <form method="post" action="/prep.php">
            <div style="max-height: 500px; overflow-y: auto; padding-right: 8px;">
                <?php foreach ($recipes as $r): ?>
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px; border-bottom:1px solid var(--border); padding-bottom:8px;">
                        <div style="font-size:14px;"><?= htmlspecialchars($r['name']) ?></div>
                        <input type="number" step="1" min="0" name="forecast[<?= (int)$r['id'] ?>]" value="<?= (int)($forecast[$r['id']] ?? 0) ?>" style="width:80px;padding:6px;border:1px solid var(--border);border-radius:6px;">
                    </div>
                <?php endforeach; ?>
            </div>
            <div style="margin-top:16px; display:flex; gap:10px;">
                <button class="btn" type="submit">Calculate Requirements</button>
                <a href="/prep.php" class="pill" style="display:inline-flex; align-items:center; text-decoration:none;">Clear All</a>
            </div>
        </form>
    </div>

    <div class="card">
        <h2 style="margin-top:0;">Ingredients Needed</h2>
        <?php if (empty($totalIngredients)): ?>
            <div class="muted">Enter dish counts to see consolidated ingredient requirements.</div>
        <?php else: ?>
            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Ingredient</th>
                            <th style="text-align:right;">Needed</th>
                            <th style="text-align:right;">On Hand</th>
                            <th style="text-align:right;">Shortfall</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($totalIngredients as $ing): ?>
                            <?php 
                                $shortfall = max(0, $ing['needed'] - $ing['on_hand']);
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($ing['name']) ?></td>
                                <td style="text-align:right; font-weight:600;"><?= number_format($ing['needed'], 3) ?> <?= htmlspecialchars($ing['symbol']) ?></td>
                                <td class="muted" style="text-align:right;"><?= number_format($ing['on_hand'], 3) ?></td>
                                <td style="text-align:right; color:<?= $shortfall > 0 ? '#ef4444' : '#10b981' ?>; font-weight:700;">
                                    <?= $shortfall > 0 ? number_format($shortfall, 3) : 'OK' ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div style="margin-top:16px; font-size:13px; color:var(--muted);">
                * Calculation based on Yield 1.0 per recipe count.
            </div>
        <?php endif; ?>
    </div>
</div>
