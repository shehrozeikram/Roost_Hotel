<div class="section-header">
    <div>
        <h1 class="section-title">Daily Revenue Progress</h1>
        <p class="muted">
            <?php if ($from === $to): ?>
                Detailed breakdown of income for <?= date('l, M j, Y', strtotime($from)) ?>
            <?php else: ?>
                Detailed breakdown from <?= date('M j, Y', strtotime($from)) ?> to <?= date('M j, Y', strtotime($to)) ?>
            <?php endif; ?>
        </p>
    </div>
    <div style="background: white; padding: 16px; border-radius: 12px; border: 1px solid var(--border); box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1);">
        <form method="GET" action="/reports-daily.php" style="display: flex; gap: 16px; align-items: flex-end;">
            <div style="display: flex; gap: 8px; margin-right: 8px;">
                <a href="?from=<?= date('Y-m-d') ?>&to=<?= date('Y-m-d') ?>" class="btn" style="background: <?= $from === date('Y-m-d') && $to === date('Y-m-d') ? 'var(--accent)' : 'var(--bg)' ?>; color: <?= $from === date('Y-m-d') && $to === date('Y-m-d') ? 'white' : 'inherit' ?>; padding: 8px 12px; font-size: 13px; text-decoration: none; border-radius: 6px; border: 1px solid var(--border);">Today</a>
                <a href="?from=<?= date('Y-m-d', strtotime('yesterday')) ?>&to=<?= date('Y-m-d', strtotime('yesterday')) ?>" class="btn" style="background: <?= $from === date('Y-m-d', strtotime('yesterday')) && $to === date('Y-m-d', strtotime('yesterday')) ? 'var(--accent)' : 'var(--bg)' ?>; color: <?= $from === date('Y-m-d', strtotime('yesterday')) && $to === date('Y-m-d', strtotime('yesterday')) ? 'white' : 'inherit' ?>; padding: 8px 12px; font-size: 13px; text-decoration: none; border-radius: 6px; border: 1px solid var(--border);">Yesterday</a>
            </div>
            <div>
                <label class="muted" style="font-size: 11px; font-weight: 700; text-transform: uppercase; margin-bottom: 4px; display: block;">From</label>
                <input type="date" name="from" value="<?= $from ?>" class="form-control" style="padding: 8px; border-radius: 6px;">
            </div>
            <div>
                <label class="muted" style="font-size: 11px; font-weight: 700; text-transform: uppercase; margin-bottom: 4px; display: block;">To</label>
                <input type="date" name="to" value="<?= $to ?>" class="form-control" style="padding: 8px; border-radius: 6px;">
            </div>
            <button type="submit" class="btn" style="background: var(--accent); color: white; padding: 10px 20px; font-weight: 600; border-radius: 6px;">Update</button>
        </form>
    </div>
</div>

<div class="grid grid-4" style="margin-bottom: 32px;">
    <div class="card" style="border-left: 4px solid #6366f1;">
        <div class="muted" style="font-size: 11px; font-weight: 700; text-transform: uppercase;">Food Revenue</div>
        <div style="font-size: 24px; font-weight: 800; margin: 8px 0;">Rs <?= number_format($totals['food'], 0) ?></div>
        <div class="muted" style="font-size: 11px;">Restaurant & Cafe</div>
    </div>
    <div class="card" style="border-left: 4px solid #0ea5e9;">
        <div class="muted" style="font-size: 11px; font-weight: 700; text-transform: uppercase;">Rooms Revenue</div>
        <div style="font-size: 24px; font-weight: 800; margin: 8px 0;">Rs <?= number_format($totals['rooms'], 0) ?></div>
        <div class="muted" style="font-size: 11px;">Stay Charges</div>
    </div>
    <div class="card" style="border-left: 4px solid #ec4899;">
        <div class="muted" style="font-size: 11px; font-weight: 700; text-transform: uppercase;">Event Revenue</div>
        <div style="font-size: 24px; font-weight: 800; margin: 8px 0;">Rs <?= number_format($totals['events'], 0) ?></div>
        <div class="muted" style="font-size: 11px;">Marquee & Catering</div>
    </div>
    <div class="card" style="background: var(--accent); color: white; border: none;">
        <div style="font-size: 11px; font-weight: 700; text-transform: uppercase; opacity: 0.8;">Total Progress</div>
        <div style="font-size: 24px; font-weight: 800; margin: 8px 0;">Rs <?= number_format($totals['grand'], 0) ?></div>
        <div style="font-size: 11px; opacity: 0.8;">Combined Revenue</div>
    </div>
