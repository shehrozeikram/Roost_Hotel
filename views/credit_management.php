<div class="section-header">
    <div>
        <h1 class="section-title">Credit Management</h1>
        <div class="muted">Manage trusted customers, credit limits, and payments.</div>
    </div>
    <div style="display:flex; gap:12px; align-items:center;">
        <button class="btn" onclick="openPaymentModal()" style="background:var(--success);">💰 Receive Payment</button>
        <button class="btn" onclick="openLimitModal()">⚙️ Enable/Edit Limit</button>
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
    <h2 style="margin-top:0; font-size:18px; margin-bottom:20px;">Active Credit Accounts</h2>
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Phone</th>
                    <th style="text-align:right;">Current Balance</th>
                    <th style="text-align:right;">Credit Limit</th>
                    <th style="text-align:center;">Status</th>
                    <th style="text-align:right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($customers as $c): ?>
                    <?php
                    $balance = (float) $c['current_balance'];
                    $limit = (float) $c['credit_limit'];
                    $usage = $limit > 0 ? ($balance / $limit) * 100 : 0;
                    $bg = '#fff';
                    if ($usage >= 90)
                        $bg = '#fee2e2';
                    ?>
                    <tr style="background:<?= $bg ?>">
                        <td style="font-weight:700;">
                            <?= htmlspecialchars($c['name']) ?>
                        </td>
                        <td>
                            <?= htmlspecialchars($c['phone']) ?>
                        </td>
                        <td style="text-align:right; font-weight:700; color:<?= $balance > 0 ? '#dc2626' : '#166534' ?>">
                            Rs
                            <?= number_format($balance, 2) ?>
                        </td>
                        <td style="text-align:right;">Rs
                            <?= number_format($limit, 2) ?>
                        </td>
                        <td style="text-align:center;">
                            <?php if ($c['allow_credit']): ?>
                                <span class="pill" style="background:#dcfce7; color:#166534;">Active</span>
                            <?php else: ?>
                                <span class="pill" style="background:#f1f5f9; color:#64748b;">Suspended</span>
                            <?php endif; ?>
                        </td>
                        <td style="text-align:right;">
                            <a href="/credit-ledger.php?id=<?= $c['id'] ?>" class="btn"
                                style="padding:4px 10px; font-size:12px; text-decoration:none;">📜 Ledger</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($customers)): ?>
                    <tr>
                        <td colspan="6" style="text-align:center; padding:20px;" class="muted">No active credit accounts
                            found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Enable/Edit Limit Modal -->
