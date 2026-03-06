<div class="section-header">
    <div>
        <h1 class="section-title">Active Dine-In Tables</h1>
        <div class="muted">Manage and settle payments for occupied tables</div>
    </div>
    <a href="/pos.php" class="btn" style="text-decoration:none;">➕ New Order</a>
</div>

<?php if (isset($_GET['message'])): ?>
    <div class="card"
        style="border-left:4px solid var(--success); margin-bottom:24px; background:#f0fdf4; color:#166534; font-weight:600;">
        <?= htmlspecialchars($_GET['message']) ?>
    </div>
<?php endif; ?>
<?php if (isset($_GET['error'])): ?>
    <div class="card"
        style="border-left:4px solid var(--danger); margin-bottom:24px; background:#fef2f2; color:#991b1b; font-weight:600;">
        <?= htmlspecialchars($_GET['error']) ?>
    </div>
<?php endif; ?>



<div class="grid grid-3">
    <?php if (empty($orders)): ?>
        <div class="card" style="grid-column: span 3; padding: 40px; text-align: center;">
            <div style="font-size: 40px; margin-bottom: 20px;">🍽️</div>
            <h3 style="margin: 0; color: var(--text-muted);">No Active Tables</h3>
            <p class="muted">All tables are currently free. Start a new order from the POS.</p>
        </div>
    <?php else: ?>
        <?php foreach ($orders as $o): ?>
            <div class="card" style="padding:0; overflow:hidden; border: 1px solid var(--border); border-radius: 20px;">
                <div
                    style="background: var(--accent-soft); padding: 20px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <div
                            style="font-size: 12px; font-weight: 700; color: var(--accent); text-transform: uppercase; letter-spacing: 1px;">
                            Table</div>
                        <div style="font-size: 24px; font-weight: 800;">
                            <?= htmlspecialchars($o['table_name'] ?? 'Counter') ?>
                        </div>
                    </div>
                    <div style="text-align: right;">
                        <span class="pill"
                            style="background: var(--warning-soft); color: var(--warning); font-weight: 800; font-size: 11px;">PENDING
                            PAYMENT</span>
                        <div class="muted" style="font-size: 11px; margin-top: 4px;">
                            <?= date('H:i', strtotime($o['created_at'])) ?> (
                            <?= floor((time() - strtotime($o['created_at'])) / 60) ?>m ago)
                        </div>
                    </div>
                </div>
                <div style="padding: 20px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                        <span class="muted">Order #<?= $o['id'] ?></span>
                        <span style="font-weight: 700; color: var(--success); font-size: 18px;">Rs
                            <?= number_format($o['total'], 2) ?></span>
                    </div>

                    <div
                        style="background: #f8fafc; padding: 12px; border-radius: 12px; margin-bottom: 15px; border: 1px solid var(--border);">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                            <span
                                style="font-size: 11px; font-weight: 700; color: var(--text-muted); text-transform: uppercase;">Waiter</span>
                            <span
                                style="font-size: 12px; font-weight: 600;"><?= htmlspecialchars($o['waiter_name'] ?? 'Not Assigned') ?></span>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                            <span
                                style="font-size: 11px; font-weight: 700; color: var(--text-muted); text-transform: uppercase;">Persons</span>
                            <span style="font-size: 12px; font-weight: 600;"><?= (int) ($o['guest_count'] ?? 1) ?></span>
                        </div>
                        <?php if ($o['tip_amount'] > 0): ?>
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <span
                                    style="font-size: 11px; font-weight: 700; color: var(--success); text-transform: uppercase;">Tip</span>
                                <span style="font-size: 12px; font-weight: 800; color: var(--success);">Rs
                                    <?= number_format($o['tip_amount'], 2) ?></span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 8px;">
                        <a href="/pos-receipt.php?id=<?= $o['id'] ?>&mode=kot" class="btn"
                            style="text-decoration:none; background: var(--panel); color: var(--text); border: 1px solid var(--border); font-size: 11px; text-align: center; padding: 10px; font-weight: 600;">Reprint
                            KOT</a>
                        <a href="/pos-receipt.php?id=<?= $o['id'] ?>&mode=customer" class="btn"
                            style="text-decoration:none; background: var(--panel); color: var(--text); border: 1px solid var(--border); font-size: 11px; text-align: center; padding: 10px; font-weight: 600;">Reprint
                            Rec</a>
                        <button class="btn" style="background: var(--accent); font-size: 11px; padding: 10px; font-weight: 700;"
                            onclick="settleOrder(<?= $o['id'] ?>)">Settle Bill</button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Settlement Modal -->
