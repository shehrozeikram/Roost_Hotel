<div class="section-header">
    <div>
        <h1 class="section-title">Pending Bills</h1>
        <div class="muted">Track and settle "Pay Later" payments from POS, Rooms, and Events.</div>
    </div>
</div>

<?php if ($message): ?>
    <div class="card"
        style="border-left:4px solid var(--success); margin-bottom:24px; background:#f0fdf4; color:#166534; font-weight:600;">
        <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="card"
        style="border-left:4px solid var(--danger); margin-bottom:24px; background:#fef2f2; color:#991b1b; font-weight:600;">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<div class="card">
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Source</th>
                    <th>Reference</th>
                    <th>Customer Name</th>
                    <th>Phone</th>
                    <th style="text-align:right;">Amount</th>
                    <th style="text-align:right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pendingBills as $bill): ?>
                    <tr>
                        <td>
                            <?= date('d M Y, H:i', strtotime($bill['created_at'])) ?>
                        </td>
                        <td>
                            <span class="pill" style="background: var(--accent-soft); color: var(--accent);">
                                <?= htmlspecialchars($bill['source']) ?>
                            </span>
                        </td>
                        <td>#
                            <?= htmlspecialchars($bill['reference_id']) ?>
                        </td>
                        <td style="font-weight: 700;">
                            <?= htmlspecialchars($bill['customer_name'] ?: 'Guest') ?>
                        </td>
                        <td>
                            <?= htmlspecialchars($bill['customer_phone'] ?: '-') ?>
                        </td>
                        <td style="text-align:right; font-weight: 700; color: var(--danger);">
                            Rs
                            <?= number_format($bill['amount'], 2) ?>
                        </td>
                        <td style="text-align:right;">
                            <button class="btn" style="padding: 6px 12px; font-size: 12px; background: var(--success);"
                                onclick="event.preventDefault(); openSettleModal(<?= (int) $bill['payment_id'] ?>, <?= htmlspecialchars(json_encode($bill['source'])) ?>, <?= (float) $bill['amount'] ?>, <?= htmlspecialchars(json_encode($bill['customer_name'] ?? 'Guest')) ?>)">
                                ✅ Settle
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($pendingBills)): ?>
                    <tr>
                        <td colspan="7" style="text-align:center; padding:40px;" class="muted">No pending bills found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Settlement Modal -->
<div id="settle-modal"
    style="position:fixed; inset:0; background:rgba(0,0,0,0.5); display:none; align-items:center; justify-content:center; z-index:100; backdrop-filter: blur(4px);">
    <div class="card" style="width:450px; border-radius: 24px;">
        <h2 style="margin-top:0; font-size: 20px;">Settle Pending Bill</h2>
        <div id="settle-info"
            style="margin-bottom: 20px; padding: 16px; background: #f8fafc; border-radius: 12px; font-size: 14px;">
            <!-- Dynamic Info -->
        </div>
        <form method="post" action="/pending-settle.php" style="display:grid; gap:16px;">
            <input type="hidden" name="payment_id" id="settle-payment-id">
            <input type="hidden" name="source" id="settle-source">
            <div class="input-group">
                <label>Settlement Method</label>
                <select name="settle_method" required style="padding: 14px;">
                    <option value="cash">💵 Cash</option>
                    <option value="card">💳 Card</option>
                    <option value="credit">🤝 Add to Credit Account</option>
                </select>
            </div>
            <div style="display:flex; gap:10px; justify-content:flex-end; margin-top: 10px;">
                <button type="button" class="btn" style="background:#64748b; box-shadow: none;"
                    onclick="closeSettleModal()">Cancel</button>
                <button type="submit" class="btn" style="background:var(--success);">Confirm Settlement</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openSettleModal(id, source, amount, name) {
        console.log('Opening settle modal for ID:', id, 'Source:', source);
        const modal = document.getElementById('settle-modal');
        const payIdInput = document.getElementById('settle-payment-id');
        const sourceInput = document.getElementById('settle-source');
        const infoDiv = document.getElementById('settle-info');

        if (!modal || !payIdInput || !sourceInput || !infoDiv) {
            console.error('Settle modal elements missing!');
            return;
        }

        payIdInput.value = id;
        sourceInput.value = source;
        document.getElementById('settle-info').innerHTML = `
            <strong>Customer:</strong> ${name || 'Guest'}<br>
            <strong>Source:</strong> ${source} Bill<br>
            <strong>Amount to Settle:</strong> <span style="color:var(--danger); font-weight:800;">Rs ${amount.toLocaleString(undefined, { minimumFractionDigits: 2 })}</span>
        `;
        document.getElementById('settle-modal').style.display = 'flex';
    }

    function closeSettleModal() {
        document.getElementById('settle-modal').style.display = 'none';
    }
</script>