<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div style="margin-bottom: 32px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h2 style="margin: 0; font-size: 20px; font-weight: 800; letter-spacing: -0.5px;">🚀 Management Shortcuts</h2>
        <div style="display: flex; gap: 12px; align-items: center;">
            <div class="pill"
                style="background: rgba(var(--success-rgb), 0.1); color: var(--success); border: 1px solid rgba(var(--success-rgb), 0.2);">
                <span style="font-size: 10px; margin-right: 6px;">●</span> System Online
            </div>
            <div class="muted" style="font-size: 13px; font-weight: 500;"><?= date('l, M j, Y') ?></div>
        </div>
    </div>

    <div class="grid grid-4" style="gap: 20px;">
        <a href="/pos.php" class="card shortcut-card"
            style="background: linear-gradient(135deg, #6366f1 0%, #4338ca 100%); color: white; border: none; padding: 24px; text-decoration: none; transition: transform 0.2s, box-shadow 0.2s; position: relative; overflow: hidden;">
            <div style="position: absolute; right: -10px; bottom: -10px; font-size: 64px; opacity: 0.15;">🍽️</div>
            <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                <div style="font-size: 28px; margin-bottom: 12px;">🍽️</div>
                <?php if ($activeTables > 0): ?>
                    <span class="pill"
                        style="background:#ef4444; color:white; border:none; padding: 4px 10px; font-size: 11px; font-weight:800;"><?= $activeTables ?>
                        ACTIVE</span>
                <?php endif; ?>
            </div>
            <div style="font-weight: 700; font-size: 16px;">Restaurant POS</div>
            <div style="font-size: 12px; opacity: 0.8; margin-top: 4px;">Service & Billing</div>
            <div style="margin-top: 12px; display:flex; gap:8px;">
                <span
                    style="font-size: 11px; background: rgba(255,255,255,0.2); padding: 4px 8px; border-radius: 6px; font-weight: 600;">NEW
                    ORDER</span>
                <?php if ($activeTables > 0): ?>
                    <span onclick="event.preventDefault(); window.location.href='/pos-active.php'"
                        style="font-size: 11px; background: rgba(255,255,255,0.4); padding: 4px 8px; border-radius: 6px; font-weight: 600;">VIEW
                        ACTIVE</span>
                <?php endif; ?>
            </div>
        </a>

        <a href="/rooms.php" class="card shortcut-card"
            style="background: linear-gradient(135deg, #0ea5e9 0%, #0369a1 100%); color: white; border: none; padding: 24px; text-decoration: none; transition: transform 0.2s, box-shadow 0.2s; position: relative; overflow: hidden;">
            <div style="position: absolute; right: -10px; bottom: -10px; font-size: 64px; opacity: 0.15;">🔑</div>
            <div style="font-size: 28px; margin-bottom: 12px;">🔑</div>
            <div style="font-weight: 700; font-size: 16px;">Hotel Room</div>
            <div style="font-size: 12px; opacity: 0.8; margin-top: 4px;">Check-in / Check-out</div>
        </a>

        <a href="/events.php" class="card shortcut-card"
            style="background: linear-gradient(135deg, #ec4899 0%, #be185d 100%); color: white; border: none; padding: 24px; text-decoration: none; transition: transform 0.2s, box-shadow 0.2s; position: relative; overflow: hidden;">
            <div style="position: absolute; right: -10px; bottom: -10px; font-size: 64px; opacity: 0.15;">🎪</div>
            <div style="font-size: 28px; margin-bottom: 12px;">🎪</div>
            <div style="font-weight: 700; font-size: 16px;">Halls</div>
            <div style="font-size: 12px; opacity: 0.8; margin-top: 4px;">Event Bookings</div>
        </a>

        <a href="/inventory.php" class="card shortcut-card"
            style="background: linear-gradient(135deg, #64748b 0%, #334155 100%); color: white; border: none; padding: 24px; text-decoration: none; transition: transform 0.2s, box-shadow 0.2s; position: relative; overflow: hidden;">
            <div style="position: absolute; right: -10px; bottom: -10px; font-size: 64px; opacity: 0.15;">📦</div>
            <div style="font-size: 28px; margin-bottom: 12px;">📦</div>
            <div style="font-weight: 700; font-size: 16px;">Store</div>
            <div style="font-size: 12px; opacity: 0.8; margin-top: 4px;">Stock & Control</div>
        </a>
    </div>
