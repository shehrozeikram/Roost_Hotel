<div class="receipt-container no-print">
    <div class="receipt-actions">
        <button class="btn" onclick="window.print()">🖨️ Print</button>
        <button class="btn" style="background: var(--accent-2);"
            onclick="window.document.title='Receipt-<?= $order['id'] ?>'; window.print()">📥 Download PDF</button>
        <a href="/pos.php" class="pill" style="text-decoration: none;">← Back to POS</a>
    </div>
</div>

<?php if ($mode === 'customer' || $mode === 'combined'): ?>
    <div class="receipt-paper">
        <!-- Header -->
        <div class="receipt-header">
            <h1 class="hotel-name">ROOST HOTEL</h1>
            <p class="hotel-tagline">Maza ZIndagi Ka</p>
            <p class="hotel-address">
                Banipsari, Bagh, AJ&K<br>
                Tel: +92-5822-123456
            </p>
        </div>

        <!-- Order Info -->
        <div class="receipt-info">
            <div class="info-row">
                <span>Order #</span>
                <strong><?= (int) $order['id'] ?></strong>
            </div>
            <div class="info-row">
                <span>Date</span>
                <span><?= date('d-M-Y', strtotime($order['created_at'])) ?></span>
            </div>
            <div class="info-row">
                <span>Time</span>
                <span><?= date('H:i', strtotime($order['created_at'])) ?></span>
            </div>
            <div class="info-row">
                <span>Mode / Table</span>
                <span><?= strtoupper(htmlspecialchars($order['service_mode'])) ?> /
                    <?= htmlspecialchars($order['table_name'] ?? 'Counter') ?></span>
            </div>
            <?php if (!empty($order['waiter_name'])): ?>
                <div class="info-row">
                    <span>Waiter</span>
                    <strong><?= htmlspecialchars($order['waiter_name']) ?></strong>
                </div>
            <?php endif; ?>
            <div class="info-row">
                <span>Persons</span>
                <strong><?= (int) ($order['guest_count'] ?? 1) ?></strong>
            </div>
        </div>

        <!-- Items Table -->
        <table class="receipt-table">
            <thead>
                <tr>
                    <th>Item Description</th>
                    <th style="text-align: center;">Qty</th>
                    <th style="text-align: right;">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td>
                            <div class="item-name"><?= htmlspecialchars($item['dish_name']) ?></div>
                            <?php if ($item['line_discount'] > 0): ?>
                                <div class="item-meta">Disc: -Rs <?= number_format($item['line_discount'], 0) ?></div>
                            <?php endif; ?>
                        </td>
                        <td style="text-align: center; vertical-align: top;"><?= number_format($item['qty'], 0) ?></td>
                        <td style="text-align: right; vertical-align: top;">Rs
                            <?= number_format($item['price'] * $item['qty'], 0) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Totals -->
        <div class="receipt-totals">
            <div class="total-row">
                <span>Subtotal</span>
                <span>Rs <?= number_format($order['subtotal'], 2) ?></span>
            </div>
            <?php if ($order['tax'] > 0): ?>
                <div class="total-row">
                    <span>Tax (GST)</span>
                    <span>Rs <?= number_format($order['tax'], 2) ?></span>
                </div>
            <?php endif; ?>
            <?php if ($order['tip_amount'] > 0): ?>
                <div class="total-row" style="color: var(--success); font-weight: 600;">
                    <span>Waiter Tip</span>
                    <span>Rs <?= number_format($order['tip_amount'], 2) ?></span>
                </div>
            <?php endif; ?>
            <div class="total-row grand-total">
                <span>NET TOTAL</span>
                <span>Rs <?= number_format($order['total'], 2) ?></span>
            </div>
        </div>

        <!-- Payment Details -->
        <div class="receipt-payments">
            <div class="info-label">Payment Methods</div>
            <?php foreach ($payments as $p): ?>
                <div class="info-row">
                    <span><?= ucfirst(htmlspecialchars($p['method'])) ?></span>
                    <span>Rs <?= number_format($p['amount'], 2) ?></span>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Footer -->
        <div class="receipt-footer">
            <div class="qr-code">QR</div>
            <p>Thank you for visiting us!</p>
            <p style="font-size: 10px; margin-top: 10px; color: #666;">
                Registered by: <?= htmlspecialchars(\App\Core\Auth::user()->name) ?><br>
                Software Developed by Sardar Shahroze Ikram
            </p>
            <div class="barcode">|| ||| || |||| || |||</div>
            <div class="customer-copy-label">CUSTOMER COPY</div>
        </div>
    </div>
<?php endif; ?>

<?php if ($mode === 'combined'): ?>
    <div class="receipt-separator no-print">✂ SHARED SEPARATOR ✂</div>
    <div class="page-break"></div>
<?php endif; ?>

