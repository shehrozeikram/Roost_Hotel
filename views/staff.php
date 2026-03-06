<div class="section-header">
    <h1 class="section-title">Staff & Attendance</h1>
    <div style="display:flex; gap:12px;">
        <div class="pill" style="background:var(--accent-soft); color:var(--accent); border:none;">Active Shifts: <?= (int)$openShifts ?></div>
        <a href="/attendance-register.php" class="btn" style="padding: 8px 16px; font-size: 13px;">📅 Monthly Register</a>
    </div>
</div>

<?php 
// Check if migration has been run
$migrationNeeded = empty($leaveTypes);
$all_roles = ['Admin', 'Manager', 'Front Desk', 'Waiter', 'Chef', 'Housekeeping', 'Maintenance', 'Security', 'Accountant', 'Procurement', 'HR', 'Supervisor'];
?>
<?php if ($migrationNeeded): ?>
    <div class="card" style="border-left:4px solid #f59e0b; margin-bottom:24px; background:#fffbeb; color:#92400e; font-weight:600;">
        ⚠️ <strong>Migration Required:</strong> Please run the staff salary & leave management migration to enable full functionality.
        <div style="margin-top:12px; display:flex; gap:12px; align-items:center; flex-wrap:wrap;">
            <a href="/run-migration.php" class="btn" style="background:#f59e0b; color:#fff; padding:10px 20px; text-decoration:none; border-radius:6px; font-weight:700;">
                🚀 Run Migration Now
            </a>
            <span style="font-size:13px; color:#78350f;">
                Or manually: <code style="background:#fef3c7; padding:2px 6px; border-radius:4px;">php db/run_staff_migration.php</code>
            </span>
        </div>
    </div>
<?php endif; ?>
<?php if (!empty($message)): ?>
    <div class="card" style="border-left:4px solid var(--success); margin-bottom:24px; background:#f0fdf4; color:#166534; font-weight:600;"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="card" style="border-left:4px solid var(--danger); margin-bottom:24px; background:#fef2f2; color:#991b1b; font-weight:600;"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<!-- 1. HIGH FREQUENCY ACTIONS -->
<div class="grid grid-2" style="margin-bottom:32px;">
    <!-- QUICK CLOCK: MOST USED -->
    <div class="card" style="border-top: 4px solid var(--success);">
        <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">⏱️ Quick Clock (Mark Attendance)</h2>
        <form method="post" action="/staff.php" style="display:grid; gap:16px;">
            <input type="hidden" name="action" value="clock">
            <div class="grid" style="grid-template-columns: 1.5fr 1fr; gap:12px;">
                <div class="input-group">
                    <label>Select Employee</label>
                    <select name="staff_id" required style="font-size: 16px; padding: 14px;">
                        <option value="">Choose Staff...</option>
                        <?php foreach ($staff as $s): ?>
                            <option value="<?= (int)$s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="input-group">
                    <label>Action</label>
                    <select name="direction" required style="font-size: 16px; padding: 14px;">
                        <option value="in">Clock IN</option>
                        <option value="out">Clock OUT</option>
                    </select>
                </div>
            </div>
            <button class="btn" type="submit" style="background:var(--success); padding: 16px; font-size: 16px;">Record Attendance</button>
        </form>
    </div>

    <!-- ROSTER: MEDIUM USED -->
    <div class="card" style="border-top: 4px solid var(--accent-2);">
        <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">📅 Shift Scheduling (Roster)</h2>
        <form method="post" action="/staff.php" style="display:grid; gap:16px;">
            <input type="hidden" name="action" value="roster">
            <div class="input-group">
                <label>Staff Member</label>
                <select name="staff_id" required>
                    <option value="">Choose Staff...</option>
                    <?php foreach ($staff as $s): ?>
                        <option value="<?= (int)$s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="grid" style="grid-template-columns: 1.2fr 1fr 1fr; gap:12px;">
                <div class="input-group">
                    <label>Date</label>
                    <input type="date" name="work_date" value="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="input-group">
                    <label>From</label>
                    <input type="time" name="start_time" value="09:00" required>
                </div>
                <div class="input-group">
                    <label>To</label>
                    <input type="time" name="end_time" value="17:00" required>
                </div>
            </div>
            <button class="btn" type="submit" style="background:var(--accent-2);">Assign Roster Slot</button>
        </form>
    </div>
