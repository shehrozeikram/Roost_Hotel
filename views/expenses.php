<div class="section-header">
    <h1 class="section-title">Expense Management</h1>
    <div class="pill">Track all operational costs for accurate P&L</div>
</div>

<?php if (!empty($message)): ?>
    <div class="card" style="border-left:4px solid #10b981; margin-bottom:12px;"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="card" style="border-left:4px solid #ef4444; margin-bottom:12px; color:#b91c1c;"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="grid grid-2" style="margin-bottom:24px;">
    <div class="card">
        <h2 style="margin-top:0; font-size: 18px;">💰 Record Expense</h2>
        <p class="muted" style="font-size: 13px; margin-bottom: 16px;">Track all operational costs: salaries, utilities, maintenance, etc.</p>
        <form method="post" action="/expenses.php" style="display:grid; gap:12px;">
            <input type="hidden" name="action" value="expense">
            <div>
                <label class="muted">Category</label><br>
                <select name="category_id" required style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;">
                    <option value="">Select Category</option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= (int)$c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="muted">Amount (Rs)</label><br>
                <input type="number" step="0.01" min="0.01" name="amount" required style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;" placeholder="0.00">
            </div>
            <div>
                <label class="muted">Date</label><br>
                <input type="date" name="expense_date" value="<?= date('Y-m-d') ?>" required style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;">
            </div>
            <div>
                <label class="muted">Description</label><br>
                <input name="description" style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;" placeholder="e.g. January electricity bill">
            </div>
            <div><button class="btn" type="submit" style="background:#ef4444; font-weight: 700;">💸 Record Expense</button></div>
        </form>
    </div>

    <div class="card">
        <h2 style="margin-top:0; font-size: 18px;">📁 Add Expense Category</h2>
        <p class="muted" style="font-size: 13px; margin-bottom: 16px;">Create custom categories for better expense tracking</p>
        <form method="post" action="/expenses.php" style="display:grid; gap:12px;">
            <input type="hidden" name="action" value="category">
            <div>
                <label class="muted">Category Name</label><br>
                <input name="name" required style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;" placeholder="e.g. Insurance Premiums">
            </div>
            <div>
                <label class="muted">Description (Optional)</label><br>
                <input name="description" style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;" placeholder="Brief description">
            </div>
            <div><button class="btn" type="submit" style="background:var(--accent-2); font-weight: 700;">➕ Add Category</button></div>
        </form>
    </div>
</div>

<div class="grid grid-2" style="margin-bottom:24px;">
    <div class="card">
        <h2 style="margin-top:0; font-size: 18px;">📊 Expenses by Category (This Month)</h2>
        <div class="muted" style="font-size: 12px; margin-bottom: 16px;"><?= date('F Y') ?></div>
        <?php if (empty($categoryTotals) || array_sum(array_column($categoryTotals, 'total')) == 0): ?>
            <div class="muted" style="padding: 20px; text-align: center;">No expenses recorded this month.</div>
        <?php else: ?>
            <div style="display: grid; gap: 12px;">
                <?php foreach ($categoryTotals as $cat): ?>
                    <?php if ((float)$cat['total'] > 0): ?>
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 12px; background: #f8fafc; border-radius: 8px; border-left: 4px solid var(--accent);">
                            <div>
                                <div style="font-weight: 700; font-size: 14px;"><?= htmlspecialchars($cat['name']) ?></div>
                                <div class="muted" style="font-size: 11px;"><?= number_format((float)$cat['total'], 2) ?> / <?= number_format($monthTotal, 2) ?> total</div>
                            </div>
                            <div style="font-weight: 800; font-size: 18px; color: #ef4444;">
                                Rs <?= number_format((float)$cat['total'], 2) ?>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
                <div style="margin-top: 16px; padding-top: 16px; border-top: 2px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
                    <div style="font-weight: 800; font-size: 16px;">Total This Month</div>
                    <div style="font-weight: 900; font-size: 24px; color: #ef4444;">Rs <?= number_format($monthTotal, 2) ?></div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="card">
        <h2 style="margin-top:0; font-size: 18px;">📋 Expense Categories</h2>
        <div style="display: grid; gap: 8px; margin-top: 16px;">
            <?php foreach ($categories as $cat): ?>
                <div style="padding: 10px; background: #f8fafc; border-radius: 6px; border: 1px solid var(--border);">
                    <div style="font-weight: 600; font-size: 14px;"><?= htmlspecialchars($cat['name']) ?></div>
                    <?php if (!empty($cat['description'])): ?>
                        <div class="muted" style="font-size: 12px; margin-top: 4px;"><?= htmlspecialchars($cat['description']) ?></div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<div class="card">
    <h2 style="margin-top:0; font-size: 18px;">📜 Recent Expense Records</h2>
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Category</th>
                    <th style="text-align:right;">Amount</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recent)): ?>
                    <tr><td colspan="4" class="muted" style="padding:20px; text-align:center;">No expenses recorded yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($recent as $e): ?>
                        <tr>
                            <td class="muted"><?= date('M j, Y', strtotime($e['expense_date'])) ?></td>
                            <td><span class="pill" style="background:var(--accent-soft); color:var(--accent);"><?= htmlspecialchars($e['category_name']) ?></span></td>
                            <td style="text-align:right; font-weight:700; color:#ef4444;">Rs <?= number_format((float)$e['amount'], 2) ?></td>
                            <td class="muted"><?= htmlspecialchars($e['description'] ?: '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
