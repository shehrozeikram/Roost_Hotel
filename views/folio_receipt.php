<?php
$booking = $booking ?? [];
$charges = $charges ?? [];
$payments = $payments ?? [];
$chargesTotal = $chargesTotal ?? 0;
$paymentsTotal = $paymentsTotal ?? 0;
$balance = $balance ?? 0;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Room Bill - #<?= htmlspecialchars($booking['id']) ?></title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 13px;
            color: #000;
            margin: 0;
            padding: 20px;
            background: #f8fafc;
        }

        .receipt-paper {
            width: 320px;
            margin: 0 auto;
            background: #fff;
            padding: 15px 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            border: 1px solid #eee;
            position: relative;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .hotel-name {
            margin: 0;
            font-size: 20px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .hotel-tagline {
            margin: 2px 0;
            font-size: 11px;
            font-weight: bold;
        }

        .hotel-address {
            margin: 4px 0;
            font-size: 10px;
            line-height: 1.2;
            color: #444;
        }

        .divider {
            border-top: 1px dashed #000;
            margin: 15px 0;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            font-size: 13px;
        }

        .info-label {
            font-weight: bold;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        .table th {
            border-bottom: 1px solid #000;
            text-align: left;
            padding: 5px 0;
            font-size: 12px;
            text-transform: uppercase;
        }

        .table td {
            padding: 5px 0;
            vertical-align: top;
            font-size: 13px;
        }

        .amount {
            text-align: right;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 12px;
        }

        .total-section {
            margin-top: 15px;
            padding-top: 8px;
            border-top: 1px solid #000;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 6px;
        }

        .grand-total {
            font-size: 18px;
            font-weight: 900;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 2px double #000;
        }

        .customer-copy-label {
            display: none;
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            border: 1px solid #000;
            padding: 4px;
            margin-top: 20px;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            body {
                background: #fff;
                padding: 0;
                margin: 0;
            }

            .receipt-paper {
                width: 100%;
                max-width: 100%;
                box-shadow: none;
                border: none;
                padding: 10mm;
            }

            .customer-copy-label {
                display: block;
            }
        }
    </style>
</head>

<body>

    <div class="no-print" style="text-align: center; margin-bottom: 20px;">
        <button onclick="window.print()"
            style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; background: #2563eb; color: #fff; border: none; padding: 12px 20px; border-radius: 10px; cursor: pointer; font-weight: 600; font-size: 14px;">🖨️
            Print Full Room Bill</button>
    </div>

    <div class="receipt-paper">
        <div class="header">
            <h1 class="hotel-name">ROOST HOTEL</h1>
            <p class="hotel-tagline">Maza Zindagi Ka</p>
            <p class="hotel-address">
                Banipsari, Bagh, AJ&K<br>
                Tel: +92-5822-123456
            </p>
        </div>

        <div class="divider"></div>

        <div class="header">
            <h2 style="margin: 0; font-size: 16px; font-weight: 800;">DETAILED ROOM BILL</h2>
        </div>

        <div style="border-top: 1px dashed #000; border-bottom: 1px dashed #000; padding: 8px 0; margin-bottom: 12px;">
            <div class="info-row">
                <span class="info-label">Guest:</span>
                <strong><?= htmlspecialchars($booking['guest_name']) ?></strong>
            </div>
            <div class="info-row">
                <span class="info-label">Room:</span>
                <span><?= htmlspecialchars($booking['room']) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Check-in:</span>
                <span><?= date('d-M-Y', strtotime($booking['check_in'])) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Check-out:</span>
                <span><?= date('d-M-Y', strtotime($booking['check_out'])) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Reference:</span>
                <strong>#BK-<?= htmlspecialchars($booking['id']) ?></strong>
            </div>
        </div>

        <h3 style="margin: 0; font-size: 12px; font-weight: 800; text-transform: uppercase;">Charges / Services</h3>
        <table class="table" style="margin-bottom: 15px;">
            <thead>
                <tr>
                    <th>Description</th>
                    <th class="amount" style="width: 80px;">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($charges as $c): ?>
                    <tr>
                        <td>
                            <div style="font-weight: 700;"><?= htmlspecialchars($c['note']) ?></div>
                            <?php if ($c['room_ref']): ?><small style="color: #666;">(Ref:
                                    <?= htmlspecialchars($c['room_ref']) ?>)</small><?php endif; ?>
                        </td>
                        <td class="amount">Rs <?= number_format($c['amount'], 0) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h3 style="margin: 0; font-size: 12px; font-weight: 800; text-transform: uppercase;">Payments Received</h3>
        <table class="table" style="margin-bottom: 15px; border-top: 1px solid #000;">
            <thead>
                <tr>
                    <th>Method / Date</th>
                    <th class="amount" style="width: 80px;">Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($payments as $p): ?>
                    <tr>
                        <td>
                            <div style="font-weight: 700;"><?= ucfirst(htmlspecialchars($p['method'])) ?></div>
                            <small style="color: #666;"><?= date('d-M H:i', strtotime($p['created_at'])) ?></small>
                        </td>
                        <td class="amount">Rs <?= number_format($p['amount'], 0) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="total-section">
            <div class="total-row">
                <span>Total Charges</span>
                <span>Rs <?= number_format($chargesTotal, 2) ?></span>
            </div>
            <div class="total-row">
                <span>Total Paid</span>
                <span>Rs <?= number_format($paymentsTotal, 2) ?></span>
            </div>
            <div class="total-row grand-total" style="<?= $balance > 0 ? 'color: #000;' : 'color: #000;' ?>">
                <span>BALANCE DUE</span>
                <span>Rs <?= number_format($balance, 2) ?></span>
            </div>
        </div>

        <div class="footer">
            <p>Thank you for visiting us!</p>
            <p style="font-size: 10px; margin-top: 10px; color: #666;">
                Registered by: <?= htmlspecialchars(\App\Core\Auth::user()->name) ?><br>
                Software Developed by Sardar Shahroze Ikram
            </p>
            <div class="customer-copy-label">CUSTOMER COPY</div>
        </div>
    </div>

</body>

</html>