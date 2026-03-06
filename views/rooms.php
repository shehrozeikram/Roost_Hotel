<div class="section-header">
    <h1 class="section-title">Hotel Room Operations</h1>
    <div class="pill">Rooms Total: <?= count($rooms) ?></div>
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

<div class="grid grid-2" style="margin-bottom:32px; align-items: start;">
    <!-- ROOM INVENTORY CARD -->
    <div class="card" style="border-top: 4px solid var(--accent);">
        <h2 style="margin-top:0; font-size: 20px; margin-bottom: 24px; display: flex; align-items: center; gap: 10px;">
            <span style="background: var(--accent-soft); padding: 8px; border-radius: 10px;">🛌</span>
            Room Inventory
        </h2>
        <form method="post" action="/rooms.php" style="display:grid; gap:20px;">
            <input type="hidden" name="action" value="room">
            <div class="grid" style="grid-template-columns: 1fr 1.5fr; gap: 16px;">
                <div class="input-group" style="margin-bottom: 0;">
                    <label>Room #</label>
                    <input name="name" required placeholder="e.g. 101" style="background: #f8fafc;">
                </div>
                <div class="input-group" style="margin-bottom: 0;">
                    <label>Type / Category</label>
                    <input name="room_type" placeholder="e.g. Deluxe Suite" style="background: #f8fafc;">
                </div>
            </div>
            <button class="btn" type="submit" style="width: 100%;">Register New Room</button>
        </form>

        <div style="margin-top: 24px; padding-top: 24px; border-top: 1px dashed var(--border);">
            <p class="muted" style="font-size: 13px; margin: 0;">Use this to add new rooms to your inventory. Once
                added, they will appear in the management table below.</p>
        </div>
    </div>

    <!-- QUICK BOOKING CARD -->
    <div class="card" style="border-top: 4px solid var(--accent-2);">
        <h2 style="margin-top:0; font-size: 20px; margin-bottom: 24px; display: flex; align-items: center; gap: 10px;">
            <span
                style="background: var(--accent-soft); color: var(--accent-2); padding: 8px; border-radius: 10px;">📅</span>
            Quick Reservation
        </h2>
        <form method="post" action="/rooms.php" style="display:grid; gap:24px;">
            <input type="hidden" name="action" value="booking">

            <!-- SECTION: GUEST INFO -->
            <div style="background: #fcfcfc; padding: 16px; border-radius: 12px; border: 1px solid #f1f5f9;">
                <h3
                    style="font-size: 12px; text-transform: uppercase; color: var(--muted); margin: 0 0 16px 0; letter-spacing: 0.05em; display: flex; align-items: center; gap: 6px;">
                    👤 Guest Identity
                </h3>
                <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                    <div class="input-group" style="margin-bottom: 0;">
                        <label>Guest Name</label>
                        <input name="guest_name" required placeholder="Display Name" style="border-color: #cbd5e1;">
                    </div>
                    <div class="input-group" style="margin-bottom: 0;">
                        <label>Pakistan CNIC</label>
                        <input name="guest_cnic" placeholder="11111-1111111-1" style="border-color: #cbd5e1;">
                    </div>
                </div>
                <div class="input-group" style="margin-bottom: 0;">
                    <label>Guest Address</label>
                    <input name="guest_address" placeholder="Physical Address / Location"
                        style="border-color: #cbd5e1;">
                </div>
            </div>

            <!-- SECTION: STAY INFO -->
            <div style="background: #fcfcfc; padding: 16px; border-radius: 12px; border: 1px solid #f1f5f9;">
                <h3
                    style="font-size: 12px; text-transform: uppercase; color: var(--muted); margin: 0 0 16px 0; letter-spacing: 0.05em; display: flex; align-items: center; gap: 6px;">
                    🗓️ Stay Duration
                </h3>
                <div class="input-group" style="margin-bottom: 16px;">
                    <label>Select Room</label>
                    <select name="room_id" required style="border-color: #cbd5e1; font-weight: 600;">
                        <option value="">Choose an available room...</option>
                        <?php if (empty($availableRooms)): ?>
                            <option value="" disabled>No rooms available for selected dates</option>
                        <?php else: ?>
                            <?php foreach ($availableRooms as $r): ?>
                                <option value="<?= (int) $r['id'] ?>"><?= htmlspecialchars($r['name']) ?>
                                    (<?= htmlspecialchars($r['status']) ?>)</option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div class="input-group" style="margin-bottom: 0;">
                        <label>Check-in Date</label>
                        <input type="date" name="check_in" id="check_in" required value="<?= date('Y-m-d') ?>"
                            style="border-color: #cbd5e1;">
                    </div>
                    <div class="input-group" style="margin-bottom: 0;">
                        <label>Check-out Date</label>
                        <input type="date" name="check_out" id="check_out" required
                            value="<?= date('Y-m-d', strtotime('+1 day')) ?>" style="border-color: #cbd5e1;">
                    </div>
                </div>
                <div id="nights_display"
                    style="margin-top: 12px; font-size: 13px; font-weight: 700; color: var(--accent-2); text-align: right;">
                    Stay Duration: <span id="nights_count">1</span> Night(s)
                </div>
            </div>

            <!-- SECTION: PRICING -->
            <div style="background: #fcfcfc; padding: 16px; border-radius: 12px; border: 1px solid #f1f5f9;">
                <h3
                    style="font-size: 12px; text-transform: uppercase; color: var(--muted); margin: 0 0 16px 0; letter-spacing: 0.05em; display: flex; align-items: center; gap: 6px;">
                    💰 Pricing & Tax
                </h3>
                <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div class="input-group" style="margin-bottom: 0;">
                        <label>Nightly Rate (Rs)</label>
                        <div style="position: relative;">
                            <span
                                style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--muted); font-size: 12px; font-weight: 700;">Rs</span>
                            <input type="number" step="0.01" min="0" name="nightly_rate" required value="5000"
                                style="padding-left: 36px; border-color: #cbd5e1;">
                        </div>
                    </div>
                    <div class="input-group" style="margin-bottom: 0;">
                        <label>Tax Platform (%)</label>
                        <input type="number" step="0.01" min="0" name="tax_rate" value="0"
                            style="border-color: #cbd5e1;">
                    </div>
                </div>
            </div>

            <button class="btn" type="submit"
                style="background: linear-gradient(135deg, var(--accent-2), var(--accent)); width: 100%; padding: 16px; border-radius: 12px;">
                Confirm Reservation & Open Folio
            </button>
        </form>
    </div>
