<div class="card">
    <h1 style="margin-top:0;">Yield & Wastage Analysis</h1>
    <form method="get" action="/wastage-report.php" style="display:flex; gap:12px; flex-wrap:wrap; align-items:flex-end; margin-bottom:16px;">
        <div>
            <label class="muted">From</label><br>
            <input type="date" name="from" value="<?= htmlspecialchars($from) ?>" style="padding:10px; border:1px solid var(--border); border-radius:8px;">
        </div>
        <div>
            <label class="muted">To</label><br>
            <input type="date" name="to" value="<?= htmlspecialchars($to) ?>" style="padding:10px; border:1px solid var(--border); border-radius:8px;">
        </div>
        <div>
            <button class="btn" type="submit">Update Report</button>
        </div>
    </form>
</div>

<div class="card" style="margin-top:16px;">
    <h2 style="margin-top:0;">Theoretical vs. Actual Wastage</h2>
    <p class="muted">Theoretical usage is based on recipe-driven deductions. Actual wastage is manually logged spoilage/loss.</p>
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th style="text-align:right;">Theoretical Usage</th>
                    <th style="text-align:right;">Manual Wastage</th>
                    <th style="text-align:right;">Wastage %</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($rows)): ?>
                    <tr><td colspan="4" class="muted" style="padding:8px;">No data for selected period.</td></tr>
                <?php else: ?>
                    <?php foreach ($rows as $row): ?>
                        <?php 
                            $total = $row['theoretical_usage'] + $row['actual_wastage'];
                            $pct = $total > 0 ? ($row['actual_wastage'] / $total) * 100 : 0;
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td style="text-align:right;"><?= number_format((float)$row['theoretical_usage'], 3) ?> <?= htmlspecialchars($row['symbol']) ?></td>
                            <td style="text-align:right; color:#ef4444;"><?= number_format((float)$row['actual_wastage'], 3) ?> <?= htmlspecialchars($row['symbol']) ?></td>
                            <td style="text-align:right;">
                                <span class="pill" style="<?= $pct > 5 ? 'background:#fee2e2; color:#991b1b;' : '' ?>">
                                    <?= number_format($pct, 1) ?>%
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
