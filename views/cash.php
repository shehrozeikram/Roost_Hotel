<div class="section-header">
    <h1 class="section-title">Till & Cash Control</h1>
    <div class="pill">Current Status: <?= $openDrawer ? 'DRAWER OPEN' : 'ALL CLOSED' ?></div>
</div>

<?php if (!empty($message)): ?>
    <div class="card" style="border-left:4px solid var(--success); margin-bottom:24px; background:#f0fdf4; color:#166534; font-weight:600;"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="card" style="border-left:4px solid var(--danger); margin-bottom:24px; background:#fef2f2; color:#991b1b; font-weight:600;"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="grid grid-2" style="margin-bottom:32px;">
    <div class="card">
        <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">🔓 Session Start</h2>
        <?php if ($openDrawer): ?>
            <div style="padding: 24px; background: #f8fafc; border-radius: 12px; text-align: center;">
                <div class="muted">Drawer #<?= (int)$openDrawer['id'] ?> is currently active.</div>
                <div style="font-size: 24px; font-weight: 800; margin-top: 8px;">Rs <?= number_format($openDrawer['opening_balance'], 0) ?></div>
                <div class="muted" style="font-size: 12px; margin-top: 4px;">Opened at <?= date('H:i, M j', strtotime($openDrawer['opened_at'])) ?></div>
            </div>
        <?php else: ?>
            <form method="post" action="/cash.php" style="display:grid; gap:16px;">
                <input type="hidden" name="action" value="open">
                <div class="input-group">
                    <label>Opening Cash Balance (Rs)</label>
                    <input type="number" step="0.01" min="0" name="opening_balance" required placeholder="0.00">
                </div>
                <div class="input-group">
                    <label>Notes</label>
                    <input name="note" placeholder="Shift/Register Name">
                </div>
                <button class="btn" type="submit">Open New Session</button>
            </form>
        <?php endif; ?>
    </div>

    <div class="card">
        <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">🔒 Session End</h2>
        <?php if (!$openDrawer): ?>
            <div style="padding: 24px; background: #f1f5f9; border-radius: 12px; text-align: center; color: var(--muted);">
                No active session found.
            </div>
        <?php else: ?>
            <form method="post" action="/cash.php" style="display:grid; gap:16px;">
                <input type="hidden" name="action" value="close">
                <input type="hidden" name="drawer_id" value="<?= (int)$openDrawer['id'] ?>">
                <div class="input-group">
                    <label>Actual Cash Counted (Rs)</label>
                    <input type="number" step="0.01" min="0" name="closing_balance" required placeholder="Counted total">
                </div>
                <div class="input-group">
                    <label>Variance Explanation (Optional)</label>
                    <textarea name="variance_reason" placeholder="Explain any discrepancies..."></textarea>
                </div>
                <button class="btn btn-danger" type="submit">Finalize & Close Drawer</button>
            </form>
        <?php endif; ?>
    </div>
</div>

<?php if ($openDrawer): ?>
<div class="card" style="margin-bottom:32px;">
    <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">💸 Cash Movements (Internal)</h2>
    <form method="post" action="/cash.php" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap:16px; margin-bottom: 24px;">
        <input type="hidden" name="action" value="move">
        <input type="hidden" name="drawer_id" value="<?= (int)$openDrawer['id'] ?>">
        <div class="input-group">
            <label>Type</label>
            <select name="direction">
                <option value="in">➕ Cash IN (Receipt)</option>
                <option value="out">➖ Cash OUT (Expense)</option>
            </select>
        </div>
        <div class="input-group">
            <label>Amount (Rs)</label>
            <input type="number" step="0.01" min="0.01" name="amount" required>
        </div>
        <div class="input-group">
            <label>Description</label>
            <input name="reason" required placeholder="e.g. Bank deposit">
        </div>
        <div style="display:flex; align-items:flex-end; padding-bottom:16px;">
            <button class="btn" type="submit" style="width:100%;">Record Movement</button>
        </div>
    </form>
    
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>Type</th>
                    <th style="text-align:right;">Amount</th>
                    <th>Reason</th>
                    <th style="text-align:right;">Timestamp</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($movements)): ?>
                    <tr><td colspan="4" class="muted" style="padding:20px; text-align:center;">No movements logged in current session.</td></tr>
                <?php else: ?>
                    <?php foreach ($movements as $m): ?>
                        <tr>
                            <td><span class="pill" style="background:<?= $m['direction']=='in' ? '#ecfdf5' : '#fff1f2' ?>; color:<?= $m['direction']=='in' ? '#065f46' : '#be123c' ?>; border:none;"><?= strtoupper($m['direction']) ?></span></td>
                            <td style="text-align:right; font-weight:700;">Rs <?= number_format((float)$m['amount'], 0) ?></td>
                            <td><?= htmlspecialchars($m['reason']) ?></td>
                            <td class="muted" style="text-align:right; font-size:11px;"><?= date('H:i', strtotime($m['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<div class="card">
    <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">📜 Audit History</h2>
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Opened / Closed</th>
                    <th style="text-align:right;">Expected</th>
                    <th style="text-align:right;">Actual</th>
                    <th style="text-align:right;">Variance</th>
                    <th style="text-align:center;">Reports</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recent as $d): ?>
                    <?php $var = ($d['closing_balance'] !== null) ? (float)$d['closing_balance'] - (float)$d['expected_balance'] : 0; ?>
                    <tr>
                        <td class="muted">#<?= (int)$d['id'] ?></td>
                        <td style="font-size:13px;">
                            <strong><?= date('M j, H:i', strtotime($d['opened_at'])) ?></strong><br>
                            <span class="muted"><?= $d['closed_at'] ? date('M j, H:i', strtotime($d['closed_at'])) : 'STILL OPEN' ?></span>
                        </td>
                        <td style="text-align:right; font-weight:600;">Rs <?= number_format((float)$d['expected_balance'], 0) ?></td>
                        <td style="text-align:right; font-weight:600;">Rs <?= $d['closing_balance'] !== null ? number_format((float)$d['closing_balance'], 0) : '—' ?></td>
                        <td style="text-align:right; font-weight:800; color:<?= $var == 0 ? '' : ($var > 0 ? 'var(--success)' : 'var(--danger)') ?>;">
                            <?= $d['closing_balance'] !== null ? ( ($var > 0 ? '+' : '') . 'Rs ' . number_format($var, 0) ) : '—' ?>
                        </td>
                        <td style="text-align:center;">
                            <a href="/cash-z-report.php?id=<?= (int)$d['id'] ?>" class="btn" style="padding:6px 12px; font-size:11px; background:none; border:1px solid var(--border); color:var(--text); box-shadow:none;">Z-Report</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
