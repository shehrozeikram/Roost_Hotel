<div class="section-header">
    <h1 class="section-title">Dining Table Management</h1>
    <div class="pill">Admin & Manager Only</div>
</div>

<?php if (!empty($message)): ?>
    <div class="card" style="border-left:4px solid var(--success); margin-bottom:24px; background:#f0fdf4; color:#166534; font-weight:600;"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="card" style="border-left:4px solid var(--danger); margin-bottom:24px; background:#fef2f2; color:#991b1b; font-weight:600;"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card" style="margin-bottom:32px;">
    <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">🍽️ Add New Table</h2>
    <form method="post" action="/manage-tables.php" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:16px;">
        <input type="hidden" name="action" value="create">
        <div class="input-group">
            <label>Table Name</label>
            <input name="name" required placeholder="e.g. T1, Table 5, VIP-1">
        </div>
        <div class="input-group">
            <label>Number of Seats</label>
            <input type="number" step="1" min="1" name="seats" value="4" required>
        </div>
        <div style="display:flex; align-items:flex-end; padding-bottom:16px;">
            <button class="btn" type="submit" style="width:100%;">Add Table</button>
        </div>
    </form>
</div>

<div class="card">
    <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">📋 All Dining Tables</h2>
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>Table Name</th>
                    <th style="text-align:center;">Seats</th>
                    <th style="text-align:center;">Total Orders</th>
                    <th style="text-align:center;">Open Orders</th>
                    <th style="text-align:right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($tables)): ?>
                    <tr><td colspan="5" class="muted" style="padding:20px; text-align:center;">No tables defined yet. Add your first table above.</td></tr>
                <?php else: ?>
                    <?php foreach ($tables as $t): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($t['name']) ?></strong></td>
                            <td style="text-align:center;">
                                <span class="pill"><?= (int)$t['seats'] ?> seats</span>
                            </td>
                            <td style="text-align:center;" class="muted"><?= (int)$t['order_count'] ?></td>
                            <td style="text-align:center;">
                                <?php if ((int)$t['open_orders'] > 0): ?>
                                    <span class="badge" style="background:var(--danger); color:#fff; border-radius:4px; font-size:11px; padding:2px 8px;">
                                        <?= (int)$t['open_orders'] ?> open
                                    </span>
                                <?php else: ?>
                                    <span class="muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td style="text-align:right;">
                                <button class="pill" onclick="editTable(<?= htmlspecialchars(json_encode($t)) ?>)" style="cursor:pointer; background:var(--bg); border:1px solid var(--border); margin-right:8px;">Edit</button>
                                <form method="post" action="/manage-tables.php" onsubmit="return confirm('Delete table <?= htmlspecialchars($t['name']) ?>? This cannot be undone if the table has orders.');" style="display:inline;">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="table_id" value="<?= (int)$t['id'] ?>">
                                    <button type="submit" class="pill" style="background:var(--danger); color:#fff; border:none; cursor:pointer;">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Edit Table Modal -->
<div id="edit-table-modal" style="position:fixed; inset:0; background:rgba(0,0,0,0.5); display:none; align-items:center; justify-content:center; z-index:100;">
    <div class="card" style="width:500px;">
        <h2 style="margin-top:0;">Edit Table</h2>
        <form method="post" action="/manage-tables.php" style="display:grid; gap:16px;">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="table_id" id="edit-table-id">
            <div class="input-group">
                <label>Table Name</label>
                <input name="name" id="edit-table-name" required>
            </div>
            <div class="input-group">
                <label>Number of Seats</label>
                <input type="number" step="1" min="1" name="seats" id="edit-table-seats" required>
            </div>
            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" class="btn" style="background:#64748b;" onclick="document.getElementById('edit-table-modal').style.display='none'">Cancel</button>
                <button type="submit" class="btn">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
function editTable(table) {
    document.getElementById('edit-table-id').value = table.id;
    document.getElementById('edit-table-name').value = table.name;
    document.getElementById('edit-table-seats').value = table.seats;
    document.getElementById('edit-table-modal').style.display = 'flex';
}
</script>
