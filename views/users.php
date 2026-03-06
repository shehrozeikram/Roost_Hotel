<div class="section-header">
    <h1 class="section-title">User Management</h1>
    <div class="pill">System Administrators Only</div>
</div>
<!-- EDIT USER MODAL -->
<div id="edit-user-modal"
    style="position:fixed; inset:0; background:rgba(0,0,0,0.5); display:none; align-items:center; justify-content:center; z-index:100;">
    <div class="card" style="width:500px; max-height:90vh; overflow-y:auto;">
        <h2 style="margin-top:0;">Edit User Account</h2>
        <form method="post" action="/users.php" style="display:grid; gap:16px;">
            <input type="hidden" name="action" value="update_user">
            <input type="hidden" name="user_id" id="edit-user-id">

            <div class="input-group">
                <label>Full Name</label>
                <input name="name" id="edit-user-name" required>
            </div>

            <div class="input-group">
                <label>Email / Username</label>
                <input name="email" id="edit-user-email" required>
            </div>

            <div class="input-group">
                <label>New Password (Leave blank to keep current)</label>
                <input type="password" name="password" placeholder="Min 6 characters">
            </div>

            <div class="input-group">
                <label>Assigned Role</label>
                <select name="role_id" id="edit-user-role" required>
                    <option value="">Select a Role</option>
                    <?php foreach ($roles as $r): ?>
                        <option value="<?= (int) $r['id'] ?>">
                            <?= strtoupper(str_replace('_', ' ', htmlspecialchars($r['name']))) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="input-group">
                <label>Linked Staff Profile</label>
                <select name="staff_id" id="edit-user-staff">
                    <option value="0">None / Independent Account</option>
                    <?php foreach ($staff as $s): ?>
                        <option value="<?= (int) $s['id'] ?>">
                            <?= htmlspecialchars($s['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <p class="muted" style="font-size:11px; margin-top:4px;">Linking allows the user to access the Staff
                    Portal for leave and attendance.</p>
            </div>

            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" class="btn" style="background:#64748b;"
                    onclick="document.getElementById('edit-user-modal').style.display='none'">Cancel</button>
                <button type="submit" class="btn" style="background:var(--accent);">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
    function editUser(user) {
        document.getElementById('edit-user-id').value = user.id;
        document.getElementById('edit-user-name').value = user.name;
        document.getElementById('edit-user-email').value = user.email;
        document.getElementById('edit-user-role').value = user.role_id;
        document.getElementById('edit-user-staff').value = user.staff_id || 0;
        document.getElementById('edit-user-modal').style.display = 'flex';
    }

    // Close modal when clicking outside
    document.getElementById('edit-user-modal').addEventListener('click', function (e) {
        if (e.target === this) {
            this.style.display = 'none';
        }
    });
</script>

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

<div class="grid grid-2" style="margin-bottom:32px;">
    <div class="card">
        <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">👤 Add New User</h2>
        <form method="post" action="/users.php" style="display:grid; gap:16px;">
            <input type="hidden" name="action" value="create">
            <div class="input-group">
                <label>Full Name</label>
                <input name="name" required placeholder="Employee Name">
            </div>
            <div class="input-group">
                <label>Email / Username</label>
                <input name="email" required placeholder="admin or email@example.com">
            </div>
            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="Minimum 6 characters">
            </div>
            <div class="input-group">
                <label>Assigned Role</label>
                <select name="role_id" required>
                    <option value="">Select a Role</option>
                    <?php foreach ($roles as $r): ?>
                        <option value="<?= (int) $r['id'] ?>">
                            <?= strtoupper(str_replace('_', ' ', htmlspecialchars($r['name']))) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button class="btn" type="submit">Create User Account</button>
        </form>
    </div>

    <div class="card">
        <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">📜 Active Users</h2>
        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Role</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                        <tr>
                            <td>
                                <div style="font-weight:700;"><?= htmlspecialchars($u['name']) ?></div>
                                <div class="muted" style="font-size:12px;"><?= htmlspecialchars($u['email']) ?></div>
                            </td>
                            <td>
                                <span class="pill"
                                    style="text-transform:uppercase; font-size:10px; background:var(--accent-soft); color:var(--accent); border:none;">
                                    <?= str_replace('_', ' ', htmlspecialchars($u['role_name'] ?? 'No Role')) ?>
                                </span>
                            </td>
                            <td style="text-align:right; display: flex; gap: 8px; justify-content: flex-end;">
                                <button class="btn" style="padding:6px 12px; font-size:11px; background:var(--accent-2);"
                                    onclick="editUser(<?= htmlspecialchars(json_encode($u)) ?>)">Edit</button>
                                <?php if ($u['id'] !== \App\Core\Auth::user()->id): ?>
                                    <form method="post" action="/users.php"
                                        onsubmit="return confirm('Are you sure you want to delete this user?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="user_id" value="<?= (int) $u['id'] ?>">
                                        <button class="btn btn-danger" type="submit"
                                            style="padding:6px 12px; font-size:11px;">Delete</button>
                                    </form>
                                <?php else: ?>
                                    <span class="muted" style="font-size:11px; align-self:center;">Self</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="card">
            <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">🔐 POS Manager PIN</h2>
            <p class="muted" style="font-size: 13px; margin-bottom: 20px;">This PIN is required for authorizing
                discounts and special actions in the Restaurant POS.</p>
            <form method="post" action="/users.php" style="display:grid; gap:16px;">
                <input type="hidden" name="action" value="update_pin">
                <div class="input-group">
                    <label>Current PIN</label>
                    <input type="text" name="manager_pin" value="<?= htmlspecialchars($managerPin) ?>" required
                        placeholder="Enter 4-digit PIN"
                        style="letter-spacing: 4px; text-align: center; font-weight: 800; font-size: 18px;">
                </div>
                <button class="btn btn-primary" type="submit">Update PIN</button>
            </form>
        </div>
    </div>

    <div class="card">
        <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">ℹ️ Role & Permissions Overview</h2>
        <div class="grid grid-3">
            <div style="font-size:13px;">
                <strong style="color:var(--accent);">Admin:</strong> Everything
            </div>
            <div style="font-size:13px;">
                <strong style="color:var(--accent);">Hotel Room:</strong> Rooms & Cash
            </div>
            <div style="font-size:13px;">
                <strong style="color:var(--accent);">Waiter:</strong> POS Only
            </div>
            <div style="font-size:13px;">
                <strong style="color:var(--accent);">Chef:</strong> Kitchen & Stock
            </div>
            <div style="font-size:13px;">
                <strong style="color:var(--accent);">Procurement:</strong> POs & Stock
            </div>
            <div style="font-size:13px;">
                <strong style="color:var(--accent);">Accountant:</strong> Finance & Reports
            </div>
        </div>
    </div>