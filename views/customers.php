<div class="section-header">
    <h1 class="section-title">Customer Management</h1>
    <div style="display:flex; gap:12px; align-items:center;">
        <div class="pill" style="background:var(--accent-soft); color:var(--accent); border:none;">
            Total: <?= count($customers) ?>
        </div>
        <button class="btn" onclick="document.getElementById('add-modal').style.display='flex'">➕ New Customer</button>
    </div>
</div>

<?php if (!empty($message)): ?>
    <div class="card"
        style="border-left:4px solid var(--success); margin-bottom:24px; background:#f0fdf4; color:#166534; font-weight:600;">
        <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="card"
        style="border-left:4px solid var(--danger); margin-bottom:24px; background:#fef2f2; color:#991b1b; font-weight:600;">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<div class="card" style="margin-bottom:24px;">
    <form method="get" action="/customers.php" style="display:flex; gap:12px; align-items:flex-end;">
        <div style="flex:1;">
            <label class="muted">Search Customers</label>
            <input type="text" name="search" value="<?= htmlspecialchars($search ?? '') ?>"
                placeholder="Name, phone, or email..." style="width:100%; padding:10px;">
        </div>
        <div>
            <label class="muted">Sort By</label>
            <select name="sort" style="padding:10px;">
                <option value="total_visits" <?= ($sortBy ?? 'total_visits') === 'total_visits' ? 'selected' : '' ?>>Visits
                </option>
                <option value="total_spent" <?= ($sortBy ?? 'total_visits') === 'total_spent' ? 'selected' : '' ?>>Total
                    Spent</option>
                <option value="last_visit_date" <?= ($sortBy ?? 'total_visits') === 'last_visit_date' ? 'selected' : '' ?>>
                    Last Visit</option>
                <option value="name" <?= ($sortBy ?? 'total_visits') === 'name' ? 'selected' : '' ?>>Name</option>
            </select>
        </div>
        <div>
            <label class="muted">Order</label>
            <select name="order" style="padding:10px;">
                <option value="DESC" <?= ($sortOrder ?? 'DESC') === 'DESC' ? 'selected' : '' ?>>Descending</option>
                <option value="ASC" <?= ($sortOrder ?? 'DESC') === 'ASC' ? 'selected' : '' ?>>Ascending</option>
            </select>
        </div>
        <button class="btn" type="submit">Search</button>
    </form>
</div>