</div>

<style>
    .shortcut-card:hover,
    .clickable-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px -10px rgba(0, 0, 0, 0.3);
    }
</style>

<!-- TOP KPI ROW -->
<div class="grid" style="display:grid; grid-template-columns: repeat(5, 1fr); gap: 20px; margin-bottom: 24px;">
    <a href="/reports-daily.php" class="card clickable-card"
        style="border-bottom: 4px solid var(--accent); text-decoration: none; color: inherit; transition: transform 0.2s, box-shadow 0.2s; display: block;">
        <div class="muted" style="font-size: 11px; font-weight: 700; text-transform: uppercase;">Today's Revenue</div>
        <div style="font-size: 28px; font-weight: 900; margin: 8px 0;">Rs <?= number_format($revenue, 0) ?></div>
        <div style="font-size: 12px; color: var(--success); display: flex; justify-content: space-between;">
            <span>↑ Growth tracked live</span>
            <span style="font-weight: 600;">View Detail →</span>
        </div>
    </a>

    <!-- Credit Sales Card -->
    <a href="/credit.php" class="card clickable-card"
        style="border-bottom: 4px solid #8b5cf6; text-decoration: none; color: inherit; display: block;">
        <div class="muted" style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: #7c3aed;">Credit
            Sales (Owe)</div>
        <div style="font-size: 28px; font-weight: 900; margin: 8px 0; color: #7c3aed;">Rs
            <?= number_format($paymentSplit['credit'] ?? 0, 0) ?>
        </div>
        <div style="font-size: 12px;" class="muted">Amount owed by customers</div>
    </a>

    <div class="card" style="border-bottom: 4px solid var(--success);">
        <div class="muted" style="font-size: 11px; font-weight: 700; text-transform: uppercase;">Occupancy</div>
        <div style="font-size: 28px; font-weight: 900; margin: 8px 0;"><?= $occupancy ?>%</div>
        <div style="font-size: 12px;" class="muted"><?= $roomsOcc ?> / <?= $roomsTotal ?> Rooms Active</div>
    </div>
    <div class="card" style="border-bottom: 4px solid var(--accent-2);">
        <div class="muted" style="font-size: 11px; font-weight: 700; text-transform: uppercase;">ADR</div>
        <div style="font-size: 28px; font-weight: 900; margin: 8px 0;">Rs <?= number_format($adr, 0) ?></div>
        <div style="font-size: 12px;" class="muted">Avg. Daily Rate</div>
    </div>
    <div class="card" style="border-bottom: 4px solid var(--warning);">
        <div class="muted" style="font-size: 11px; font-weight: 700; text-transform: uppercase;">Net Profit</div>
        <div
            style="font-size: 28px; font-weight: 900; margin: 8px 0; color: <?= $gross >= 0 ? 'var(--success)' : 'var(--danger)' ?>;">
            Rs <?= number_format($gross, 0) ?>
        </div>
        <div style="font-size: 12px;" class="muted">After COGS deduction</div>
    </div>
</div>

<!-- CHARTS ROW -->
<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px; margin-bottom: 32px;">
    <!-- LINE CHART: REVENUE TREND -->
    <div class="card">
        <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">📈 7-Day Revenue Trend</h2>
        <canvas id="revenueTrendChart" height="100"></canvas>
    </div>

    <!-- PIE CHART: CATEGORY SPLIT -->
    <div class="card">
        <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">🥧 Sales Mix</h2>
        <canvas id="categorySplitChart"></canvas>
    </div>
</div>

