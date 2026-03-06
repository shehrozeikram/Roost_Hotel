<div class="section-header">
    <div>
        <a href="/credit.php" style="text-decoration:none; color:var(--text-muted); font-size:14px;">&larr; Back to
            List</a>
        <h1 class="section-title">Ledger:
            <?= htmlspecialchars($customer['name']) ?>
        </h1>
        <div class="muted">
            Phone:
            <?= htmlspecialchars($customer['phone']) ?> |
            Limit: Rs
            <?= number_format($customer['credit_limit']) ?>
        </div>
    </div>
    <div style="font-size:24px; font-weight:800; color:<?= $customer['current_balance'] > 0 ? '#dc2626' : '#166534' ?>">
        Balance: Rs
        <?= number_format($customer['current_balance'], 2) ?>
    </div>
</div>

<div class="card">
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Details</th>
                    <th style="text-align:right;">Amount</th>
                    <th style="text-align:right;">Balance</th>
                    <th>Created By</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($transactions as $t): ?>
                    <tr>
                        <td class="muted">
                            <?= date('Y-m-d H:i', strtotime($t['created_at'])) ?>
                        </td>
                        <td>
                            <?php if ($t['type'] === 'debit'): ?>
                                <span class="pill" style="background:#fee2e2; color:#991b1b;">Debit (Owe)</span>
                            <?php else: ?>
                                <span class="pill" style="background:#dcfce7; color:#166534;">Credit (Pay)</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($t['order_ref']): ?>
                                <a href="/pos-receipt.php?id=<?= $t['order_ref'] ?>&mode=combined" target="_blank"
                                    style="font-weight:600; text-decoration:underline; color:var(--accent);">
                                    Order #
                                    <?= $t['order_ref'] ?>
                                </a>
                            <?php else: ?>
                                <?= htmlspecialchars($t['note']) ?>
                            <?php endif; ?>
                        </td>
                        <td style="text-align:right; font-weight:700;">Rs
                            <?= number_format($t['amount'], 2) ?>
                        </td>
                        <td style="text-align:right;">Rs
                            <?= number_format($t['balance_after'], 2) ?>
                        </td>
                        <td class="muted" style="font-size:12px;">
                            <?= htmlspecialchars($t['creator']) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($transactions)): ?>
                    <tr>
                        <td colspan="6" style="text-align:center; padding:20px;" class="muted">No transactions recorded.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>