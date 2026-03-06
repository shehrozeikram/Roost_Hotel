<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
        <h1 style="margin-top:0;">Financial Summary (P&L)</h1>
        <a href="/reports-full-breakdown.php?from=<?= htmlspecialchars($from) ?>&to=<?= htmlspecialchars($to) ?>" class="btn"
            style="background:var(--accent); font-weight:700; padding:12px 24px; text-decoration:none; color:white;">
            📊 View Full Profit Breakdown
        </a>
    </div>
    <form method="get" action="/reports/summary.php"
        style="display:flex; gap:12px; flex-wrap:wrap; align-items:flex-end; margin-bottom:16px;">
        <div>
            <label class="muted">From</label><br>
            <input type="date" name="from" value="<?= htmlspecialchars($from) ?>"
                style="padding:10px; border:1px solid var(--border); border-radius:8px;">
        </div>
        <div>
            <label class="muted">To</label><br>
            <input type="date" name="to" value="<?= htmlspecialchars($to) ?>"
                style="padding:10px; border:1px solid var(--border); border-radius:8px;">
        </div>
        <div>
            <button class="btn" type="submit">Update Report</button>
        </div>
    </form>

    <div class="grid grid-2">
        <div class="card" style="background:#f8fafc;">
            <h3 style="margin-top:0;">Revenue Breakdown</h3>
            <table style="width:100%;">
                <tr>
                    <td>Rooms</td>
                    <td style="text-align:right;">Rs <?= number_format($roomsRevenue, 2) ?></td>
                </tr>
                <tr>
                    <td>Food (Restaurant)</td>
                    <td style="text-align:right;">Rs <?= number_format($foodRevenue, 2) ?></td>
                </tr>
                <tr>
                    <td>Halls/Events</td>
                    <td style="text-align:right;">Rs <?= number_format($eventsRevenue, 2) ?></td>
                </tr>
                <tr>
                    <td class="muted" style="font-size:13px; padding-left:12px;">↳ Cash/Card Sales</td>
                    <td style="text-align:right; font-size:13px;" class="muted">Rs <?= number_format($cashRevenue, 2) ?></td>
                </tr>
                <tr>
                    <td class="muted" style="font-size:13px; padding-left:12px;">↳ Credit Sales (Owe)</td>
                    <td style="text-align:right; font-size:13px; color:#b91c1c;">Rs <?= number_format($creditRevenue, 2) ?></td>
                </tr>
                <tr>
                    <td class="muted" style="font-size:13px; padding-left:12px;">↳ Pending (Pay Later)</td>
                    <td style="text-align:right; font-size:13px; color:var(--warning);">Rs <?= number_format($pendingRevenue ?? 0, 2) ?></td>
                </tr>
                <tr style="font-weight:700; border-top:1px solid var(--border);">
                    <td>Total Revenue</td>
                    <td style="text-align:right;">Rs <?= number_format($paymentsTotal, 2) ?></td>
                </tr>
            </table>
        </div>
        <div class="card" style="background:#f8fafc;">
            <h3 style="margin-top:0;">Operational Metrics</h3>
            <table style="width:100%;">
                <tr>
                    <td>Occupancy %</td>
                    <td style="text-align:right;"><?= $occupancyPct ?>%</td>
                </tr>
                <tr>
                    <td>ADR (Average Daily Rate)</td>
                    <td style="text-align:right;">Rs <?= number_format($adr, 2) ?></td>
                </tr>
                <tr>
                    <td>Orders Placed</td>
                    <td style="text-align:right;"><?= $ordersCount ?></td>
                </tr>
                <tr>
                    <td>Payments Collected</td>
                    <td style="text-align:right;"><?= $paymentsCount ?></td>
                </tr>
                <tr>
                    <td>Accounts Receivable (Pending)</td>
                    <td style="text-align:right; color:#b91c1c; font-weight:700;">Rs <?= number_format($receivables, 2) ?></td>
                </tr>
            </table>
        </div>
    </div>

    <div class="grid grid-2" style="margin-top:12px;">
        <div class="card" style="background:#fef2f2;">
            <h3 style="margin-top:0; color:#b91c1c;">Costs & Expenses</h3>
            <table style="width:100%;">
                <tr>
                    <td>COGS (Stock Issues)</td>
                    <td style="text-align:right;">Rs <?= number_format($cogs, 2) ?></td>
                </tr>
                <tr>
                    <td>Operating Expenses</td>
                    <td style="text-align:right;">Rs <?= number_format($totalExpenses, 2) ?></td>
                </tr>
                <tr style="font-weight:700; border-top:1px solid #fecaca;">
                    <td>Total Outflow</td>
                    <td style="text-align:right;">Rs <?= number_format($cogs + $totalExpenses, 2) ?></td>
                </tr>
            </table>
        </div>
        <div class="card" style="background:<?= $netProfit >= 0 ? '#ecfdf3' : '#fff1f2' ?>;">
            <h3 style="margin-top:0; color:<?= $netProfit >= 0 ? '#15803d' : '#be123c' ?>;">Net Profit / Loss</h3>
            <div style="font-size:32px; font-weight:800; color:<?= $netProfit >= 0 ? '#15803d' : '#be123c' ?>;">
                <?= $netProfit >= 0 ? '+' : '-' ?>Rs <?= number_format(abs($netProfit), 2) ?>
            </div>
            <div class="muted">
                Gross Profit: Rs <?= number_format($gross, 2) ?><br>
                (Revenue - COGS)
            </div>
        </div>
    </div>

    <!-- DAILY TREND CHART -->
    <div class="card" style="margin-top:24px;">
        <h3 style="margin-top:0;">📅 Daily Revenue Trend</h3>
        <div style="position:relative; height:300px;">
            <canvas id="dailyTrendChart"></canvas>
        </div>
    </div>

    <!-- SALES GRANULARITY GRID -->
    <div class="grid grid-2" style="margin-top:24px;">
        <!-- SALES BY STATION -->
        <div class="card">
            <h3 style="margin-top:0;">🍽️ Sales by Station</h3>
            <table style="width:100%;">
                <?php if (empty($stationSales)): ?>
                    <tr><td class="muted">No sales data.</td></tr>
                <?php else: ?>
                    <?php foreach ($stationSales as $st): ?>
                    <tr>
                        <td style="padding:8px 0; border-bottom:1px solid var(--border-light);">
                            <?= htmlspecialchars($st['station']) ?>
                        </td>
                        <td style="padding:8px 0; border-bottom:1px solid var(--border-light); text-align:right; font-weight:bold;">
                            Rs <?= number_format($st['total'], 0) ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </table>
        </div>

        <!-- TOP SELLERS -->
        <div class="card">
            <h3 style="margin-top:0;">🏆 Top 5 Best Sellers</h3>
            <table style="width:100%;">
                <thead>
                    <tr class="muted" style="font-size:12px; text-align:left;">
                        <th>Item</th>
                        <th style="text-align:center;">Qty</th>
                        <th style="text-align:right;">Total</th>
                    </tr>
                </thead>
                <?php if (empty($bestSellers)): ?>
                    <tr><td colspan="3" class="muted">No sales data.</td></tr>
                <?php else: ?>
                    <?php foreach ($bestSellers as $bs): ?>
                    <tr>
                        <td style="padding:8px 0; border-bottom:1px solid var(--border-light);">
                            <?= htmlspecialchars($bs['name']) ?>
                        </td>
                        <td style="padding:8px 0; border-bottom:1px solid var(--border-light); text-align:center;">
                            <?= number_format($bs['qty'], 0) ?>
                        </td>
                        <td style="padding:8px 0; border-bottom:1px solid var(--border-light); text-align:right; font-weight:bold;">
                            Rs <?= number_format($bs['total'], 0) ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </table>
        </div>
    </div>

    <!-- MONTHLY HISTORY GRAPH -->
    <div class="card" style="margin-top:24px;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <h3 style="margin-top:0;">📈 Monthly Profit & Loss History</h3>
            <div style="display:flex; gap:8px; align-items:center;">
                <a href="?from=<?= htmlspecialchars($from) ?>&to=<?= htmlspecialchars($to) ?>&month_offset=<?= ($monthOffset ?? 0) + 1 ?>"
                    class="btn"
                    style="padding:8px 16px; font-size:13px; background:var(--bg); border:1px solid var(--border); text-decoration:none;">
                    ← Previous
                </a>
                <span class="muted" style="font-size:12px; padding:0 8px;">
                    <?php
                    $currentStart = new DateTime('first day of this month');
                    $currentStart->modify('-' . ($monthOffset ?? 0) . ' months');
                    $currentStart->modify('-11 months');
                    echo $currentStart->format('M Y') . ' - ' . $currentStart->modify('+11 months')->format('M Y');
                    ?>
                </span>
                <?php if (($monthOffset ?? 0) > 0): ?>
                    <a href="?from=<?= htmlspecialchars($from) ?>&to=<?= htmlspecialchars($to) ?>&month_offset=<?= max(0, ($monthOffset ?? 0) - 1) ?>"
                        class="btn"
                        style="padding:8px 16px; font-size:13px; background:var(--bg); border:1px solid var(--border); text-decoration:none;">
                        Next →
                    </a>
                <?php else: ?>
                    <span class="btn"
                        style="padding:8px 16px; font-size:13px; background:var(--bg); border:1px solid var(--border); opacity:0.5; cursor:not-allowed;">
                        Next →
                    </span>
                <?php endif; ?>
            </div>
        </div>
        <?php if (empty($monthlyData)): ?>
            <div style="padding:40px; text-align:center; color:var(--muted);">
                <p>No monthly data available yet. Data will appear as transactions are recorded.</p>
            </div>
        <?php else: ?>
            <div style="position:relative; height:400px;">
                <canvas id="monthlyHistoryChart"></canvas>
            </div>
        <?php endif; ?>
        <div style="display:flex; justify-content:center; gap:24px; margin-top:16px; font-size:12px;">
            <div style="display:flex; align-items:center; gap:8px;">
                <div style="width:16px; height:3px; background:#10b981;"></div>
                <span>Revenue</span>
            </div>
            <div style="display:flex; align-items:center; gap:8px;">
                <div style="width:16px; height:3px; background:#ef4444;"></div>
                <span>Expenses</span>
            </div>
            <div style="display:flex; align-items:center; gap:8px;">
                <div style="width:16px; height:3px; background:#3b82f6;"></div>
                <span>Profit</span>
            </div>
        </div>
    </div>

    <?php if (!empty($expensesByCategory)): ?>
        <div class="card" style="margin-top:24px;">
            <h3 style="margin-top:0; color:#b91c1c;">📊 Operating Expenses Breakdown</h3>
            <div class="muted" style="font-size: 12px; margin-bottom: 16px;">Detailed breakdown of all operational costs
            </div>
            <div style="display: grid; gap: 12px;">
                <?php foreach ($expensesByCategory as $exp): ?>
                    <div
                        style="display: flex; justify-content: space-between; align-items: center; padding: 12px; background: #fef2f2; border-radius: 8px; border-left: 4px solid #ef4444;">
                        <div style="font-weight: 600; font-size: 14px;"><?= htmlspecialchars($exp['name']) ?></div>
                        <div style="font-weight: 800; font-size: 16px; color: #b91c1c;">
                            Rs <?= number_format((float) $exp['total'], 2) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
                <div
                    style="margin-top: 12px; padding-top: 12px; border-top: 2px solid #fecaca; display: flex; justify-content: space-between; align-items: center;">
                    <div style="font-weight: 800; font-size: 16px;">Total Operating Expenses</div>
                    <div style="font-weight: 900; font-size: 20px; color: #b91c1c;">Rs
                        <?= number_format($totalExpenses, 2) ?></div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if (!empty($detailedOrders)): ?>
        <div class="card" style="margin-top:24px;">
            <h3 style="margin-top:0;">📜 Recent Orders & Receipts</h3>
            <div class="muted" style="font-size: 12px; margin-bottom: 16px;">Click 'Reprint' to generate a copy of any past receipt</div>
            <div style="overflow-x:auto;">
                <table style="width:100%; border-collapse: collapse; min-width: 600px;">
                    <thead>
                        <tr style="text-align:left; background:#f1f5f9; color:var(--muted); font-size:12px;">
                            <th style="padding:12px; border-bottom:1px solid var(--border);">Order #</th>
                            <th style="padding:12px; border-bottom:1px solid var(--border);">Date / Time</th>
                            <th style="padding:12px; border-bottom:1px solid var(--border);">Table</th>
                            <th style="padding:12px; border-bottom:1px solid var(--border);">Total</th>
                            <th style="padding:12px; border-bottom:1px solid var(--border);">Status</th>
                            <th style="padding:12px; border-bottom:1px solid var(--border); text-align:right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($detailedOrders as $do): ?>
                        <tr style="border-bottom:1px solid var(--border-light); font-size:14px;">
                            <td style="padding:12px; font-weight:bold;">#<?= $do['id'] ?></td>
                            <td style="padding:12px; color:var(--muted);"><?= date('M j, g:i A', strtotime($do['created_at'])) ?></td>
                            <td style="padding:12px;"><?= htmlspecialchars($do['table_name'] ?? 'Walk-in') ?></td>
                            <td style="padding:12px; font-weight:bold;">Rs <?= number_format($do['total'], 0) ?></td>
                            <td style="padding:12px;">
                                <span style="font-size:11px; padding:2px 8px; border-radius:4px; font-weight:bold; 
                                    <?= $do['status'] === 'paid' ? 'background:#d1fae5; color:#065f46;' : 'background:#fee2e2; color:#991b1b;' ?>">
                                    <?= strtoupper($do['status']) ?>
                                </span>
                            </td>
                            <td style="padding:12px; text-align:right;">
                                <a href="/pos-receipt.php?id=<?= $do['id'] ?>" target="_blank" 
                                   style="text-decoration:none; background:var(--accent); color:white; padding:6px 12px; border-radius:6px; font-size:12px; font-weight:bold;">
                                   🖨️ Reprint</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- FULL MONTHLY PROFIT MODAL -->
