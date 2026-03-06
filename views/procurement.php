<div class="section-header">
    <h1 class="section-title">Procurement & Supply</h1>
    <div class="pill">Open POs: <?= $poCount ?></div>
</div>

<?php if (!empty($message)): ?>
    <div class="card"
        style="border-left:4px solid var(--success); margin-bottom:24px; background:#f0fdf4; color:#166534; font-weight:600;">
        <?= htmlspecialchars($message) ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="card"
        style="border-left:4px solid var(--danger); margin-bottom:24px; background:#fef2f2; color:#991b1b; font-weight:600;">
        <?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="grid grid-2" style="margin-bottom:32px;">
    <div class="card">
        <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">🏢 Add New Supplier</h2>
        <form method="post" action="/procurement.php" style="display:grid; gap:16px;">
            <input type="hidden" name="action" value="supplier">
            <div class="input-group">
                <label>Supplier Name</label>
                <input name="name" required placeholder="e.g. Azad Foods">
            </div>
            <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 12px;">
                <div class="input-group">
                    <label>Contact Person</label>
                    <input name="contact" placeholder="Name">
                </div>
                <div class="input-group">
                    <label>Phone Number</label>
                    <input name="phone" placeholder="+92...">
                </div>
            </div>
            <div class="input-group">
                <label>Email Address</label>
                <input name="email" type="email" placeholder="supplier@example.pk">
            </div>
            <button class="btn" type="submit">Save Supplier</button>
        </form>
    </div>

    <div class="card">
        <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">📝 Create Draft PO</h2>
        <form method="post" action="/procurement.php" style="display:grid; gap:16px;">
            <input type="hidden" name="action" value="po">
            <div class="input-group">
                <label>Select Supplier</label>
                <select name="supplier_id" required>
                    <option value="">Select</option>
                    <?php foreach ($suppliers as $s): ?>
                        <option value="<?= (int) $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="input-group">
                <label>Item to Order</label>
                <select name="item_id" required>
                    <option value="">Select</option>
                    <?php foreach ($items as $i): ?>
                        <option value="<?= (int) $i['id'] ?>"><?= htmlspecialchars($i['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="grid" style="grid-template-columns: 1fr 1fr 1fr; gap: 12px;">
                <div class="input-group">
                    <label>Quantity</label>
                    <input type="number" step="0.001" min="0.001" name="qty" required>
                </div>
                <div class="input-group">
                    <label>Unit</label>
                    <select name="unit_id" required>
                        <option value="">Select unit</option>
                        <?php foreach ($units as $u): ?>
                            <option value="<?= (int) $u['id'] ?>"><?= htmlspecialchars($u['symbol']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="input-group">
                    <label>Estimated Unit Cost (Rs)</label>
                    <input type="number" step="0.01" min="0" name="unit_cost" required>
                </div>
            </div>
            <div class="input-group">
                <label>Expected Delivery</label>
                <input type="date" name="expected_at">
            </div>
            <button class="btn" type="submit"
                style="background:var(--accent-2); box-shadow: 0 4px 14px 0 rgba(124,58,237,0.39);">Generate Purchase
                Order</button>
        </form>
    </div>
</div>

<div class="grid grid-2" style="margin-bottom:32px;">
    <div class="card">
        <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">🧾 Record Supplier Invoice</h2>
        <form method="post" action="/procurement.php" style="display:grid; gap:16px;">
            <input type="hidden" name="action" value="invoice">
            <div class="input-group">
                <label>Supplier</label>
                <select name="supplier_id" required>
                    <option value="">Select</option>
                    <?php foreach ($suppliers as $s): ?>
                        <option value="<?= (int) $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="grid" style="grid-template-columns: 1fr 1.5fr; gap: 12px;">
                <div class="input-group">
                    <label>Invoice #</label>
                    <input name="invoice_number" required placeholder="INV-001">
                </div>
                <div class="input-group">
                    <label>Total Amount (Rs)</label>
                    <input type="number" step="0.01" min="0.01" name="amount" required>
                </div>
            </div>
            <div class="input-group">
                <label>Link to GRN (Verification)</label>
                <select name="grn_item_id">
                    <option value="">Manual Entry (No GRN)</option>
                    <?php foreach ($grnItems as $gi): ?>
                        <option value="<?= (int) $gi['id'] ?>">GRN #<?= (int) $gi['id'] ?>:
                            <?= htmlspecialchars($gi['name']) ?> (<?= number_format($gi['qty'], 1) ?> items)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="input-group">
                <label>Invoice Date</label>
                <input type="date" name="invoice_date" value="<?= date('Y-m-d') ?>" required>
            </div>
            <button class="btn" type="submit">Log Final Invoice</button>
        </form>
    </div>

    <div class="card">
        <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">🔔 3-Way Match Audit</h2>
        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>PO</th>
                        <th>GRN</th>
                        <th>Inv</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($match)): ?>
                        <tr>
                            <td colspan="5" class="muted" style="padding:20px; text-align:center;">No recent matches to
                                display.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($match as $m): ?>
                            <?php $isMatch = ($m['po_cost'] == $m['grn_cost'] && $m['grn_cost'] == $m['inv_cost']); ?>
                            <tr>
                                <td style="font-weight:600;"><?= htmlspecialchars($m['name']) ?></td>
                                <td class="muted"><?= number_format($m['po_cost'], 0) ?></td>
                                <td class="muted"><?= number_format($m['grn_cost'], 0) ?></td>
                                <td style="font-weight:700;">Rs <?= number_format($m['inv_cost'], 0) ?></td>
                                <td>
                                    <span class="pill"
                                        style="<?= $isMatch ? 'background:#ecfdf5; color:#065f46;' : 'background:#fef2f2; color:#991b1b;' ?>">
                                        <?= $isMatch ? 'OK' : 'MISMATCH' ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card" style="margin-bottom: 32px;">
    <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">📦 Goods Receipt (GRN)</h2>
    <p class="muted">Record incoming items into stock locations.</p>
    <form method="post" action="/procurement.php"
        style="display:grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap:16px;">
        <input type="hidden" name="action" value="grn">
        <div class="input-group">
            <label>PO Reference</label>
            <select name="po_id">
                <option value="">None / Manual</option>
                <?php foreach ($pos as $p):
                    if ($p['status'] != 'received'): ?>
                        <option value="<?= (int) $p['id'] ?>">PO #<?= (int) $p['id'] ?> (<?= htmlspecialchars($p['supplier']) ?>)
                        </option>
                    <?php endif; endforeach; ?>
            </select>
        </div>
        <div class="input-group">
            <label>Item Received</label>
            <select name="item_id" required>
                <option value="">Select</option>
                <?php foreach ($items as $i): ?>
                    <option value="<?= (int) $i['id'] ?>"><?= htmlspecialchars($i['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="input-group">
            <label>Store Location</label>
            <select name="location_id" required>
                <?php foreach ($locations as $l): ?>
                    <option value="<?= (int) $l['id'] ?>"><?= htmlspecialchars($l['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="input-group">
            <label>Qty Received</label>
            <input type="number" step="0.001" min="0.001" name="qty" required>
        </div>
        <div class="input-group">
            <label>Unit</label>
            <select name="unit_id" required>
                <option value="">Select unit</option>
                <?php foreach ($units as $u): ?>
                    <option value="<?= (int) $u['id'] ?>"><?= htmlspecialchars($u['symbol']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="input-group">
            <label>Actual Unit Cost (Rs)</label>
            <input type="number" step="0.01" min="0" name="unit_cost" required>
        </div>
        <div style="display:flex; align-items:flex-end; padding-bottom:16px;">
            <button class="btn" type="submit" style="width:100%; background:var(--success);">Confirm GRN</button>
        </div>
    </form>
</div>

<div class="card">
    <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">🕒 Recent Purchase Orders</h2>
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Supplier</th>
                    <th>Status</th>
                    <th>Expectation</th>
                    <th>Created</th>
                    <th style="text-align:right;">Workflow</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pos as $p): ?>
                    <tr>
                        <td style="font-weight:700;">#<?= (int) $p['id'] ?></td>
                        <td><?= htmlspecialchars($p['supplier']) ?></td>
                        <td><span class="pill"
                                style="text-transform:uppercase; font-size:10px;"><?= htmlspecialchars($p['status']) ?></span>
                        </td>
                        <td class="muted"><?= $p['expected_at'] ? date('M j', strtotime($p['expected_at'])) : '-' ?></td>
                        <td class="muted" style="font-size:12px;"><?= date('M j, H:i', strtotime($p['created_at'])) ?></td>
                        <td style="text-align:right;">
                            <?php if ($p['status'] === 'draft'): ?>
                                <form method="post" action="/procurement.php" style="display:inline;">
                                    <input type="hidden" name="action" value="po_status">
                                    <input type="hidden" name="po_id" value="<?= (int) $p['id'] ?>">
                                    <input type="hidden" name="status" value="approved">
                                    <button class="btn" type="submit" style="padding:6px 12px; font-size:11px;">Approve</button>
                                </form>
                            <?php elseif ($p['status'] === 'approved'): ?>
                                <form method="post" action="/procurement.php" style="display:inline;">
                                    <input type="hidden" name="action" value="po_status">
                                    <input type="hidden" name="po_id" value="<?= (int) $p['id'] ?>">
                                    <input type="hidden" name="status" value="ordered">
                                    <button class="btn" type="submit"
                                        style="padding:6px 12px; font-size:11px; background:var(--accent-2);">Mark
                                        Ordered</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>