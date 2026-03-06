<div class="section-header">
    <h1 class="section-title">Discounts & Voids</h1>
    <div class="pill">Authorized Staff Only</div>
</div>

<?php if (!empty($message)): ?>
    <div class="card" style="border-left:4px solid var(--success); margin-bottom:24px; background:#f0fdf4; color:#166534; font-weight:600;"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="card" style="border-left:4px solid var(--danger); margin-bottom:24px; background:#fef2f2; color:#991b1b; font-weight:600;"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="grid grid-2" style="margin-bottom:32px;">
    <!-- RECORD DISCOUNT -->
    <div class="card">
        <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">💸 Record Post-Order Discount</h2>
        <form method="post" action="/discounts.php" style="display:grid; gap:16px;">
            <input type="hidden" name="action" value="discount">
            <div class="input-group">
                <label>Order ID</label>
                <input type="number" min="1" name="order_id" required placeholder="e.g. 123">
            </div>
            <div class="input-group">
                <label>Discount Amount (Rs)</label>
                <input type="number" step="0.01" min="0.01" name="amount" required placeholder="0.00">
            </div>
            <div class="input-group">
                <label>Reason / Approval Ref</label>
                <input name="reason" placeholder="e.g. Manager approval">
            </div>
            <button class="btn" type="submit">Apply Discount</button>
        </form>
        <p class="muted" style="font-size: 12px; margin-top: 12px;">Note: This records a negative payment to reduce the order balance.</p>
    </div>

    <!-- VOID ORDER -->
    <div class="card">
        <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">🚫 Void Entire Order</h2>
        <form method="post" action="/discounts.php" style="display:grid; gap:16px;">
            <input type="hidden" name="action" value="void">
            <div class="input-group">
                <label>Order ID</label>
                <input type="number" min="1" name="order_id" required placeholder="e.g. 123">
            </div>
            <div class="input-group">
                <label>Void Reason</label>
                <input name="reason" placeholder="e.g. Incorrect items entered">
            </div>
            <button class="btn btn-danger" type="submit">Void Order</button>
        </form>
        <p class="muted" style="font-size: 12px; margin-top: 12px;">Warning: This will set the order status to VOID and nullify all revenue.</p>
    </div>
</div>

<div class="card">
    <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">📜 Recent Order Activity</h2>
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Status</th>
                    <th style="text-align:right;">Total Amount</th>
                    <th>Date & Time</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                    <tr><td colspan="4" class="muted" style="text-align:center; padding:20px;">No recent orders found.</td></tr>
                <?php else: ?>
                    <?php foreach ($orders as $o): ?>
                        <tr>
                            <td style="font-weight:700;">#<?= (int)$o['id'] ?></td>
                            <td>
                                <?php 
                                    $color = $o['status'] === 'void' ? 'var(--danger)' : ($o['status'] === 'paid' ? 'var(--success)' : 'var(--accent)');
                                ?>
                                <span class="pill" style="text-transform:uppercase; font-size:10px; background:<?= $color ?>; color:#fff; border:none;">
                                    <?= htmlspecialchars($o['status']) ?>
                                </span>
                            </td>
                            <td style="text-align:right; font-weight:700;">Rs <?= number_format((float)$o['total'], 2) ?></td>
                            <td class="muted"><?= date('M j, Y H:i', strtotime($o['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