<div id="limit-modal"
    style="position:fixed; inset:0; background:rgba(0,0,0,0.5); display:none; align-items:center; justify-content:center; z-index:100;">
    <div class="card" style="width:500px;">
        <h2 style="margin-top:0;">Enable/Edit Credit Customer</h2>
        <form method="post" action="/credit.php" style="display:grid; gap:16px;">
            <input type="hidden" name="action" value="enable_credit">
            <div class="input-group">
                <label>Select Customer</label>
                <select name="customer_id" required id="limit-customer-select">
                    <option value="">Choose...</option>
                    <?php foreach ($allCustomers as $ac): ?>
                        <option value="<?= $ac['id'] ?>">
                            <?= htmlspecialchars($ac['name']) ?> (
                            <?= $ac['phone'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="input-group">
                <label>Credit Limit (Rs)</label>
                <input type="number" step="0.01" name="limit" required placeholder="e.g. 50000" id="limit-input">
            </div>
            <div class="input-group" style="display:flex; align-items:center; gap:8px;">
                <input type="checkbox" name="allow_credit" id="allow-credit-check" value="1" checked
                    style="width:20px; height:20px;">
                <label for="allow-credit-check">Allow buying on credit</label>
            </div>
            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" class="btn" style="background:#64748b;"
                    onclick="document.getElementById('limit-modal').style.display='none'">Cancel</button>
                <button type="submit" class="btn">Save Settings</button>
            </div>
        </form>
    </div>
</div>

<!-- Payment Modal -->
<div id="payment-modal"
    style="position:fixed; inset:0; background:rgba(0,0,0,0.5); display:none; align-items:center; justify-content:center; z-index:100;">
    <div class="card" style="width:500px;">
        <h2 style="margin-top:0;">Receive Payment</h2>
        <form method="post" action="/credit.php" style="display:grid; gap:16px;">
            <input type="hidden" name="action" value="add_payment">
            <div class="input-group">
                <label>Customer</label>
                <select name="customer_id" required onchange="filterUnpaidOrders(this.value)"
                    id="payment-customer-select">
                    <option value="">Choose customer...</option>
                    <?php foreach ($customers as $c): ?>
                        <option value="<?= $c['id'] ?>">
                            <?= htmlspecialchars($c['name']) ?> (Bal:
                            <?= number_format($c['current_balance']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="input-group" id="order-select-group">
                <label>Order to Pay (Optional)</label>
                <select name="order_id" id="payment-order-select" onchange="updateAmountFromOrder(this)">
                    <option value="">General Payment (Not linked to specific order)</option>
                </select>
                <div class="muted" style="font-size: 11px; margin-top: 4px;">Selecting an order will auto-fill the
                    amount.</div>
            </div>
            <div class="input-group">
                <label>Amount Received (Rs)</label>
                <input type="number" step="0.01" name="amount" required placeholder="0.00" id="payment-amount-input">
            </div>
            <div class="input-group">
                <label>Note / Reference</label>
                <input type="text" name="note" id="payment-note-input" placeholder="Optional note">
            </div>
            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" class="btn" style="background:#64748b;"
                    onclick="document.getElementById('payment-modal').style.display='none'">Cancel</button>
                <button type="submit" class="btn" style="background:var(--success);">Record Payment</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openLimitModal() {
        document.getElementById('limit-modal').style.display = 'flex';
    }
    function openPaymentModal() {
        document.getElementById('payment-modal').style.display = 'flex';
        // Trigger filter if customer is already selected
        const select = document.getElementById('payment-customer-select');
        if (select && select.value) {
            filterUnpaidOrders(select.value);
        }
    }

    const unpaidOrdersData = <?= json_encode($unpaidOrders) ?>;

    function filterUnpaidOrders(customerId) {
        const orderSelect = document.getElementById('payment-order-select');
        orderSelect.innerHTML = '<option value="">General Payment (Not linked to specific order)</option>';

        if (!customerId || !unpaidOrdersData[customerId]) {
            return;
        }

        unpaidOrdersData[customerId].forEach(order => {
            const date = new Date(order.created_at).toLocaleDateString('en-GB', { day: 'numeric', month: 'short' });
            const option = document.createElement('option');
            option.value = order.id;
            option.textContent = `Order #${order.id} (${date}) - Rs ${parseFloat(order.total).toLocaleString()}`;
            option.dataset.amount = order.total;
            orderSelect.appendChild(option);
        });
    }

    function updateAmountFromOrder(select) {
        const amountInput = document.getElementById('payment-amount-input');
        const noteInput = document.getElementById('payment-note-input');
        const selectedOption = select.options[select.selectedIndex];

        if (selectedOption.value && selectedOption.dataset.amount) {
            amountInput.value = parseFloat(selectedOption.dataset.amount);
            noteInput.value = `Payment for Order #${selectedOption.value}`;
        } else {
            // Don't clear if it's a general payment, just let user type
        }
    }

    // Auto-open modal if requested
    document.addEventListener('DOMContentLoaded', () => {
        const urlParams = new URLSearchParams(window.location.search);
        const openFor = urlParams.get('open_limit_for');
        if (openFor) {
            const select = document.getElementById('limit-customer-select');
            if (select) {
                select.value = openFor;
                openLimitModal();
            }
        }

        const openPaymentFor = urlParams.get('open_payment_for');
        if (openPaymentFor) {
            const select = document.getElementById('payment-customer-select');
            if (select) {
                select.value = openPaymentFor;
                openPaymentModal();
            }
        }
    });
</script>