<div id="settle-modal"
    style="display:none; position:fixed; top:0; left:0; right:0; bottom:0; background:rgba(0,0,0,0.5); z-index:100; align-items:center; justify-content:center;">
    <div class="card" style="width:100%; max-width:400px; padding:24px; box-shadow:0 20px 25px -5px rgba(0,0,0,0.1);">
        <h3 style="margin-top:0;">💰 Settle Order</h3>
        <p class="muted" id="settle-modal-desc">Select payment method</p>

        <form id="settle-form" method="post" action="/pos-active.php" style="display:grid; gap:16px;">
            <input type="hidden" name="action" value="settle_order">
            <input type="hidden" name="order_id" id="settle-order-id">

            <div class="input-group">
                <label>Payment Method</label>
                <select name="payment_method" id="settle-method" required onchange="toggleCustomerSelect(this.value)">
                    <option value="cash">💵 Cash</option>
                    <option value="card">💳 Card</option>
                    <option value="pending">⏳ Pending (Pay Later)</option>
                    <option value="credit">🤝 Credit (Owe)</option>
                </select>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                <div class="input-group">
                    <label>Waiter / Server</label>
                    <select name="waiter_id" id="settle-waiter"
                        style="padding: 10px; border-radius: 8px; border: 1px solid var(--border); width: 100%;">
                        <option value="">Select Waiter</option>
                        <?php if (!empty($staff)):
                            foreach ($staff as $s): ?>
                                <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
                            <?php endforeach; endif; ?>
                    </select>
                </div>
                <div class="input-group">
                    <label>Tip (Rs)</label>
                    <input type="number" step="0.01" min="0" name="tip" value="0"
                        style="padding: 10px; border-radius: 8px; border: 1px solid var(--border); width: 100%;">
                </div>
            </div>

            <div class="input-group" id="settle-customer-div" style="display:none;">
                <label>Select Customer</label>
                <select name="customer_id" id="settle-customer" style="width:100%;">
                    <option value="">Choose Customer...</option>
                    <?php if (!empty($allCustomers)):
                        foreach ($allCustomers as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?>
                                (<?= htmlspecialchars($c['phone']) ?>)</option>
                        <?php endforeach; endif; ?>
                </select>
                <div class="muted" style="font-size:11px; margin-top:4px;">* Required for Credit. Will update order
                    customer.</div>
            </div>

            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:12px; margin-top:8px;">
                <button type="button" class="btn" onclick="document.getElementById('settle-modal').style.display='none'"
                    style="background:transparent; color:var(--text); border:1px solid var(--border);">Cancel</button>
                <button type="submit" class="btn" style="background:var(--success);">Complete</button>
            </div>
        </form>
    </div>
</div>

<script>
    function settleOrder(id) {
        document.getElementById('settle-order-id').value = id;
        document.getElementById('settle-modal-desc').innerText = 'Settle Order #' + id;
        document.getElementById('settle-modal').style.display = 'flex';
        document.getElementById('settle-method').value = 'cash';
        toggleCustomerSelect('cash');
    }

    function toggleCustomerSelect(method) {
        const div = document.getElementById('settle-customer-div');
        const select = document.getElementById('settle-customer');
        if (method === 'credit') {
            div.style.display = 'block';
            select.required = true;
        } else {
            div.style.display = 'none';
            select.required = false;
        }
    }
</script>