</div>

<div class="card" style="margin-bottom: 32px;">
    <h2 style="margin-top:0; font-size: 18px; margin-bottom: 0; cursor: pointer; display: flex; justify-content: space-between; align-items: center;"
        onclick="toggleSection('room-mgmt-content', this)">
        <span>🏢 Room Management & Categories</span>
        <span class="chevron" style="transition: transform 0.3s; transform: rotate(-90deg);">▼</span>
    </h2>
    <div id="room-mgmt-content" style="margin-top: 20px; display: none;">
        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>Room #</th>
                        <th>Type / Category</th>
                        <th>Current Status</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rooms as $r): ?>
                        <tr style="transition: background 0.2s;">
                            <td style="font-weight:700; font-size:16px; color: var(--accent);"><?= htmlspecialchars($r['name']) ?></td>
                            <td><span class="pill"
                                    style="background:var(--accent-soft); color:var(--accent); border: 1px solid rgba(37,99,235,0.1);"><?= htmlspecialchars($r['room_type'] ?: 'Standard') ?></span>
                            </td>
                            <td>
                                <?php 
                                    $statusColor = 'var(--muted)';
                                    $statusBg = '#f1f5f9';
                                    if ($r['status'] == 'available') { $statusColor = '#fff'; $statusBg = 'var(--success)'; }
                                    elseif ($r['status'] == 'dirty') { $statusColor = '#fff'; $statusBg = 'var(--danger)'; }
                                    elseif ($r['status'] == 'occupied') { $statusColor = '#fff'; $statusBg = 'var(--warning)'; }
                                ?>
                                <span class="pill"
                                    style="text-transform:uppercase; font-size:10px; background:<?= $statusBg ?>; color:<?= $statusColor ?>; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                                    <?= htmlspecialchars($r['status']) ?>
                                </span>
                            </td>
                            <td style="text-align:right;">
                                <div style="display:flex; gap:8px; justify-content:flex-end;">
                                    <button class="btn"
                                        style="padding:6px 12px; font-size:12px; background:#fff; color:var(--text); border:1px solid var(--border); box-shadow: var(--shadow); border-radius: 8px;"
                                        onclick='editRoom(<?= json_encode($r) ?>)'>⚙️ Edit</button>
                                    <form method="post" action="/rooms.php"
                                        onsubmit="return confirm('Delete this room records permanently? This cannot be undone.')">
                                        <input type="hidden" name="action" value="delete_room">
                                        <input type="hidden" name="room_id" value="<?= (int) $r['id'] ?>">
                                        <button class="btn btn-danger" type="submit"
                                            style="padding:6px 12px; font-size:12px; border-radius: 8px;">🗑️ Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card" style="margin-bottom: 32px;">
    <h2 style="margin-top:0; font-size: 18px; margin-bottom: 0; cursor: pointer; display: flex; justify-content: space-between; align-items: center;"
        onclick="toggleSection('stay-status-content', this)">
        <span>📋 Current Stay Status</span>
        <span class="chevron" style="transition: transform 0.3s; transform: rotate(-90deg);">▼</span>
    </h2>
    <div id="stay-status-content" style="margin-top: 20px; display: none;">
        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>Guest</th>
                        <th>Room</th>
                        <th>Stay Window</th>
                        <th>Status</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $b): ?>
                        <tr style="transition: background 0.2s;">
                            <td style="font-weight:600; font-size: 15px; color: var(--text);"><?= htmlspecialchars($b['guest_name']) ?></td>
                            <td><span class="pill"
                                    style="background:var(--accent-soft); color:var(--accent); border: 1px solid rgba(37,99,235,0.1);"><?= htmlspecialchars($b['room']) ?></span>
                            </td>
                            <td style="font-size:13px;">
                                <div style="display: flex; gap: 8px; align-items: center;">
                                    <span style="font-weight: 700; color: var(--muted);"><?= date('D, M j', strtotime($b['check_in'])) ?></span>
                                    <span style="color: var(--border);">→</span>
                                    <span style="font-weight: 700; color: var(--accent-2);"><?= date('D, M j', strtotime($b['check_out'])) ?></span>
                                </div>
                            </td>
                            <td>
                                <?php 
                                    $bColor = 'var(--muted)';
                                    $bBg = '#f1f5f9';
                                    if ($b['status'] == 'checked_in') { $bColor = '#fff'; $bBg = 'var(--success)'; }
                                    elseif ($b['status'] == 'reserved') { $bColor = '#fff'; $bBg = 'var(--warning)'; }
                                ?>
                                <span class="pill"
                                    style="text-transform:uppercase; font-size:10px; background:<?= $bBg ?>; color:<?= $bColor ?>; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                                    <?= htmlspecialchars($b['status']) ?>
                                </span>
                            </td>
                            <td style="text-align:right;">
                                <div style="display:flex; gap:8px; justify-content:flex-end;">
                                    <?php if ($b['status'] === 'reserved'): ?>
                                        <form method="post" action="/rooms.php">
                                            <input type="hidden" name="booking_id" value="<?= (int) $b['id'] ?>">
                                            <input type="hidden" name="action" value="checkin">
                                            <button class="btn" type="submit"
                                                style="padding:6px 12px; font-size:12px; border-radius: 8px;">🔑 Check-in</button>
                                        </form>
                                    <?php elseif ($b['status'] === 'checked_in'): ?>
                                        <form method="post" action="/rooms.php">
                                            <input type="hidden" name="booking_id" value="<?= (int) $b['id'] ?>">
                                            <input type="hidden" name="action" value="checkout">
                                            <button class="btn btn-danger" type="submit"
                                                style="padding:6px 12px; font-size:12px; border-radius: 8px;">💳 Check-out</button>
                                        </form>
                                    <?php endif; ?>
                                    <a class="btn" href="/folio.php?booking_id=<?= (int) $b['id'] ?>"
                                        style="background:#fff; border:1px solid var(--border); color:var(--text); box-shadow: var(--shadow); padding:6px 12px; font-size:12px; border-radius: 8px;">📄 Folio</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