</div>

<!-- 2. MONITORING: HIGH FREQUENCY -->
<div class="card" style="margin-bottom: 32px;">
    <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">📋 Live Attendance & Exceptions (Today)</h2>
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>Staff Member</th>
                    <th>In / Out Timestamps</th>
                    <th>Scheduled Start</th>
                    <th>Marked By</th>
                    <th style="text-align:right;">Weekly Hours</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($shifts)): ?>
                    <tr><td colspan="5" class="muted" style="padding:20px; text-align:center;">No attendance records for today.</td></tr>
                <?php else: ?>
                    <?php foreach ($shifts as $sh): ?>
                        <tr>
                            <td>
                                <div style="font-weight:700;"><?= htmlspecialchars($sh['name']) ?></div>
                                <?php if ($sh['is_late']): ?>
                                    <span class="badge" style="background:var(--danger); border-radius:4px; font-size:9px;">LATE</span>
                                <?php endif; ?>
                            </td>
                            <td class="muted" style="font-size:13px;">
                                <span style="color:var(--success);">IN: <?= date('H:i', strtotime($sh['clock_in'])) ?></span><br>
                                <span style="color:<?= $sh['clock_out'] ? 'var(--text)' : 'var(--muted)' ?>;">OUT: <?= $sh['clock_out'] ? date('H:i', strtotime($sh['clock_out'])) : '—' ?></span>
                            </td>
                            <td class="muted" style="font-size:12px;"><?= !empty($sh['scheduled_start']) ? date('H:i', strtotime($sh['scheduled_start'])) : 'Unscheduled' ?></td>
                            <td><span class="pill" style="font-size:11px; background:#f1f5f9; color:var(--muted);"><?= htmlspecialchars($sh['auditor_name'] ?? 'System') ?></span></td>
                            <td style="text-align:right; font-weight:700; color:var(--accent);">
                                <?php 
                                    $hMatch = array_filter($hours, fn($h) => $h['id'] == $sh['staff_id']);
                                    $hVal = $hMatch ? reset($hMatch)['hours'] : 0;
                                    echo number_format((float)$hVal, 1) . ' hrs';
                                ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- 3. LOW FREQUENCY MANAGEMENT -->