<?php if ($mode === 'kot' || $mode === 'combined'): ?>
    <div class="receipt-paper kot-ticket">
        <div class="receipt-header">
            <h1 class="hotel-name">KITCHEN ORDER TICKET</h1>
            <p class="hotel-tagline">Order #<?= (int) $order['id'] ?></p>
        </div>

        <div class="receipt-info" style="margin-bottom: 10px; padding: 8px 0;">
            <div class="info-row">
                <span>Table</span>
                <strong><?= htmlspecialchars($order['table_name'] ?? 'Counter') ?></strong>
            </div>
            <div class="info-row">
                <span>Time / ID</span>
                <span><?= date('H:i', strtotime($order['created_at'])) ?> / #<?= (int) $order['id'] ?></span>
            </div>
            <?php if (!empty($order['waiter_name'])): ?>
                <div class="info-row">
                    <span>Waiter</span>
                    <strong><?= htmlspecialchars($order['waiter_name']) ?></strong>
                </div>
            <?php endif; ?>
            <div class="info-row">
                <span>Persons</span>
                <strong><?= (int) ($order['guest_count'] ?? 1) ?></strong>
            </div>
        </div>

        <table class="receipt-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th style="text-align: center;">Qty</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td>
                            <div class="item-name" style="font-size: 16px;"><?= htmlspecialchars($item['dish_name']) ?></div>
                            <?php if (!empty($item['modifiers']) && is_array($item['modifiers'])): ?>
                                <div class="item-meta" style="color: #000; font-weight: 600; margin-top: 4px; font-size: 13px;">
                                    ➕ <?= implode(', ', array_map(fn($m) => htmlspecialchars($m['name']), $item['modifiers'])) ?>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($item['note'])): ?>
                                <div class="item-meta"
                                    style="color: #000; font-weight: bold; background: #eee; padding: 4px; border-radius: 4px; margin-top: 4px;">
                                    ✍ NOTE: <?= htmlspecialchars($item['note']) ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td style="text-align: center; font-size: 18px; font-weight: 900; vertical-align: top;">
                            <?= number_format($item['qty'], 0) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="receipt-footer">
            <p style="font-size: 13px; font-weight: 700; border-top: 1px solid #000; padding-top: 6px; margin-top: 10px;">
                KITCHEN COPY - <?= date('H:i:s') ?>
            </p>
            <p style="font-size: 9px; margin-top: 4px; color: #444;">
                Software Developed by Sardar Shahroze Ikram
            </p>
        </div>
    </div>
<?php endif; ?>

<style>
    /* Container for on-screen buttons */
    .receipt-container {
        max-width: 450px;
        margin: 0 auto 30px auto;
    }

    .receipt-actions {
        display: flex;
        gap: 12px;
        justify-content: center;
        align-items: center;
    }

    /* Realistic Paper Look */
    .receipt-paper {
        width: 320px;
        margin: 0 auto;
        background: #fff;
        padding: 15px 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        font-family: 'Courier New', Courier, monospace;
        color: #000;
        position: relative;
        border: 1px solid #eee;
    }

    .receipt-header {
        text-align: center;
        margin-bottom: 30px;
    }

    .logo {
        display: none;
    }

    .hotel-name {
        font-size: 20px;
        font-weight: 800;
        margin: 0;
    }

    .hotel-tagline {
        font-size: 11px;
        margin: 2px 0;
        font-weight: bold;
    }

    .hotel-address {
        font-size: 10px;
        line-height: 1.2;
        color: #444;
        margin-top: 4px;
    }

    .receipt-info {
        border-top: 1px dashed #000;
        border-bottom: 1px dashed #000;
        padding: 8px 0;
        margin-bottom: 12px;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        margin-bottom: 4px;
    }

    .receipt-table {
        width: 100%;
        margin-bottom: 20px;
    }

    .receipt-table th {
        text-align: left;
        font-size: 12px;
        border-bottom: 1px solid #000;
        padding-bottom: 8px;
        text-transform: uppercase;
    }

    .receipt-table td {
        padding: 5px 0;
        font-size: 13px;
    }

    .item-name {
        font-weight: 700;
    }

    .item-meta {
        font-size: 11px;
        color: #666;
    }

    .receipt-totals {
        margin-bottom: 15px;
        padding-top: 8px;
        border-top: 1px solid #000;
    }

    .total-row {
        display: flex;
        justify-content: space-between;
        font-size: 14px;
        margin-bottom: 6px;
    }

    .grand-total {
        font-size: 20px;
        font-weight: 900;
        margin-top: 10px;
        padding-top: 10px;
        border-top: 2px double #000;
    }

    .receipt-payments {
        background: #f9f9f9;
        padding: 8px;
        border-radius: 4px;
        margin-bottom: 15px;
    }

    .info-label {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        margin-bottom: 8px;
        color: #666;
    }

    .receipt-footer {
        text-align: center;
        font-size: 12px;
    }

    .qr-code {
        width: 60px;
        height: 60px;
        border: 1px solid #eee;
        margin: 0 auto 15px auto;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        color: #ccc;
    }

    .barcode {
        margin-top: 20px;
        font-size: 18px;
        letter-spacing: 2px;
        color: #333;
    }

    /* Print Overrides */
    @media print {

        .no-print,
        aside,
        header {
            display: none !important;
        }

        body {
            background: #fff;
            padding: 0;
            margin: 0;
        }

        main {
            padding: 0 !important;
            margin: 0 !important;
            width: 100% !important;
        }

        .receipt-paper {
            width: 100%;
            max-width: 100%;
            box-shadow: none;
            border: none;
            padding: 10mm;
            margin-bottom: 0;
        }

        .page-break {
            page-break-before: always;
        }

        .customer-copy-label {
            display: block !important;
            margin-top: 20px;
            font-weight: bold;
            border: 1px solid #000;
            padding: 4px;
        }
    }

    .receipt-separator {
        text-align: center;
        border-top: 2px dashed #ccc;
        margin: 40px 0;
        color: #999;
        font-size: 12px;
    }

    .kot-ticket {
        border: 2px solid #000;
    }

    .kot-ticket .receipt-header {
        border-bottom: 2px solid #000;
        padding-bottom: 10px;
    }

    .customer-copy-label {
        display: none;
        text-align: center;
        font-size: 14px;
    }
</style>