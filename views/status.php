<div class="card">
    <h1 style="margin-top:0;">System Status</h1>
    <p>Database connectivity and table counts.</p>
    <?php if (!empty($missing)): ?>
        <div style="color:#b91c1c;margin-bottom:12px;">
            Missing tables: <?= htmlspecialchars(implode(', ', $missing)) ?>
        </div>
    <?php endif; ?>
    <table style="width:100%;border-collapse:collapse;">
        <thead>
            <tr>
                <th style="text-align:left;border-bottom:1px solid #e5e7eb;padding:8px;">Table</th>
                <th style="text-align:right;border-bottom:1px solid #e5e7eb;padding:8px;">Rows</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($counts as $table => $count): ?>
            <tr>
                <td style="padding:8px;border-bottom:1px solid #f3f4f6;"><?= htmlspecialchars($table) ?></td>
                <td style="padding:8px;border-bottom:1px solid #f3f4f6;text-align:right;"><?= (int) $count ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