<div class="grid grid-2" style="margin-bottom:32px;">
    <!-- STAFF PROFILES -->
    <div class="card">
        <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">👤 Staff Onboarding (Profiles)</h2>
        <form method="post" action="/staff.php" style="display:grid; gap:16px;">
            <input type="hidden" name="action" value="staff">
            <div class="grid" style="grid-template-columns: 1fr 1fr; gap:12px;">
                <div class="input-group">
                    <label>Full Name</label>
                    <input name="name" required placeholder="Employee Name">
                </div>
                <div class="input-group">
                    <label>Phone</label>
                    <input name="phone" placeholder="+92...">
                </div>
            </div>
            <div class="input-group">
                <label>Address</label>
                <input name="address" placeholder="Residential address">
            </div>
            <div class="grid" style="grid-template-columns: 1fr 1fr; gap:12px;">
                <div class="input-group">
                    <label>Role</label>
                    <select name="role">
                        <option value="">Select Role</option>
                        <?php foreach ($all_roles as $role): ?>
                            <option value="<?= htmlspecialchars($role) ?>"><?= htmlspecialchars($role) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="input-group">
                    <label>Monthly Base Salary (Rs)</label>
                    <input type="number" step="0.01" name="base_salary" value="0" min="0" required>
                </div>
            </div>
            <div class="grid" style="grid-template-columns: 1fr 1fr; gap:12px;">
                <div class="input-group">
                    <label>Join Date</label>
                    <input type="date" name="join_date" value="<?= date('Y-m-d') ?>">
                </div>
                <div class="input-group">
                    <label>Dept</label>
                    <select name="department_id">
                        <option value="">Select Dept</option>
                        <?php foreach ($departments as $d): ?>
                            <option value="<?= (int)$d['id'] ?>"><?= htmlspecialchars($d['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <button class="btn" type="submit" style="background:var(--sidebar);">Save Record</button>
        </form>
        
        <!-- Staff List with Edit -->
        <div style="margin-top:32px; padding-top:24px; border-top:2px solid var(--border);">
            <h3 style="margin-top:0; font-size: 16px; margin-bottom: 16px;">📋 All Staff Members</h3>
            <div style="overflow-x:auto;">
                <table style="width:100%; font-size: 13px;">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Role</th>
                            <th>Phone</th>
                            <th style="text-align:right;">Base Salary (Rs)</th>
                            <th>Join Date</th>
                            <th style="text-align:right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($staff)): ?>
                            <tr><td colspan="6" class="muted" style="padding:20px; text-align:center;">No staff members added yet.</td></tr>
                        <?php else: ?>
                            <?php foreach ($staff as $s): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($s['name']) ?></strong></td>
                                    <td class="muted"><?= htmlspecialchars($s['role'] ?? '—') ?></td>
                                    <td class="muted"><?= htmlspecialchars($s['phone'] ?? '—') ?></td>
                                    <td style="text-align:right; font-weight:700; color:var(--accent);">Rs <?= number_format((float)($s['base_salary'] ?? 0), 2) ?></td>
                                    <td class="muted"><?= $s['join_date'] ? date('M j, Y', strtotime($s['join_date'])) : '—' ?></td>
                                    <td style="text-align:right;">
                                        <button class="pill" onclick="editStaff(<?= htmlspecialchars(json_encode($s)) ?>)" style="cursor:pointer; background:var(--bg); border:1px solid var(--border); font-size:11px; padding:4px 8px;">Edit</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- LEAVE APPROVALS -->
    <div class="card">
        <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">⛱️ Leave Requests & Approvals</h2>
        <div style="overflow-x:auto;">
            <table style="font-size: 13px;">
                <thead>
                    <tr>
                        <th>Staff</th>
                        <th>Leave Type</th>
                        <th>Dates</th>
                        <th style="text-align:center;">Days</th>
                        <th>Status</th>
                        <th style="text-align:right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($leaves)): ?>
                        <tr><td colspan="6" class="muted" style="padding:20px; text-align:center;">No leave requests.</td></tr>
                    <?php else: ?>
                        <?php foreach ($leaves as $lv): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($lv['name']) ?></strong></td>
                                <td>
                                    <span class="pill" style="background:<?= (int)($lv['is_paid'] ?? 0) ? 'var(--success-soft)' : 'var(--muted-soft)' ?>; color:<?= (int)($lv['is_paid'] ?? 0) ? 'var(--success)' : 'var(--muted)' ?>;">
                                        <?= htmlspecialchars($lv['leave_type_name'] ?? 'N/A') ?>
                                    </span>
                                </td>
                                <td class="muted"><?= date('M j', strtotime($lv['start_date'])) ?> - <?= date('M j', strtotime($lv['end_date'])) ?></td>
                                <td style="text-align:center; font-weight:700;"><?= (int)($lv['days_count'] ?? 0) ?></td>
                                <td><span class="pill" style="text-transform:uppercase; font-size:9px;"><?= htmlspecialchars($lv['status']) ?></span></td>
                                <td style="text-align:right;">
                                    <?php if ($lv['status'] === 'pending'): ?>
                                        <form method="post" action="/staff.php" style="display:inline;">
                                            <input type="hidden" name="action" value="leave_status">
                                            <input type="hidden" name="leave_id" value="<?= (int)$lv['id'] ?>">
                                            <input type="hidden" name="status" value="approved">
                                            <button class="btn" type="submit" style="padding:4px 8px; font-size:10px; background:var(--success);">Approve</button>
                                        </form>
                                        <form method="post" action="/staff.php" style="display:inline; margin-left:4px;">
                                            <input type="hidden" name="action" value="leave_status">
                                            <input type="hidden" name="leave_id" value="<?= (int)$lv['id'] ?>">
                                            <input type="hidden" name="status" value="rejected">
                                            <button class="btn" type="submit" style="padding:4px 8px; font-size:10px; background:var(--danger);">Reject</button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- 4. SALARY & LEAVE MANAGEMENT -->
<div class="grid grid-2" style="margin-bottom:32px;">
    <!-- SALARY PAYMENT -->
    <div class="card" style="border-top: 4px solid var(--accent);">
        <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">💰 Process Salary Payment</h2>
        <p class="muted" style="font-size: 12px; margin-bottom: 16px;">Salary is automatically pro-rated based on joining date</p>
        <form method="post" action="/staff.php" style="display:grid; gap:16px;">
            <input type="hidden" name="action" value="salary_payment">
            <div class="input-group">
                <label>Staff Member</label>
                <select name="staff_id" required id="salary-staff-select" onchange="updateSalaryInfo()">
                    <option value="">Select Staff...</option>
                    <?php foreach ($staff as $s): ?>
                        <option value="<?= (int)$s['id'] ?>" data-salary="<?= (float)$s['base_salary'] ?>" data-join="<?= htmlspecialchars($s['join_date']) ?>">
                            <?= htmlspecialchars($s['name']) ?> (Rs <?= number_format((float)$s['base_salary'], 0) ?>/month)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="input-group">
                <label>Payment Month</label>
                <input type="month" name="payment_month" value="<?= date('Y-m') ?>" required>
            </div>
            <div class="grid" style="grid-template-columns: 1fr 1fr; gap:12px;">
                <div class="input-group">
                    <label>Deductions (Rs)</label>
                    <input type="number" step="0.01" min="0" name="deductions" value="0">
                </div>
                <div class="input-group">
                    <label>Bonuses (Rs)</label>
                    <input type="number" step="0.01" min="0" name="bonuses" value="0">
                </div>
            </div>
            <div class="grid" style="grid-template-columns: 1fr 1fr; gap:12px;">
                <div class="input-group">
                    <label>Payment Date</label>
                    <input type="date" name="payment_date" value="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="input-group">
                    <label>Payment Method</label>
                    <select name="payment_method" required>
                        <option value="bank_transfer">Bank Transfer</option>
                        <option value="cash">Cash</option>
                        <option value="cheque">Cheque</option>
                    </select>
                </div>
            </div>
            <div class="input-group">
                <label>Note (Optional)</label>
                <input name="note" placeholder="e.g. Performance bonus included">
            </div>
            
            <!-- Salary Calculation Preview -->
            <div id="salary-preview" style="background:#f8fafc; border:1px solid var(--border); border-radius:8px; padding:16px; margin-top:8px; display:none;">
                <h4 style="margin-top:0; font-size:14px; margin-bottom:12px;">📊 Salary Calculation Preview</h4>
                <div style="display:grid; gap:8px; font-size:13px;">
                    <div style="display:flex; justify-content:space-between;">
                        <span class="muted">Base Salary:</span>
                        <strong id="preview-base">Rs 0.00</strong>
                    </div>
                    <div style="display:flex; justify-content:space-between;">
                        <span class="muted">Days in Month:</span>
                        <span id="preview-days-month">0</span>
                    </div>
                    <div style="display:flex; justify-content:space-between;">
                        <span class="muted">Days Worked:</span>
                        <span id="preview-days-worked">0</span>
                    </div>
                    <div style="display:flex; justify-content:space-between; border-top:1px solid var(--border); padding-top:8px; margin-top:4px;">
                        <span class="muted">Pro-rated Amount:</span>
                        <strong id="preview-pro-rated">Rs 0.00</strong>
                    </div>
                    <div style="display:flex; justify-content:space-between;">
                        <span class="muted">Deductions:</span>
                        <span style="color:var(--danger);" id="preview-deductions">- Rs 0.00</span>
                    </div>
                    <div style="display:flex; justify-content:space-between;">
                        <span class="muted">Bonuses:</span>
                        <span style="color:var(--success);" id="preview-bonuses">+ Rs 0.00</span>
                    </div>
                    <div style="display:flex; justify-content:space-between; border-top:2px solid var(--border); padding-top:8px; margin-top:4px; font-weight:700; font-size:15px;">
                        <span>Net Amount:</span>
                        <span id="preview-net" style="color:var(--accent);">Rs 0.00</span>
                    </div>
                    <div id="preview-warning" style="display:none; background:#fef2f2; border:1px solid #fecaca; color:#991b1b; padding:8px; border-radius:4px; margin-top:8px; font-size:12px;">
                        ⚠️ Net amount is negative. Please adjust deductions or bonuses.
                    </div>
                </div>
            </div>
            
            <button class="btn" type="submit" style="background:var(--accent); font-weight:700;">💵 Process Salary Payment</button>
        </form>
        
        <script>
        function updateSalaryInfo() {
            const select = document.getElementById('salary-staff-select');
            const selectedOption = select.options[select.selectedIndex];
            const preview = document.getElementById('salary-preview');
            
            if (!selectedOption || !selectedOption.value) {
                preview.style.display = 'none';
                return;
            }
            
            const baseSalary = parseFloat(selectedOption.getAttribute('data-salary')) || 0;
            const joinDate = selectedOption.getAttribute('data-join');
            const paymentMonth = document.querySelector('input[name="payment_month"]').value;
            const deductions = parseFloat(document.querySelector('input[name="deductions"]').value) || 0;
            const bonuses = parseFloat(document.querySelector('input[name="bonuses"]').value) || 0;
            
            if (!paymentMonth) {
                preview.style.display = 'none';
                return;
            }
            
            // Calculate days
            const monthStart = new Date(paymentMonth + '-01');
            const monthEnd = new Date(monthStart.getFullYear(), monthStart.getMonth() + 1, 0);
            const daysInMonth = monthEnd.getDate();
            
            const joinDateObj = new Date(joinDate);
            const workStartDate = joinDateObj > monthStart ? joinDateObj : monthStart;
            const daysWorked = Math.max(1, Math.ceil((monthEnd - workStartDate) / (1000 * 60 * 60 * 24)) + 1);
            const actualDaysWorked = Math.min(daysWorked, daysInMonth);
            
            // Calculate pro-rated amount
            const proRatedAmount = (baseSalary / daysInMonth) * actualDaysWorked;
            const netAmount = proRatedAmount - deductions + bonuses;
            
            // Update preview
            document.getElementById('preview-base').textContent = 'Rs ' + baseSalary.toFixed(2);
            document.getElementById('preview-days-month').textContent = daysInMonth;
            document.getElementById('preview-days-worked').textContent = actualDaysWorked;
            document.getElementById('preview-pro-rated').textContent = 'Rs ' + proRatedAmount.toFixed(2);
            document.getElementById('preview-deductions').textContent = '- Rs ' + deductions.toFixed(2);
            document.getElementById('preview-bonuses').textContent = '+ Rs ' + bonuses.toFixed(2);
            
            const netEl = document.getElementById('preview-net');
            const warningEl = document.getElementById('preview-warning');
            
            if (netAmount < 0) {
                netEl.textContent = 'Rs ' + netAmount.toFixed(2);
                netEl.style.color = 'var(--danger)';
                warningEl.style.display = 'block';
            } else {
                netEl.textContent = 'Rs ' + netAmount.toFixed(2);
                netEl.style.color = 'var(--accent)';
                warningEl.style.display = 'none';
            }
            
            preview.style.display = 'block';
        }
        
        // Update preview when inputs change
        document.getElementById('salary-staff-select').addEventListener('change', updateSalaryInfo);
        document.querySelector('input[name="payment_month"]').addEventListener('change', updateSalaryInfo);
        document.querySelector('input[name="deductions"]').addEventListener('input', updateSalaryInfo);
        document.querySelector('input[name="bonuses"]').addEventListener('input', updateSalaryInfo);
        </script>
    </div>

    <!-- LEAVE REQUEST -->
    <div class="card" style="border-top: 4px solid var(--accent-2);">
        <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">📝 Request Leave</h2>
        <form method="post" action="/staff.php" style="display:grid; gap:16px;">
            <input type="hidden" name="action" value="leave">
            <div class="input-group">
                <label>Staff Member</label>
                <select name="staff_id" required>
                    <option value="">Select Staff...</option>
                    <?php foreach ($staff as $s): ?>
                        <option value="<?= (int)$s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php if (!empty($leaveTypes)): ?>
            <div class="input-group">
                <label>Leave Type</label>
                <select name="leave_type_id" required>
                    <option value="">Select Leave Type...</option>
                    <?php foreach ($leaveTypes as $lt): ?>
                        <option value="<?= (int)$lt['id'] ?>">
                            <?= htmlspecialchars($lt['name']) ?> 
                            (<?= (int)$lt['is_paid'] ? 'Paid' : 'Unpaid' ?>)
                            <?php if ((int)$lt['max_days_per_year'] > 0): ?>
                                - Max <?= (int)$lt['max_days_per_year'] ?> days/year
                            <?php endif; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php else: ?>
            <div class="input-group">
                <label>Leave Type</label>
                <input type="hidden" name="leave_type_id" value="0">
                <div class="muted" style="padding:10px; background:#f8fafc; border-radius:8px; font-size:12px;">
                    ⚠️ Leave types not available. Please run the migration first.
                </div>
            </div>
            <?php endif; ?>
            <div class="grid" style="grid-template-columns: 1fr 1fr; gap:12px;">
                <div class="input-group">
                    <label>Start Date</label>
                    <input type="date" name="start_date" required>
                </div>
                <div class="input-group">
                    <label>End Date</label>
                    <input type="date" name="end_date" required>
                </div>
            </div>
            <div class="input-group">
                <label>Reason/Note</label>
                <input name="note" placeholder="Optional reason for leave">
            </div>
            <button class="btn" type="submit" style="background:var(--accent-2); font-weight:700;">📅 Submit Leave Request</button>
        </form>
    </div>
</div>

<!-- 5. LEAVE BALANCES & SALARY HISTORY -->
<div class="grid grid-2" style="margin-bottom:32px;">
    <!-- LEAVE BALANCES -->
    <div class="card">
        <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">📊 Leave Balances (<?= date('Y') ?>)</h2>
        <?php if (empty($leaveBalances)): ?>
            <div class="muted" style="padding:20px; text-align:center;">No leave balances recorded yet.</div>
        <?php else: ?>
            <div style="overflow-x:auto;">
                <table style="font-size: 13px;">
                    <thead>
                        <tr>
                            <th>Staff</th>
                            <th>Leave Type</th>
                            <th style="text-align:center;">Allocated</th>
                            <th style="text-align:center;">Used</th>
                            <th style="text-align:center;">Balance</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($leaveBalances as $lb): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($lb['staff_name']) ?></strong></td>
                                <td>
                                    <span class="pill" style="background:<?= (int)$lb['is_paid'] ? 'var(--success-soft)' : 'var(--muted-soft)' ?>;">
                                        <?= htmlspecialchars($lb['leave_type_name']) ?>
                                    </span>
                                </td>
                                <td style="text-align:center;"><?= (int)$lb['allocated_days'] ?></td>
                                <td style="text-align:center; color:var(--danger);"><?= (int)$lb['used_days'] ?></td>
                                <td style="text-align:center; font-weight:700; color:<?= (int)$lb['balance_days'] >= 0 ? 'var(--success)' : 'var(--danger)' ?>;">
                                    <?= (int)$lb['balance_days'] ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <!-- SALARY PAYMENT HISTORY -->
    <div class="card">
        <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">💰 Salary Payment History</h2>
        <?php if (empty($salaryPayments)): ?>
            <div class="muted" style="padding:20px; text-align:center;">No salary payments recorded yet.</div>
        <?php else: ?>
            <div style="overflow-x:auto;">
                <table style="font-size: 13px;">
                    <thead>
                        <tr>
                            <th>Staff</th>
                            <th>Month</th>
                            <th style="text-align:right;">Net Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($salaryPayments as $sp): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($sp['staff_name']) ?></strong></td>
                                <td class="muted"><?= date('M Y', strtotime($sp['payment_month'])) ?></td>
                                <td style="text-align:right; font-weight:700; color:var(--accent);">
                                    Rs <?= number_format((float)$sp['net_amount'], 2) ?>
                                </td>
                                <td>
                                    <?php if ($sp['payment_date']): ?>
                                        <span class="pill" style="background:var(--success-soft); color:var(--success);">Paid</span>
                                    <?php else: ?>
                                        <span class="pill" style="background:var(--muted-soft);">Pending</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- EDIT STAFF MODAL -->
<div id="edit-staff-modal" style="position:fixed; inset:0; background:rgba(0,0,0,0.5); display:none; align-items:center; justify-content:center; z-index:100;">
    <div class="card" style="width:600px; max-height:90vh; overflow-y:auto;">
        <h2 style="margin-top:0;">Edit Staff Member</h2>
        <form method="post" action="/staff.php" style="display:grid; gap:16px;">
            <input type="hidden" name="action" value="update_staff">
            <input type="hidden" name="staff_id" id="edit-staff-id">
            <div class="grid" style="grid-template-columns: 1fr 1fr; gap:12px;">
                <div class="input-group">
                    <label>Full Name</label>
                    <input name="name" id="edit-staff-name" required>
                </div>
                <div class="input-group">
                    <label>Phone</label>
                    <input name="phone" id="edit-staff-phone">
                </div>
            </div>
            <div class="input-group">
                <label>Address</label>
                <input name="address" id="edit-staff-address">
            </div>
            <div class="grid" style="grid-template-columns: 1fr 1fr; gap:12px;">
                <div class="input-group">
                    <label>Role</label>
                    <select name="role" id="edit-staff-role">
                        <option value="">Select Role</option>
                        <?php foreach ($all_roles as $role): ?>
                            <option value="<?= htmlspecialchars($role) ?>"><?= htmlspecialchars($role) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="input-group">
                    <label>Monthly Base Salary (Rs)</label>
                    <input type="number" step="0.01" name="base_salary" id="edit-staff-salary" min="0" required>
                </div>
            </div>
            <div class="grid" style="grid-template-columns: 1fr 1fr; gap:12px;">
                <div class="input-group">
                    <label>Join Date</label>
                    <input type="date" name="join_date" id="edit-staff-join-date" required>
                </div>
                <div class="input-group">
                    <label>Department</label>
                    <select name="department_id" id="edit-staff-dept">
                        <option value="">Select Dept</option>
                        <?php foreach ($departments as $d): ?>
                            <option value="<?= (int)$d['id'] ?>"><?= htmlspecialchars($d['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" class="btn" style="background:#64748b;" onclick="document.getElementById('edit-staff-modal').style.display='none'">Cancel</button>
                <button type="submit" class="btn" style="background:var(--accent);">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
function editStaff(staff) {
    document.getElementById('edit-staff-id').value = staff.id;
    document.getElementById('edit-staff-name').value = staff.name || '';
    document.getElementById('edit-staff-phone').value = staff.phone || '';
    document.getElementById('edit-staff-address').value = staff.address || '';
    document.getElementById('edit-staff-role').value = staff.role || '';
    document.getElementById('edit-staff-salary').value = staff.base_salary || 0;
    document.getElementById('edit-staff-join-date').value = staff.join_date || '';
    document.getElementById('edit-staff-dept').value = staff.department_id || '';
    document.getElementById('edit-staff-modal').style.display = 'flex';
}

// Close modal when clicking outside
document.getElementById('edit-staff-modal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        this.style.display = 'none';
    }
});
</script>