<div class="grid grid-2">
    <!-- Customer List -->
    <div class="card">
        <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">👥 All Customers</h2>
        <div style="overflow-x:auto; max-height:600px; overflow-y:auto;">
            <table style="width:100%; font-size:13px;">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Contact</th>
                        <th style="text-align:right;">
                            <?php
                            $visitsOrder = ($sortBy ?? 'total_visits') === 'total_visits' && ($sortOrder ?? 'DESC') === 'ASC' ? 'DESC' : 'ASC';
                            $visitsIcon = ($sortBy ?? 'total_visits') === 'total_visits'
                                ? (($sortOrder ?? 'DESC') === 'ASC' ? '↑' : '↓')
                                : '';
                            ?>
                            <a href="?sort=total_visits&order=<?= $visitsOrder ?>&search=<?= urlencode($search ?? '') ?>&customer_id=<?= (int) ($selectedCustomerId ?? 0) ?>"
                                style="color:inherit; text-decoration:none; display:flex; justify-content:flex-end; gap:4px; align-items:center;">
                                <span>Visits</span><span><?= $visitsIcon ?></span>
                            </a>
                        </th>
                        <th style="text-align:right;">
                            <?php
                            $spentOrder = ($sortBy ?? 'total_visits') === 'total_spent' && ($sortOrder ?? 'DESC') === 'ASC' ? 'DESC' : 'ASC';
                            $spentIcon = ($sortBy ?? 'total_visits') === 'total_spent'
                                ? (($sortOrder ?? 'DESC') === 'ASC' ? '↑' : '↓')
                                : '';
                            ?>
                            <a href="?sort=total_spent&order=<?= $spentOrder ?>&search=<?= urlencode($search ?? '') ?>&customer_id=<?= (int) ($selectedCustomerId ?? 0) ?>"
                                style="color:inherit; text-decoration:none; display:flex; justify-content:flex-end; gap:4px; align-items:center;">
                                <span>Total Spent</span><span><?= $spentIcon ?></span>
                            </a>
                        </th>
                        <th>
                            <?php
                            $lastVisitOrder = ($sortBy ?? 'total_visits') === 'last_visit_date' && ($sortOrder ?? 'DESC') === 'ASC' ? 'DESC' : 'ASC';
                            $lastVisitIcon = ($sortBy ?? 'total_visits') === 'last_visit_date'
                                ? (($sortOrder ?? 'DESC') === 'ASC' ? '↑' : '↓')
                                : '';
                            ?>
                            <a href="?sort=last_visit_date&order=<?= $lastVisitOrder ?>&search=<?= urlencode($search ?? '') ?>&customer_id=<?= (int) ($selectedCustomerId ?? 0) ?>"
                                style="color:inherit; text-decoration:none; display:flex; gap:4px; align-items:center;">
                                <span>Last Visit</span><span><?= $lastVisitIcon ?></span>
                            </a>
                        </th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($customers)): ?>
                        <tr>
                            <td colspan="5" class="muted" style="padding:20px; text-align:center;">No customers found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($customers as $c): ?>
                            <tr style="cursor:pointer; <?= $selectedCustomerId == $c['id'] ? 'background:#eff6ff;' : '' ?>"
                                onclick="window.location.href='?customer_id=<?= (int) $c['id'] ?>&search=<?= urlencode($search ?? '') ?>&sort=<?= htmlspecialchars($sortBy ?? 'total_visits') ?>&order=<?= htmlspecialchars($sortOrder ?? 'DESC') ?>'">
                                <td><strong><?= htmlspecialchars($c['name']) ?></strong></td>
                                <td class="muted" style="font-size:12px;">
                                    <?php if ($c['phone']): ?>
                                        📞 <?= htmlspecialchars($c['phone']) ?><br>
                                    <?php endif; ?>
                                    <?php if ($c['email']): ?>
                                        ✉️ <?= htmlspecialchars($c['email']) ?>
                                    <?php endif; ?>
                                </td>
                                <td style="text-align:right; font-weight:700; color:var(--accent);">
                                    <?= (int) $c['total_visits'] ?>
                                </td>
                                <td style="text-align:right; font-weight:700; color:var(--success);">Rs
                                    <?= number_format((float) $c['total_spent'], 2) ?>
                                </td>
                                <td class="muted" style="font-size:11px;">
                                    <?= $c['last_visit_date'] ? date('M j, Y', strtotime($c['last_visit_date'])) : '—' ?>
                                </td>
                                <td>
                                    <a href="/credit.php?open_limit_for=<?= $c['id'] ?>" class="btn"
                                        style="padding:4px 8px; font-size:11px; text-decoration:none;"
                                        onclick="event.stopPropagation();">
                                        💳 Manage Credit
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Order History -->
    <div class="card">
        <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">
            📋 Order History
            <?php if ($selectedCustomerId > 0): ?>
                <span class="muted" style="font-size:14px; font-weight:normal;">
                    (<?= count($orderHistory) ?> orders)
                </span>
            <?php endif; ?>
        </h2>
        <?php if ($selectedCustomerId <= 0): ?>
            <div class="muted" style="padding:40px; text-align:center;">
                Select a customer from the list to view their order history.
            </div>
        <?php elseif (empty($orderHistory)): ?>
            <div class="muted" style="padding:40px; text-align:center;">
                No orders found for this customer.
            </div>
        <?php else: ?>
            <div style="overflow-x:auto; max-height:600px; overflow-y:auto;">
                <table style="width:100%; font-size:12px;">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Date</th>
                            <th>Table/Service</th>
                            <th style="text-align:right;">Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orderHistory as $order): ?>
                            <tr>
                                <td>
                                    <a href="/pos-receipt.php?id=<?= (int) $order['id'] ?>"
                                        style="color:var(--accent); font-weight:700; text-decoration:underline;">
                                        #<?= (int) $order['id'] ?>
                                    </a>
                                </td>
                                <td class="muted"><?= date('M j, Y H:i', strtotime($order['created_at'])) ?></td>
                                <td>
                                    <?= htmlspecialchars($order['table_name'] ?? '—') ?>
                                    <span class="muted" style="font-size:11px;">
                                        (<?= htmlspecialchars($order['service_mode']) ?>)
                                    </span>
                                </td>
                                <td style="text-align:right; font-weight:700;">Rs
                                    <?= number_format((float) $order['total'], 2) ?>
                                </td>
                                <td>
                                    <span class="pill" style="font-size:10px; text-transform:uppercase;">
                                        <?= htmlspecialchars($order['status']) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Add Customer Modal -->
<div id="add-modal"
    style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:1000; align-items:center; justify-content:center;">
    <div class="card" style="width:100%; max-width:500px; padding:24px;">
        <h2 style="margin-top:0;">Add New Customer</h2>
        <form method="post" action="/customers.php">
            <input type="hidden" name="action" value="create_customer">

            <div class="input-group">
                <label>Name *</label>
                <input type="text" name="name" required placeholder="e.g. John Doe">
            </div>

            <div class="input-group">
                <label>Phone Number</label>
                <input type="text" name="phone" placeholder="e.g. 03001234567">
            </div>

            <div class="input-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="e.g. john@example.com">
            </div>

            <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:20px;">
                <button type="button" class="btn"
                    style="background:transparent; border:1px solid var(--border); color:var(--text);"
                    onclick="document.getElementById('add-modal').style.display='none'">Cancel</button>
                <button type="submit" class="btn" style="background:var(--success);">Create Customer</button>
            </div>
        </form>
    </div>
</div>