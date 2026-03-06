<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin: 0 0 16px 0;">
        <h1 style="margin:0;">Folio</h1>
        <a href="/folio-receipt.php?booking_id=<?= (int) $booking['id'] ?>" target="_blank" class="btn"
            style="background:var(--accent-2);">🖨️ Print Receipt</a>
    </div>
    <div class="muted" style="margin-bottom:8px;">
        Booking #<?= (int) $booking['id'] ?> — Room <?= htmlspecialchars($booking['room']) ?> — Guest
        <?= htmlspecialchars($booking['guest_name']) ?>
    </div>
    <div class="muted" style="margin-bottom:8px;">
        Stay: <?= htmlspecialchars($booking['check_in']) ?> to <?= htmlspecialchars($booking['check_out']) ?> | Status:
        <?= htmlspecialchars($booking['status']) ?>
    </div>
    <?php if (!empty($booking['guest_cnic']) || !empty($booking['guest_address'])): ?>
        <div class="muted" style="margin-bottom:12px; font-size:13px; background:#f1f5f9; padding:8px; border-radius:8px;">
            <?php if (!empty($booking['guest_cnic'])): ?>
                <strong>CNIC:</strong> <?= htmlspecialchars($booking['guest_cnic']) ?> &nbsp;&nbsp;
            <?php endif; ?>
            <?php if (!empty($booking['guest_address'])): ?>
                <strong>Address:</strong> <?= htmlspecialchars($booking['guest_address']) ?>
            <?php endif; ?>
        </div>
    <?php endif; ?>
    <div class="card" style="background:#ecfdf3; margin-bottom:12px;">
        <div class="muted">Balance</div>
        <div style="font-size:24px; font-weight:700; color:<?= ($balance >= 0) ? '#0f766e' : '#b91c1c' ?>;">
            Rs.<?= number_format($balance, 2) ?>
        </div>
        <div class="muted">Charges: Rs.<?= number_format(array_sum(array_column($charges, 'amount')), 2) ?> | Payments:
            Rs.<?= number_format(array_sum(array_column($payments ?? [], 'amount')), 2) ?></div>
    </div>

    <?php if (!empty($message)): ?>
        <div class="card" style="border-left:4px solid #10b981; margin-bottom:12px;"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
        <div class="card" style="border-left:4px solid #ef4444; margin-bottom:12px; color:#b91c1c;">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <div class="grid grid-2" style="margin-bottom:12px;">
        <div class="card" style="background:#f8fafc;">
            <div class="muted">Charges</div>
            <table style="width:100%; border-collapse:collapse; margin-top:8px;">
                <thead>
                    <tr>
                        <th style="text-align:left; padding:8px; border-bottom:1px solid var(--border);">Room Ref</th>
                        <th style="text-align:right; padding:8px; border-bottom:1px solid var(--border);">Amount</th>
                        <th style="text-align:left; padding:8px; border-bottom:1px solid var(--border);">Note</th>
                        <th style="text-align:left; padding:8px; border-bottom:1px solid var(--border);">When</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($charges)): ?>
                        <tr>
                            <td colspan="4" class="muted" style="padding:8px;">No charges yet.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($charges as $c): ?>
                            <tr>
                                <td style="padding:8px;"><?= htmlspecialchars($c['room_ref'] ?? '-') ?></td>
                                <td style="padding:8px; text-align:right;">Rs.<?= number_format((float) $c['amount'], 2) ?></td>
                                <td style="padding:8px;"><?= htmlspecialchars($c['note'] ?? '-') ?></td>
                                <td style="padding:8px;" class="muted"><?= htmlspecialchars($c['created_at']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="card" style="background:#f8fafc;">
            <div class="muted">Payments</div>
            <table style="width:100%; border-collapse:collapse; margin-top:8px;">
                <thead>
                    <tr>
                        <th style="text-align:left; padding:8px; border-bottom:1px solid var(--border);">Method</th>
                        <th style="text-align:right; padding:8px; border-bottom:1px solid var(--border);">Amount</th>
                        <th style="text-align:left; padding:8px; border-bottom:1px solid var(--border);">Note</th>
                        <th style="text-align:left; padding:8px; border-bottom:1px solid var(--border);">When</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($payments)): ?>
                        <tr>
                            <td colspan="4" class="muted" style="padding:8px;">No payments yet.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($payments as $p): ?>
                            <tr>
                                <td style="padding:8px;"><?= htmlspecialchars($p['method']) ?></td>
                                <td style="padding:8px; text-align:right;">Rs.<?= number_format((float) $p['amount'], 2) ?></td>
                                <td style="padding:8px;"><?= htmlspecialchars($p['note'] ?? '-') ?></td>
                                <td style="padding:8px;" class="muted"><?= htmlspecialchars($p['created_at']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="grid grid-2">
        <div class="card">
            <h3 style="margin-top:0;">Record Payment</h3>
            <form method="post" action="/folio.php" style="display:grid; gap:10px;">
                <input type="hidden" name="booking_id" value="<?= (int) $booking['id'] ?>">
                <input type="hidden" name="action" value="add_payment">
                <div>
                    <label class="muted">Amount (Rs)</label><br>
                    <input type="number" step="0.01" min="0.01" name="amount" required
                        style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;">
                </div>
                <div>
                    <label class="muted">Method</label><br>
                    <select name="method"
                        style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;"
                        onchange="document.getElementById('credit-cust-div').style.display = (this.value === 'credit' ? 'block' : 'none');">
                        <option value="cash">Cash</option>
                        <option value="card">Card</option>
                        <option value="pending">Pending (Pay Later)</option>
                        <option value="transfer">Transfer</option>
                        <option value="credit">Credit (Owe)</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div id="credit-cust-div" style="display:none;">
                    <label class="muted">Select Credit Customer</label><br>
                    <select name="customer_id"
                        style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;">
                        <option value="">Select Customer...</option>
                        <?php if (!empty($allCustomers)):
                            foreach ($allCustomers as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?>
                                    (<?= htmlspecialchars($c['phone']) ?>)</option>
                            <?php endforeach; endif; ?>
                    </select>
                </div>
                <div>
                    <label class="muted">Note</label><br>
                    <input type="text" name="note"
                        style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;"
                        placeholder="Optional">
                </div>
                <div><button class="btn" type="submit">Add Payment</button></div>
            </form>
        </div>

        <div class="card" style="background: #fffafa; border: 1px solid #fee2e2;">
            <h3 style="margin-top:0; color: #991b1b;">➕ Record Extra Charge</h3>
            <p class="muted" style="font-size: 13px; margin-bottom: 12px;">Use this to add Laundry, Cleaning, or other
                service bills.</p>
            <form method="post" action="/folio.php" style="display:grid; gap:10px;">
                <input type="hidden" name="booking_id" value="<?= (int) $booking['id'] ?>">
                <input type="hidden" name="action" value="add_charge">
                <div>
                    <label class="muted">Service / Item (Note)</label><br>
                    <input type="text" name="note" required placeholder="e.g. Laundry Bill"
                        style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;">
                </div>
                <div>
                    <label class="muted">Amount (Rs)</label><br>
                    <input type="number" step="0.01" min="0.01" name="amount" required
                        style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;">
                </div>
                <div>
                    <label class="muted">Reference (Optional)</label><br>
                    <input type="text" name="room_ref" placeholder="e.g. LND-001"
                        style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;">
                </div>
                <div><button class="btn" type="submit" style="background: #ef4444;">Add Charge</button></div>
            </form>
        </div>
    </div>
</div>