<!-- ALERTS CENTER (Full Width) -->
<div class="card" style="margin-top: 10px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2 style="margin:0; font-size: 18px;">🔔 Smart Alerts & Notifications</h2>
        <span class="badge" style="background: var(--danger);"><?= count($lowStock) + count($expiring) + $openShifts ?>
            Active Alerts</span>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 16px;">
        <?php if ($openShifts > 0): ?>
            <div
                style="padding: 16px; background: #fff1f2; border-radius: 12px; display: flex; align-items: center; gap: 16px; border: 1px solid #fecdd3;">
                <span style="font-size: 24px;">⚠️</span>
                <div>
                    <div style="font-weight: 700; color: #991b1b; font-size: 14px;">Attendance Anomaly</div>
                    <div class="muted" style="font-size: 13px;"><?= $openShifts ?> staff members haven't clocked out.</div>
                </div>
            </div>
        <?php endif; ?>

        <?php if (!empty($lowStock)): ?>
            <div
                style="padding: 16px; background: #fef2f2; border-radius: 12px; display: flex; align-items: center; gap: 16px; border: 1px solid #fee2e2;">
                <span style="font-size: 24px;">📦</span>
                <div>
                    <div style="font-weight: 700; color: #991b1b; font-size: 14px;">Stock Replenishment</div>
                    <div class="muted" style="font-size: 13px;"><?= count($lowStock) ?> items are below minimum level.</div>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($marqueeUpcoming > 0): ?>
            <div
                style="padding: 16px; background: #eff6ff; border-radius: 12px; display: flex; align-items: center; gap: 16px; border: 1px solid #dbeafe;">
                <span style="font-size: 24px;">🎪</span>
                <div>
                    <div style="font-weight: 700; color: #1e40af; font-size: 14px;">Upcoming Events</div>
                    <div class="muted" style="font-size: 13px;"><?= $marqueeUpcoming ?> hall bookings approaching.</div>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($openShifts === 0 && empty($lowStock) && $marqueeUpcoming === 0): ?>
            <div style="grid-column: 1 / -1; text-align: center; padding: 24px;" class="muted">
                ✨ Everything looks good. No active alerts at the moment.
            </div>
        <?php endif; ?>
    </div>

    <div
        style="margin-top: 20px; border-top: 1px solid var(--border); padding-top: 16px; display: flex; justify-content: center;">
        <a href="/inventory.php#alerts" class="muted"
            style="text-decoration: none; font-size: 12px; font-weight: 600; letter-spacing: 0.5px;">VIEW ALL CRITICAL
            ALERTS →</a>
    </div>
</div>

<script>
    // --- Revenue Trend Chart ---
    const trendCtx = document.getElementById('revenueTrendChart').getContext('2d');
    new Chart(trendCtx, {
        type: 'line',
        data: {
            labels: <?= json_encode(array_column($trend, 'day')) ?>,
            datasets: [{
                label: 'Daily Sales (Rs)',
                data: <?= json_encode(array_column($trend, 'amount')) ?>,
                borderColor: '#2563eb',
                backgroundColor: 'rgba(37,99,235,0.1)',
                fill: true,
                tension: 0.4,
                pointRadius: 4,
                pointBackgroundColor: '#fff',
                pointBorderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { display: false } },
                x: { grid: { display: false } }
            }
        }
    });

    // --- Category Split Chart ---
    const splitCtx = document.getElementById('categorySplitChart').getContext('2d');
    new Chart(splitCtx, {
        type: 'doughnut',
        data: {
            labels: <?= json_encode(array_keys($categories)) ?>,
            datasets: [{
                data: <?= json_encode(array_values($categories)) ?>,
                backgroundColor: ['#2563eb', '#10b981', '#7c3aed'],
                borderWidth: 0,
                hoverOffset: 10
            }]
        },
        options: {
            responsive: true,
            cutout: '70%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { usePointStyle: true, padding: 20, font: { family: 'Inter', size: 12 } }
                }
            }
        }
    });
</script>