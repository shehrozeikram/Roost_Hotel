<div class="card" style="background: var(--sidebar); color: white; margin-bottom: 20px;">
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h1 style="margin:0;">Kitchen Display (KDS)</h1>
        <form method="get" action="/kds.php">
            <select name="station" onchange="this.form.submit()" style="padding:10px; border-radius:8px; background:var(--panel); color:var(--text); border:1px solid var(--border);">
                <option value="All">All Stations</option>
                <?php foreach ($stations as $s): ?>
                    <option value="<?= htmlspecialchars($s) ?>" <?= $currentStation === $s ? 'selected' : '' ?>><?= htmlspecialchars($s) ?></option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>
    <p class="muted">Live view of pending food items. Mark items as completed as they leave the kitchen.</p>
</div>

<?php if (!empty($message)): ?>
    <div class="card" style="border-left:4px solid #10b981; margin-bottom:12px;"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<div class="grid" style="grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 16px;">
    <?php if (empty($items)): ?>
        <div class="card" style="grid-column: 1 / -1; text-align: center; padding: 40px;">
            <h2 class="muted">No pending items for <?= htmlspecialchars($currentStation) ?> station. Kitchen is clear!</h2>
        </div>
    <?php else: ?>
        <?php foreach ($items as $item): ?>
            <div class="card" style="display: flex; flex-direction: column; justify-content: space-between; border-top: 4px solid var(--accent);">
                <div>
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px;">
                        <div>
                            <span class="pill" style="font-weight: 700; background: #fee2e2; color: #991b1b; border: none;">
                                <?= htmlspecialchars($item['table_name'] ?? 'Catering') ?>
                            </span>
                            <span class="pill" style="background: #e0f2fe; color: #0369a1; border: none; margin-left:4px;">
                                <?= htmlspecialchars($item['station']) ?>
                            </span>
                        </div>
                        <span class="muted" style="font-size: 12px;"><?= date('H:i', strtotime($item['created_at'])) ?></span>
                    </div>
                    
                    <h2 style="margin: 0; font-size: 20px;"><?= number_format($item['qty'], 0) ?>x <?= htmlspecialchars($item['recipe_name']) ?></h2>
                    
                    <?php if (!empty($item['note'])): ?>
                        <div style="margin-top: 10px; padding: 8px; background: #fffbeb; border-radius: 6px; color: #92400e; font-size: 14px; font-weight: 600;">
                            Note: <?= htmlspecialchars($item['note']) ?>
                        </div>
                    <?php endif; ?>
                    
                    <div style="margin-top: 12px; font-size: 13px;" class="muted">
                        Order #<?= (int)$item['order_id'] ?> | <?= ucfirst(htmlspecialchars($item['service_mode'])) ?>
                    </div>
                </div>
                
                <form method="post" action="/kds.php" style="margin-top: 20px;">
                    <input type="hidden" name="item_id" value="<?= (int)$item['id'] ?>">
                    <button class="btn" type="submit" style="width: 100%; justify-content: center; background: #10b981;">Mark Done</button>
                </form>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<script>
// Auto-refresh every 30 seconds
setTimeout(function() {
    window.location.reload();
}, 30000);
</script>
