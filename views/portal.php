<?php
$hour = (int) date('G');
$greeting = 'Good evening';
if ($hour < 12)
    $greeting = 'Good morning';
elseif ($hour < 17)
    $greeting = 'Good afternoon';
?>
<div class="section-header">
    <h1 class="section-title"><?= $greeting ?>, <?= explode(' ', trim(\App\Core\Auth::user()->name))[0] ?>! 👋</h1>
</div>

<?php if (!$staff): ?>
    <div class="card" style="border-left: 4px solid var(--warning); background: #fffbeb;">
        <h2 style="margin-top:0; font-size: 18px;">Profile Not Linked</h2>
        <p class="muted">Your user account is not linked to a staff profile. Please contact Admin to link your profile to
            enable leave requests and attendance tracking.</p>
    </div>
<?php else: ?>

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

    <div class="grid grid-2" style="margin-bottom:32px; align-items: stretch;">
        <!-- PROFILE SUMMARY -->
        <div class="card"
            style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); color: white; border: none;">
            <h2 style="margin-top:0; font-size: 18px; color: #fff; margin-bottom: 20px;">👤 My Profile</h2>
            <div style="display: grid; gap: 12px;">
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: var(--sidebar-muted);">Role</span>
                    <span style="font-weight: 600;"><?= htmlspecialchars($staff['role'] ?? 'Staff') ?></span>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: var(--sidebar-muted);">Department</span>
                    <span style="font-weight: 600;"><?= htmlspecialchars($staff['dept_name'] ?? 'General') ?></span>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: var(--sidebar-muted);">Phone</span>
                    <span style="font-weight: 600;"><?= htmlspecialchars($staff['phone'] ?? '-') ?></span>
                </div>
                <div
                    style="display: flex; justify-content: space-between; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 8px;">
                    <span style="color: var(--sidebar-muted);">Monthly Salary</span>
                    <span style="font-weight: 700; color: #10b981;">Rs <?= number_format($staff['base_salary'], 0) ?></span>
                </div>
            </div>
        </div>

        <!-- LEAVE REQUEST FORM -->
        <div class="card">
            <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">⛱️ Request Leave</h2>
            <form method="post" action="/portal.php" style="display:grid; gap:16px;">
                <input type="hidden" name="action" value="request_leave">
                <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div class="input-group">
                        <label>Start Date</label>
                        <input type="date" name="start_date" required min="<?= date('Y-m-d') ?>">
                    </div>
                    <div class="input-group">
                        <label>End Date</label>
                        <input type="date" name="end_date" required min="<?= date('Y-m-d') ?>">
                    </div>
                </div>
                <div class="input-group">
                    <label>Reason / Note</label>
                    <input name="note" placeholder="Optional explanation" style="padding: 12px;">
                </div>
                <button class="btn" type="submit" style="background: var(--accent-2);">Submit Request</button>
            </form>
        </div>
    </div>

    <div class="grid grid-2">
        <!-- MY ATTENDANCE -->
        <div class="card">
            <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">⏱️ Recent Attendance</h2>
            <div style="overflow-x:auto;">
                <table style="font-size: 13px;">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>In / Out</th>
                            <th style="text-align:right;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($shifts)): ?>
                            <tr>
                                <td colspan="3" class="muted" style="padding:20px; text-align:center;">No recent attendance
                                    records.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($shifts as $sh): ?>
                                <tr>
                                    <td><strong><?= date('M j, Y', strtotime($sh['clock_in'])) ?></strong></td>
                                    <td class="muted">
                                        <?= date('H:i', strtotime($sh['clock_in'])) ?> -
                                        <?= $sh['clock_out'] ? date('H:i', strtotime($sh['clock_out'])) : '—' ?>
                                    </td>
                                    <td style="text-align:right;">
                                        <span class="pill"
                                            style="background:var(--success); color:#fff; border:none; font-size:10px;">OK</span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- MY LEAVE HISTORY -->
        <div class="card">
            <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">📜 Leave History</h2>
            <div style="overflow-x:auto;">
                <table style="font-size: 13px;">
                    <thead>
                        <tr>
                            <th>Dates</th>
                            <th>Status</th>
                            <th style="text-align:right;">Note</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($leaves)): ?>
                            <tr>
                                <td colspan="3" class="muted" style="padding:20px; text-align:center;">No previous leave
                                    requests.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($leaves as $lv): ?>
                                <tr>
                                    <td>
                                        <div style="font-weight:600;"><?= date('M j', strtotime($lv['start_date'])) ?></div>
                                        <div class="muted" style="font-size:11px;">to <?= date('M j', strtotime($lv['end_date'])) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <?php
                                        $bg = $lv['status'] === 'approved' ? 'var(--success)' : ($lv['status'] === 'rejected' ? 'var(--danger)' : 'var(--warning)');
                                        $fg = $lv['status'] === 'pending' ? '#000' : '#fff';
                                        ?>
                                        <span class="pill"
                                            style="text-transform:uppercase; font-size:10px; background:<?= $bg ?>; color:<?= $fg ?>; border:none;">
                                            <?= htmlspecialchars($lv['status']) ?>
                                        </span>
                                    </td>
                                    <td class="muted" style="text-align:right; font-size:11px;">
                                        <?= htmlspecialchars($lv['note'] ?: '-') ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

<?php endif; ?>