</div>

<div style="display: grid; gap: 24px;">
    <!-- FOOD BREAKDOWN -->
    <div class="card">
        <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
            <span style="font-size: 24px;">🍽️</span> Menu Items Sold
        </h2>
        <table class="table">
            <thead>
                <tr>
                    <th>Item Name</th>
                    <th class="text-right">Sold (Cash)</th>
                    <th class="text-right">Sold (Credit)</th>
                    <th class="text-right">Total Qty</th>
                    <th class="text-right">Total Revenue</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($foodItems)): ?>
                    <tr><td colspan="5" class="text-center muted">No restaurant sales recorded for this date.</td></tr>
                <?php else: ?>
                    <?php foreach ($foodItems as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['name']) ?></td>
                            <td class="text-right"><?= number_format($item['qty_cash'], 1) ?></td>
                            <td class="text-right" style="color: var(--warning); font-weight: bold;"><?= number_format($item['qty_credit'], 1) ?></td>
                            <td class="text-right" style="font-weight: bold;"><?= number_format($item['qty'], 1) ?></td>
                            <td class="text-right">Rs <?= number_format($item['subtotal'], 0) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
            <?php if (!empty($foodItems)): ?>
            <tfoot>
                <tr style="font-weight: 800;">
                    <td colspan="4">Total Food</td>
                    <td class="text-right">Rs <?= number_format($totals['food'], 0) ?></td>
                </tr>
            </tfoot>
            <?php endif; ?>
        </table>
    </div>

    <!-- ROOMS BREAKDOWN -->
    <div class="card">
        <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
            <span style="font-size: 24px;">🔑</span> Room Occupancy Revenue
        </h2>
        <table class="table">
            <thead>
                <tr>
                    <th>Room</th>
                    <th>Guest</th>
                    <th>Charge Note</th>
                    <th class="text-right">Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($roomCharges)): ?>
                    <tr><td colspan="4" class="text-center muted">No room revenue recorded for this date.</td></tr>
                <?php else: ?>
                    <?php foreach ($roomCharges as $charge): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($charge['room_name']) ?></strong></td>
                            <td><?= htmlspecialchars($charge['guest_name']) ?></td>
                            <td class="muted" style="font-size: 12px;"><?= htmlspecialchars($charge['note']) ?></td>
                            <td class="text-right">Rs <?= number_format($charge['amount'], 0) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
            <?php if (!empty($roomCharges)): ?>
            <tfoot>
                <tr style="font-weight: 800;">
                    <td colspan="3">Total Rooms</td>
                    <td class="text-right">Rs <?= number_format($totals['rooms'], 0) ?></td>
                </tr>
            </tfoot>
            <?php endif; ?>
        </table>
    </div>

    <!-- EVENTS BREAKDOWN -->
    <div class="card">
        <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
            <span style="font-size: 24px;">🎪</span> Event Income
        </h2>
        <table class="table">
            <thead>
                <tr>
                    <th>Event</th>
                    <th>Payment Method</th>
                    <th>Note</th>
                    <th class="text-right">Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($eventPayments)): ?>
                    <tr><td colspan="4" class="text-center muted">No event payments recorded for this date.</td></tr>
                <?php else: ?>
                    <?php foreach ($eventPayments as $pay): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($pay['event_title']) ?></strong></td>
                            <td style="text-transform: capitalize;"><?= htmlspecialchars($pay['method']) ?></td>
                            <td class="muted" style="font-size: 12px;"><?= htmlspecialchars($pay['note']) ?></td>
                            <td class="text-right">Rs <?= number_format($pay['amount'], 0) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
            <?php if (!empty($eventPayments)): ?>
            <tfoot>
                <tr style="font-weight: 800;">
                    <td colspan="3">Total Event Payments</td>
                    <td class="text-right">Rs <?= number_format($totals['events'], 0) ?></td>
                </tr>
            </tfoot>
            <?php endif; ?>
        </table>
    </div>
</div>
