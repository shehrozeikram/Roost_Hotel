<div class="card" style="max-width:600px; margin:0 auto;">
    <div style="text-align:center; border-bottom:2px dashed var(--border); padding-bottom:16px; margin-bottom:16px;">
        <h1 style="margin:0;">Z-REPORT</h1>
        <div class="muted">Drawer #<?= (int)$drawer['id'] ?></div>
    </div>

    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:16px; margin-bottom:20px;">
        <div>
            <div class="muted">Opened</div>
            <div style="font-weight:600;"><?= htmlspecialchars($drawer['opened_at']) ?></div>
        </div>
        <div>
            <div class="muted">Closed</div>
            <div style="font-weight:600;"><?= htmlspecialchars($drawer['closed_at'] ?? 'STILL OPEN') ?></div>
        </div>
    </div>

    <div style="margin-bottom:20px;">
        <h3 style="margin-top:0; border-bottom:1px solid var(--border); padding-bottom:4px;">Cash Reconciliation</h3>
        <table style="width:100%;">
            <tr><td>Opening Balance</td><td style="text-align:right;">Rs <?= number_format($drawer['opening_balance'], 2) ?></td></tr>
            <?php 
                $cashIn = 0; $cashOut = 0;
                foreach($movements as $m) {
                    if ($m['direction'] === 'in') $cashIn += $m['amount'];
                    else $cashOut += $m['amount'];
                }
            ?>
            <tr><td>Total Cash In</td><td style="text-align:right;">+Rs <?= number_format($cashIn, 2) ?></td></tr>
            <tr><td>Total Cash Out</td><td style="text-align:right;">-Rs <?= number_format($cashOut, 2) ?></td></tr>
            <tr>
                <td style="font-weight:700;">Expected Cash</td>
                <td style="text-align:right; font-weight:700;">Rs <?= number_format($drawer['expected_balance'], 2) ?></td>
            </tr>
            <tr>
                <td style="font-weight:700;">Actual Counted</td>
                <td style="text-align:right; font-weight:700;">Rs <?= number_format($drawer['closing_balance'], 2) ?></td>
            </tr>
            <?php $var = (float)$drawer['closing_balance'] - (float)$drawer['expected_balance']; ?>
            <tr>
                <td style="font-weight:700; color:<?= $var == 0 ? '' : '#ef4444' ?>;">Variance</td>
                <td style="text-align:right; font-weight:700; color:<?= $var == 0 ? '' : '#ef4444' ?>;">Rs <?= number_format($var, 2) ?></td>
            </tr>
        </table>
        <?php if (!empty($drawer['variance_reason'])): ?>
            <div style="margin-top:8px; padding:8px; background:#fef2f2; border-radius:6px; font-size:13px;">
                <strong>Reason:</strong> <?= htmlspecialchars($drawer['variance_reason']) ?>
            </div>
        <?php endif; ?>
    </div>

    <div style="margin-bottom:20px;">
        <h3 style="margin-top:0; border-bottom:1px solid var(--border); padding-bottom:4px;">Sales by Method</h3>
        <table style="width:100%;">
            <thead>
                <tr style="font-size:12px; color:var(--muted);">
                    <th style="text-align:left;">Method</th>
                    <th style="text-align:center;">Count</th>
                    <th style="text-align:right;">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($payments as $p): ?>
                    <tr>
                        <td><?= ucfirst(htmlspecialchars($p['method'])) ?></td>
                        <td style="text-align:center;"><?= (int)$p['count'] ?></td>
                        <td style="text-align:right;">Rs <?= number_format($p['total'], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div style="text-align:center; margin-top:30px;">
        <button class="btn" onclick="window.print()">Print Report</button>
        <a href="/cash.php" class="muted" style="margin-left:12px;">Back to Drawer</a>
    </div>
</div>