<div class="card" style="margin-top:16px;">
    <h2 style="margin-top:0; cursor: pointer; display: flex; justify-content: space-between; align-items: center;"
        onclick="toggleSection('housekeeping-content', this)">
        <span>🧹 Housekeeping</span>
        <span class="chevron" style="transition: transform 0.3s; transform: rotate(-90deg);">▼</span>
    </h2>
    <div id="housekeeping-content" style="margin-top: 20px; display: none;">
        <div class="grid grid-2">
            <div>
                <form method="post" action="/rooms.php" style="display:grid; gap:10px;">
                    <input type="hidden" name="action" value="hk_task">
                    <div>
                        <label class="muted">Room</label><br>
                        <select name="room_id" required
                            style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;">
                            <option value="">Select</option>
                            <?php foreach ($rooms as $r): ?>
                                <option value="<?= (int) $r['id'] ?>"><?= htmlspecialchars($r['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div><label class="muted">Note</label><br><input name="note"
                            style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;"
                            placeholder="e.g., Deep clean"></div>
                    <div><button class="btn" type="submit">Add Task</button></div>
                </form>
                <div style="margin-top:10px; display:flex; gap:8px; flex-wrap:wrap;">
                    <form method="post" action="/rooms.php">
                        <input type="hidden" name="action" value="hk_progress">
                        <select name="room_id" required
                            style="padding:8px;border:1px solid var(--border);border-radius:8px;">
                            <option value="">Room to mark in-progress</option>
                            <?php foreach ($rooms as $r): ?>
                                <option value="<?= (int) $r['id'] ?>"><?= htmlspecialchars($r['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button class="btn" type="submit" style="padding:8px 12px;">Mark In-Progress</button>
                    </form>
                    <form method="post" action="/rooms.php">
                        <input type="hidden" name="action" value="hk_clean">
                        <select name="room_id" required
                            style="padding:8px;border:1px solid var(--border);border-radius:8px;">
                            <option value="">Room to mark clean</option>
                            <?php foreach ($rooms as $r): ?>
                                <option value="<?= (int) $r['id'] ?>"><?= htmlspecialchars($r['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button class="btn" type="submit" style="padding:8px 12px;">Mark Clean</button>
                    </form>
                </div>
            </div>
            <div>
                <h3 style="margin-top:0;">Open Tasks</h3>
                <div style="overflow-x:auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Room</th>
                                <th>Status</th>
                                <th>Note</th>
                                <th>When</th>
                                <th>Done</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($tasks)): ?>
                                <tr>
                                    <td colspan="6" class="muted" style="padding:8px;">No open tasks.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($tasks as $t): ?>
                                    <tr>
                                        <td><?= (int) $t['id'] ?></td>
                                        <td><?= htmlspecialchars($t['room_name']) ?></td>
                                        <td class="pill"><?= htmlspecialchars($t['status']) ?></td>
                                        <td class="muted"><?= htmlspecialchars($t['note'] ?? '-') ?></td>
                                        <td class="muted"><?= htmlspecialchars($t['created_at']) ?></td>
                                        <td>
                                            <form method="post" action="/rooms.php">
                                                <input type="hidden" name="action" value="hk_done">
                                                <input type="hidden" name="task_id" value="<?= (int) $t['id'] ?>">
                                                <input type="hidden" name="room_id" value="<?= (int) $t['room_id'] ?>">
                                                <button class="btn" type="submit" style="padding:6px 10px;">Mark done</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card" style="margin-top:16px; margin-bottom: 32px;">
    <h2 style="margin-top:0; cursor: pointer; display: flex; justify-content: space-between; align-items: center;"
        onclick="toggleSection('maintenance-content', this)">
        <span>🛠️ Maintenance Tickets</span>
        <span class="chevron" style="transition: transform 0.3s; transform: rotate(-90deg);">▼</span>
    </h2>
    <div id="maintenance-content" style="margin-top: 20px; display: none;">
        <div class="grid grid-2">
            <form method="post" action="/rooms.php" style="display:grid; gap:10px;">
                <input type="hidden" name="action" value="maint_open">
                <div>
                    <label class="muted">Room</label><br>
                    <select name="room_id" required
                        style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;">
                        <option value="">Select</option>
                        <?php foreach ($rooms as $r): ?>
                            <option value="<?= (int) $r['id'] ?>"><?= htmlspecialchars($r['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div><label class="muted">Note</label><br><input name="note"
                        style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;"
                        placeholder="Issue"></div>
                <div><button class="btn" type="submit">Open Ticket</button></div>
            </form>
            <div>
                <h3 style="margin-top:0;">Open Tickets</h3>
                <div style="overflow-x:auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Room</th>
                                <th>Status</th>
                                <th>Note</th>
                                <th>When</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($maint)): ?>
                                <tr>
                                    <td colspan="6" class="muted" style="padding:8px;">None.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($maint as $m): ?>
                                    <tr>
                                        <td><?= (int) $m['id'] ?></td>
                                        <td><?= htmlspecialchars($m['room_name']) ?></td>
                                        <td class="pill"><?= htmlspecialchars($m['status']) ?></td>
                                        <td class="muted"><?= htmlspecialchars($m['note'] ?? '-') ?></td>
                                        <td class="muted"><?= htmlspecialchars($m['created_at']) ?></td>
                                        <td>
                                            <form method="post" action="/rooms.php" style="display:inline;">
                                                <input type="hidden" name="action" value="maint_status">
                                                <input type="hidden" name="ticket_id" value="<?= (int) $m['id'] ?>">
                                                <input type="hidden" name="status" value="in_progress">
                                                <button class="btn" type="submit" style="padding:6px 10px;">In Progress</button>
                                            </form>
                                            <form method="post" action="/rooms.php" style="display:inline;">
                                                <input type="hidden" name="action" value="maint_status">
                                                <input type="hidden" name="ticket_id" value="<?= (int) $m['id'] ?>">
                                                <input type="hidden" name="status" value="closed">
                                                <button class="btn" type="submit"
                                                    style="padding:6px 10px; background: linear-gradient(135deg,#15803d,#22c55e);">Close</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- EDIT ROOM MODAL -->
<div id="edit-room-modal"
    style="position:fixed; inset:0; background:rgba(0,0,0,0.5); display:none; align-items:center; justify-content:center; z-index:1000; padding:24px;">
    <div class="card" style="width:100%; max-width:500px; padding:32px; border-radius:24px;">
        <h2 style="margin-top:0; margin-bottom:24px;">Edit Room Details</h2>
        <form method="post" action="/rooms.php" style="display:grid; gap:20px;">
            <input type="hidden" name="action" value="update_room">
            <input type="hidden" name="room_id" id="edit-room-id">

            <div class="input-group">
                <label>Room Number / Name</label>
                <input name="name" id="edit-room-name" required style="padding:12px;">
            </div>

            <div class="input-group">
                <label>Room Type / Category</label>
                <input name="room_type" id="edit-room-type" placeholder="e.g. Deluxe Suite" style="padding:12px;">
            </div>

            <div style="display:flex; gap:12px; justify-content:flex-end; margin-top:12px;">
                <button type="button" class="btn"
                    style="background:#f1f5f9; color:var(--text); border:1px solid var(--border); box-shadow:none;"
                    onclick="document.getElementById('edit-room-modal').style.display='none'">Cancel</button>
                <button type="submit" class="btn">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
    function editRoom(room) {
        document.getElementById('edit-room-id').value = room.id;
        document.getElementById('edit-room-name').value = room.name;
        document.getElementById('edit-room-type').value = room.room_type || '';
        document.getElementById('edit-room-modal').style.display = 'flex';
    }

    function calculateNights() {
        const checkIn = document.getElementById('check_in').value;
        const checkOut = document.getElementById('check_out').value;
        const display = document.getElementById('nights_count');

        if (checkIn && checkOut) {
            const start = new Date(checkIn);
            const end = new Date(checkOut);
            const diffTime = end - start;
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

            if (diffDays > 0) {
                display.textContent = diffDays;
                document.getElementById('nights_display').style.color = 'var(--accent-2)';
            } else {
                display.textContent = '0';
                document.getElementById('nights_display').style.color = 'var(--danger)';
            }
        }
    }

    document.getElementById('check_in').addEventListener('change', calculateNights);
    document.getElementById('check_out').addEventListener('change', calculateNights);

    function toggleSection(contentId, header) {
        const content = document.getElementById(contentId);
        const chevron = header.querySelector('.chevron');
        const card = header.closest('.card');

        if (content.style.display === 'none') {
            content.style.display = 'block';
            chevron.style.transform = 'rotate(0deg)';
            card.style.boxShadow = 'var(--shadow-lg)';
        } else {
            content.style.display = 'none';
            chevron.style.transform = 'rotate(-90deg)';
            card.style.boxShadow = 'var(--shadow)';
        }
    }

    // Initial calculation
    document.addEventListener('DOMContentLoaded', calculateNights);
</script>