<?php
$layout = 'main'; // Assume main layout
/* @var array $transactions */
/* @var array $summary */
/* @var string $from */
/* @var string $to */
/* @var int $currentPage */
/* @var int $totalPages */
/* @var int $totalItems */
/* @var int $perPage */
?>

<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <h1 style="margin-top:0;">📊 Full Profit Breakdown</h1>
        <a href="/reports-summary.php?from=<?= $from ?>&to=<?= $to ?>" class="btn"
            style="background:#334155; color:white; font-weight:600; padding:8px 16px; text-decoration:none; border-radius:6px;">
            ← Back to Summary
        </a>
    </div>

    <!-- Date Filter -->
    <div
        style="background:#f8fafc; padding:16px; border-radius:8px; margin-bottom:24px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
        <div style="display:flex; gap:8px; flex-wrap:wrap;">
            <a href="?from=<?= date('Y-m-d') ?>&to=<?= date('Y-m-d') ?>" class="btn"
                style="padding:6px 12px; font-size:13px; background:#e2e8f0; border:1px solid #cbd5e1; color:#0f172a; font-weight:600; text-decoration:none; border-radius:4px;">Today</a>
            <a href="?from=<?= date('Y-m-d', strtotime('-1 day')) ?>&to=<?= date('Y-m-d', strtotime('-1 day')) ?>"
                class="btn"
                style="padding:6px 12px; font-size:13px; background:#e2e8f0; border:1px solid #cbd5e1; color:#0f172a; font-weight:600; text-decoration:none; border-radius:4px;">Yesterday</a>
            <a href="?from=<?= date('Y-m-d', strtotime('-7 days')) ?>&to=<?= date('Y-m-d') ?>" class="btn"
                style="padding:6px 12px; font-size:13px; background:#e2e8f0; border:1px solid #cbd5e1; color:#0f172a; font-weight:600; text-decoration:none; border-radius:4px;">Last
                7 Days</a>
            <a href="?from=<?= date('Y-m-d', strtotime('-30 days')) ?>&to=<?= date('Y-m-d') ?>" class="btn"
                style="padding:6px 12px; font-size:13px; background:#e2e8f0; border:1px solid #cbd5e1; color:#0f172a; font-weight:600; text-decoration:none; border-radius:4px;">This
                Month</a>
        </div>

        <form method="get" action="/reports-full-breakdown.php"
            style="display:flex; flex-wrap:wrap; gap:12px; align-items:flex-end;">
            <div>
                <label class="muted" style="font-size:13px;">From</label><br>
                <input type="date" name="from" value="<?= htmlspecialchars($from) ?>"
                    style="padding:6px; border:1px solid #cbd5e1; border-radius:4px; color:#334155;">
            </div>
            <div>
                <label class="muted" style="font-size:13px;">To</label><br>
                <input type="date" name="to" value="<?= htmlspecialchars($to) ?>"
                    style="padding:6px; border:1px solid #cbd5e1; border-radius:4px; color:#334155;">
            </div>

            <!-- New Filters -->
            <div>
                <label class="muted" style="font-size:13px;">Type</label><br>
                <select name="filter_type"
                    style="padding:7px; border:1px solid #cbd5e1; border-radius:4px; color:#334155; background:white;">
                    <option value="all" <?= ($filterType ?? 'all') == 'all' ? 'selected' : '' ?>>All Types</option>
                    <option value="sale" <?= ($filterType ?? '') == 'sale' ? 'selected' : '' ?>>Sales Only</option>
                    <option value="expense" <?= ($filterType ?? '') == 'expense' ? 'selected' : '' ?>>Expenses Only
                    </option>
                    <option value="cogs" <?= ($filterType ?? '') == 'cogs' ? 'selected' : '' ?>>COGS Only</option>
                    <option value="tip" <?= ($filterType ?? '') == 'tip' ? 'selected' : '' ?>>Waiter Tips</option>
                </select>
            </div>
            <div>
                <label class="muted" style="font-size:13px;">Status</label><br>
                <select name="filter_status"
                    style="padding:7px; border:1px solid #cbd5e1; border-radius:4px; color:#334155; background:white;">
                    <option value="all" <?= ($filterStatus ?? 'all') == 'all' ? 'selected' : '' ?>>All Statuses</option>
                    <option value="paid" <?= ($filterStatus ?? '') == 'paid' ? 'selected' : '' ?>>Paid</option>
                    <option value="owe" <?= ($filterStatus ?? '') == 'owe' ? 'selected' : '' ?>>Owe / Credit</option>
                </select>
            </div>
            <div>
                <label class="muted" style="font-size:13px;">Search</label><br>
                <input type="text" name="search" value="<?= htmlspecialchars($search ?? '') ?>"
                    placeholder="Order #, Table, Item..."
                    style="padding:6px; border:1px solid #cbd5e1; border-radius:4px; color:#334155; width:140px;">
            </div>

            <button class="btn" type="submit"
                style="background:#3b82f6; color:white; border:none; padding:8px 16px; border-radius:4px; font-weight:600;">Update</button>
        </form>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-4" style="gap:16px; margin-bottom:24px;">
        <div class="card" style="background:#ecfdf3; padding:16px;">
            <div class="muted" style="font-size:12px;">Total Revenue</div>
            <div style="font-size:20px; font-weight:bold; color:#15803d;">Rs
                <?= number_format($summary['revenue'], 2) ?>
            </div>
        </div>
        <div class="card" style="background:#fff7ed; padding:16px;">
            <div class="muted" style="font-size:12px;">COGS (Stock)</div>
            <div style="font-size:20px; font-weight:bold; color:#c2410c;">Rs
                <?= number_format(abs($summary['cogs']), 2) ?>
            </div>
        </div>
        <div class="card" style="background:#fef2f2; padding:16px;">
            <div class="muted" style="font-size:12px;">Expenses</div>
            <div style="font-size:20px; font-weight:bold; color:#b91c1c;">Rs
                <?= number_format(abs($summary['expenses']), 2) ?>
            </div>
        </div>
        <div class="card"
            style="background:<?= $summary['net'] >= 0 ? '#f0fdf4' : '#fef2f2' ?>; padding:16px; border:2px solid <?= $summary['net'] >= 0 ? '#10b981' : '#ef4444' ?>;">
            <div class="muted" style="font-size:12px;">Net Profit</div>
            <div style="font-size:20px; font-weight:bold; color:<?= $summary['net'] >= 0 ? '#15803d' : '#b91c1c' ?>;">
                Rs <?= number_format($summary['net'], 2) ?>
            </div>
        </div>
    </div>

    <!-- Details Table -->
    <h3 style="margin-top:0;">📜 Transaction Log</h3>
    <table style="width:100%; border-collapse: collapse; margin-top:12px;">
        <thead>
            <tr style="background:#f1f5f9; text-align:left; color:var(--muted); font-size:13px;">
                <th style="padding:12px;">Date/Time</th>
                <th style="padding:12px;">Type</th>
                <th style="padding:12px;">Description</th>
                <th style="padding:12px; text-align:right;">Amount</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($transactions)): ?>
                <tr>
                    <td colspan="4" style="padding:20px; text-align:center;" class="muted">No transactions found for this
                        period.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($transactions as $t): ?>
                    <?php
                    $typeColor = match ($t['type']) {
                        'Sale' => 'background:#d1fae5; color:#065f46;', // Green
                        'Expense' => 'background:#fee2e2; color:#991b1b;', // Red
                        'COGS' => 'background:#ffedd5; color:#9a3412;', // Orange
                        'Tip' => 'background:#eff6ff; color:#1e40af;', // Blue
                        default => 'background:#f3f4f6; color:#374151;'
                    };
                    $amountColor = $t['amount'] >= 0 ? '#15803d' : '#b91c1c';
                    ?>
                    <tr style="border-bottom:1px solid var(--border-light);">
                        <td style="padding:12px; font-size:13px;">
                            <?= date('Y-m-d H:i', strtotime($t['created_at'])) ?>
                        </td>
                        <td style="padding:12px;">
                            <span
                                style="font-size:11px; padding:2px 8px; border-radius:4px; font-weight:bold; <?= $typeColor ?>">
                                <?= $t['type'] ?>
                            </span>
                        </td>
                        <td style="padding:12px; font-size:14px; color:#334155;">
                            <?= htmlspecialchars($t['description']) ?>
                            <?php if ($t['type'] === 'Sale' && isset($t['order_id'])): ?>
                                <div style="margin-top:4px;">
                                    <a href="/pos-receipt.php?id=<?= $t['order_id'] ?>" target="_blank"
                                        style="font-size:11px; text-decoration:none; color:#3b82f6; font-weight:bold; border:1px solid #3b82f6; padding:2px 6px; border-radius:4px;">🖨️
                                        Reprint Receipt</a>
                                    <a href="/pos-receipt.php?id=<?= $t['order_id'] ?>&mode=kot" target="_blank"
                                        style="font-size:11px; text-decoration:none; color:#64748b; font-weight:bold; border:1px solid #64748b; padding:2px 6px; border-radius:4px; margin-left:4px;">👨‍🍳
                                        KOT</a>
                                </div>
                            <?php elseif ($t['type'] === 'Sale' && isset($t['booking_id'])): ?>
                                <div style="margin-top:4px;">
                                    <a href="/folio-receipt.php?booking_id=<?= $t['booking_id'] ?>" target="_blank"
                                        style="font-size:11px; text-decoration:none; color:#10b981; font-weight:bold; border:1px solid #10b981; padding:2px 6px; border-radius:4px;">🖨️
                                        Reprint Bill</a>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td style="padding:12px; text-align:right; font-weight:bold; color:<?= $amountColor ?>;">
                            Rs <?= number_format($t['amount'], 2) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
        <div
            style="margin-top:24px; display:flex; justify-content:space-between; align-items:center; background:#f8fafc; padding:12px 16px; border-radius:8px; border:1px solid #e2e8f0;">
            <div style="font-size:13px; color:#64748b;">
                Showing <?= $totalItems > 0 ? ($currentPage - 1) * $perPage + 1 : 0 ?> -
                <?= min($totalItems, $currentPage * $perPage) ?> of <?= $totalItems ?> transactions
            </div>
            <div style="display:flex; gap:8px;">
                <?php
                $params = $_GET;
                $genUrl = function ($p) use ($params) {
                    $params['page'] = $p;
                    return '?' . http_build_query($params);
                };
                ?>

                <?php if ($currentPage > 1): ?>
                    <a href="<?= $genUrl($currentPage - 1) ?>" class="btn"
                        style="padding:6px 12px; background:white; border:1px solid #cbd5e1; color:#334155; text-decoration:none; border-radius:4px; font-size:13px; font-weight:600;">Previous</a>
                <?php endif; ?>

                <?php
                $startPage = max(1, $currentPage - 2);
                $endPage = min($totalPages, $currentPage + 2);
                for ($i = $startPage; $i <= $endPage; $i++):
                    ?>
                    <a href="<?= $genUrl($i) ?>" class="btn"
                        style="padding:6px 12px; background:<?= $i == $currentPage ? '#3b82f6' : 'white' ?>; border:1px solid <?= $i == $currentPage ? '#3b82f6' : '#cbd5e1' ?>; color:<?= $i == $currentPage ? 'white' : '#334155' ?>; text-decoration:none; border-radius:4px; font-size:13px; font-weight:600;"><?= $i ?></a>
                <?php endfor; ?>

                <?php if ($currentPage < $totalPages): ?>
                    <a href="<?= $genUrl($currentPage + 1) ?>" class="btn"
                        style="padding:6px 12px; background:white; border:1px solid #cbd5e1; color:#334155; text-decoration:none; border-radius:4px; font-size:13px; font-weight:600;">Next</a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>