<div id="full-profit-modal"
    style="position:fixed; inset:0; background:rgba(0,0,0,0.5); display:none; align-items:center; justify-content:center; z-index:100; padding:20px;">
    <div class="card" style="width:800px; max-width:95vw; max-height:90vh; overflow-y:auto;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
            <h2 style="margin-top:0;">📊 Full Monthly Profit & Loss Statement</h2>
            <button onclick="document.getElementById('full-profit-modal').style.display='none'"
                style="background:none; border:none; font-size:24px; cursor:pointer; color:var(--muted);">&times;</button>
        </div>

        <div style="margin-bottom:20px; padding:12px; background:#f8fafc; border-radius:8px;">
            <strong>Period:</strong> <?= date('F j, Y', strtotime($from)) ?> to <?= date('F j, Y', strtotime($to)) ?>
        </div>

        <!-- REVENUE SECTION -->
        <div class="card" style="background:#ecfdf3; border-left:4px solid #10b981; margin-bottom:16px;">
            <h3 style="margin-top:0; color:#15803d;">💰 Total Revenue</h3>
            <table style="width:100%; font-size:14px;">
                <tr>
                    <td>Rooms Revenue</td>
                    <td style="text-align:right; font-weight:700;">Rs <?= number_format($roomsRevenue, 2) ?></td>
                </tr>
                <tr>
                    <td>Food (Restaurant)</td>
                    <td style="text-align:right; font-weight:700;">Rs <?= number_format($foodRevenue, 2) ?></td>
                </tr>
                <tr>
                    <td>Halls/Events Revenue</td>
                    <td style="text-align:right; font-weight:700;">Rs <?= number_format($eventsRevenue, 2) ?></td>
                </tr>
                <tr style="border-top:2px solid #10b981; font-weight:900; font-size:18px; padding-top:8px;">
                    <td><strong>TOTAL REVENUE</strong></td>
                    <td style="text-align:right; color:#15803d;"><strong>Rs
                            <?= number_format($paymentsTotal, 2) ?></strong></td>
                </tr>
            </table>
        </div>

        <!-- COGS SECTION -->
        <div class="card" style="background:#fff7ed; border-left:4px solid #f59e0b; margin-bottom:16px;">
            <h3 style="margin-top:0; color:#d97706;">📦 Cost of Goods Sold (COGS)</h3>
            <table style="width:100%; font-size:14px;">
                <tr>
                    <td>Stock Issues (Inventory Cost)</td>
                    <td style="text-align:right; font-weight:700; color:#d97706;">Rs <?= number_format($cogs, 2) ?></td>
                </tr>
                <tr style="border-top:2px solid #f59e0b; font-weight:900; font-size:16px;">
                    <td><strong>TOTAL COGS</strong></td>
                    <td style="text-align:right; color:#d97706;"><strong>Rs <?= number_format($cogs, 2) ?></strong></td>
                </tr>
            </table>
            <div
                style="margin-top:12px; padding:8px; background:#fef3c7; border-radius:4px; font-size:12px; color:#92400e;">
                <strong>Gross Profit:</strong> Rs <?= number_format($gross, 2) ?>
                <span class="muted">(Revenue - COGS)</span>
            </div>
        </div>

        <!-- EXPENSES SECTION -->
        <div class="card" style="background:#fef2f2; border-left:4px solid #ef4444; margin-bottom:16px;">
            <h3 style="margin-top:0; color:#b91c1c;">💸 Operating Expenses</h3>
            <div style="margin-bottom:12px; font-size:12px; color:#991b1b;">
                All operational costs including salaries, utilities, maintenance, and other expenses
            </div>
            <table style="width:100%; font-size:14px;">
                <?php if (empty($expensesByCategory)): ?>
                    <tr>
                        <td colspan="2" class="muted" style="text-align:center; padding:20px;">
                            No expenses recorded for this period.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($expensesByCategory as $exp): ?>
                        <tr>
                            <td style="padding:8px 0;">
                                <strong><?= htmlspecialchars($exp['name']) ?></strong>
                                <?php if ($exp['name'] === 'Staff Salaries'): ?>
                                    <span style="font-size:11px; color:#991b1b; margin-left:8px;">(includes all salary
                                        payments)</span>
                                <?php endif; ?>
                            </td>
                            <td style="text-align:right; font-weight:700; color:#b91c1c; padding:8px 0;">
                                Rs <?= number_format((float) $exp['total'], 2) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                <tr style="border-top:2px solid #fecaca; font-weight:900; font-size:18px; padding-top:12px;">
                    <td><strong>TOTAL OPERATING EXPENSES</strong></td>
                    <td style="text-align:right; color:#b91c1c;"><strong>Rs
                            <?= number_format($totalExpenses, 2) ?></strong></td>
                </tr>
            </table>
        </div>

        <!-- NET PROFIT SECTION -->
        <div class="card"
            style="background:<?= $netProfit >= 0 ? '#ecfdf3' : '#fef2f2' ?>; border-left:4px solid <?= $netProfit >= 0 ? '#10b981' : '#ef4444' ?>; margin-bottom:16px;">
            <h3 style="margin-top:0; color:<?= $netProfit >= 0 ? '#15803d' : '#b91c1c' ?>;">💵 Net Profit / Loss</h3>
            <table style="width:100%; font-size:16px;">
                <tr>
                    <td style="padding:12px 0;"><strong>Total Revenue</strong></td>
                    <td style="text-align:right; font-weight:700; padding:12px 0;">Rs
                        <?= number_format($paymentsTotal, 2) ?></td>
                </tr>
                <tr>
                    <td style="padding:8px 0;">Less: Cost of Goods Sold</td>
                    <td style="text-align:right; color:#d97706; padding:8px 0;">- Rs <?= number_format($cogs, 2) ?></td>
                </tr>
                <tr style="border-top:1px solid var(--border);">
                    <td style="padding:8px 0;"><strong>Gross Profit</strong></td>
                    <td style="text-align:right; font-weight:700; padding:8px 0;">Rs <?= number_format($gross, 2) ?>
                    </td>
                </tr>
                <tr>
                    <td style="padding:8px 0;">Less: Operating Expenses</td>
                    <td style="text-align:right; color:#b91c1c; padding:8px 0;">- Rs
                        <?= number_format($totalExpenses, 2) ?></td>
                </tr>
                <tr
                    style="border-top:2px solid <?= $netProfit >= 0 ? '#10b981' : '#ef4444' ?>; font-weight:900; font-size:24px;">
                    <td style="padding:16px 0;"><strong>NET PROFIT / LOSS</strong></td>
                    <td style="text-align:right; color:<?= $netProfit >= 0 ? '#15803d' : '#b91c1c' ?>; padding:16px 0;">
                        <strong><?= $netProfit >= 0 ? '+' : '' ?>Rs <?= number_format($netProfit, 2) ?></strong>
                    </td>
                </tr>
            </table>
            <div
                style="margin-top:16px; padding:12px; background:<?= $netProfit >= 0 ? '#d1fae5' : '#fee2e2' ?>; border-radius:8px; font-size:13px; color:<?= $netProfit >= 0 ? '#065f46' : '#991b1b' ?>;">
                <strong>Profit Margin:</strong>
                <?= $paymentsTotal > 0 ? number_format(($netProfit / $paymentsTotal) * 100, 2) : '0.00' ?>%
                <br>
                <span style="font-size:11px;">
                    <?= $netProfit >= 0 ? '✅ Profitable period' : '⚠️ Loss-making period' ?>
                </span>
            </div>
        </div>

        <!-- SUMMARY STATS -->
        <div class="card" style="background:#f8fafc; margin-top:16px;">
            <h4 style="margin-top:0; font-size:14px;">📈 Key Performance Indicators</h4>
            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:12px; font-size:13px;">
                <div>
                    <span class="muted">Occupancy Rate:</span>
                    <strong style="margin-left:8px;"><?= $occupancyPct ?>%</strong>
                </div>
                <div>
                    <span class="muted">Average Daily Rate (ADR):</span>
                    <strong style="margin-left:8px;">Rs <?= number_format($adr, 2) ?></strong>
                </div>
                <div>
                    <span class="muted">Total Orders:</span>
                    <strong style="margin-left:8px;"><?= $ordersCount ?></strong>
                </div>
                <div>
                    <span class="muted">Total Payments:</span>
                    <strong style="margin-left:8px;"><?= $paymentsCount ?></strong>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Close modal when clicking outside
    document.getElementById('full-profit-modal')?.addEventListener('click', function (e) {
        if (e.target === this) {
            this.style.display = 'none';
        }
    });

    // Monthly History Chart
    <?php if (!empty($monthlyData)): ?>
        const monthlyCtx = document.getElementById('monthlyHistoryChart');
        if (monthlyCtx) {
            const monthlyData = <?= json_encode($monthlyData) ?>;

            new Chart(monthlyCtx, {
                type: 'line',
                data: {
                    labels: monthlyData.map(d => d.month_short),
                    datasets: [
                        {
                            label: 'Revenue',
                            data: monthlyData.map(d => d.revenue),
                            borderColor: '#10b981',
                            backgroundColor: 'rgba(16, 185, 129, 0.1)',
                            borderWidth: 3,
                            fill: false,
                            tension: 0.4,
                            pointRadius: 5,
                            pointHoverRadius: 7,
                            pointBackgroundColor: '#10b981',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2
                        },
                        {
                            label: 'Expenses',
                            data: monthlyData.map(d => d.expenses),
                            borderColor: '#ef4444',
                            backgroundColor: 'rgba(239, 68, 68, 0.1)',
                            borderWidth: 3,
                            fill: false,
                            tension: 0.4,
                            pointRadius: 5,
                            pointHoverRadius: 7,
                            pointBackgroundColor: '#ef4444',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2
                        },
                        {
                            label: 'Profit',
                            data: monthlyData.map(d => d.profit),
                            borderColor: '#3b82f6',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            borderWidth: 3,
                            fill: false,
                            tension: 0.4,
                            pointRadius: 5,
                            pointHoverRadius: 7,
                            pointBackgroundColor: '#3b82f6',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false,
                            callbacks: {
                                label: function (context) {
                                    return context.dataset.label + ': Rs ' + context.parsed.y.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: false,
                            ticks: {
                                callback: function (value) {
                                    return 'Rs ' + value.toLocaleString('en-US', { minimumFractionDigits: 0, maximumFractionDigits: 0 });
                                }
                            },
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    },
                    interaction: {
                        mode: 'nearest',
                        axis: 'x',
                        intersect: false
                    }
                }
            });
        }
    <?php endif; ?>
</script>
<script>
    // Daily Trend Chart
    <?php if (!empty($trendData)): ?>
        const dailyCtx = document.getElementById('dailyTrendChart');
        if (dailyCtx) {
            const dailyData = <?= json_encode($trendData) ?>;
            new Chart(dailyCtx, {
                type: 'bar',
                data: {
                    labels: dailyData.map(d => d.short),
                    datasets: [{
                        label: 'Revenue',
                        data: dailyData.map(d => d.amount),
                        backgroundColor: 'rgba(59, 130, 246, 0.6)',
                        borderColor: '#3b82f6',
                        borderWidth: 1,
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return 'Rs ' + context.parsed.y.toLocaleString();
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: value => 'Rs ' + value.toLocaleString()
                            }
                        },
                        x: {
                            grid: { display: false }
                        }
                    }
                }
            });
        }
    <?php endif; ?>
</script>