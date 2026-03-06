<div class="card">
    <h1 style="margin-top:0;">POS Test</h1>
    <p class="muted">Create an order, fire a KOT, and deduct stock.</p>
    <?php if (!empty($error)): ?>
        <div style="color:#b91c1c; margin-bottom:12px;"><?= htmlspecialchars($error) ?></div>
    <?php elseif (!empty($message)): ?>
        <div style="color:#065f46; margin-bottom:12px;"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
</div>

<div class="card" style="margin-top:12px;">
    <h2 style="margin-top:0;">Quick Order Cards</h2>
    <div class="grid grid-2">
        <?php foreach ($recipes as $r): ?>
            <form class="card" method="post" action="/pos-test-fire.php" style="background:#f8fafc;">
                <input type="hidden" name="table_id" value="<?= (int)($firstTableId ?? 0) ?>">
                <input type="hidden" name="recipe_id" value="<?= (int)$r['id'] ?>">
                <input type="hidden" name="location_id" value="<?= (int)($firstLocationId ?? 0) ?>">
                <input type="hidden" name="price" value="<?= number_format($defaultPrices[$r['id']] ?? 0, 2, '.', '') ?>">
                <input type="hidden" name="tax_rate" value="0">
                <input type="hidden" name="qty" value="1">
                <input type="hidden" name="payment_method" value="cash">
                <input type="hidden" name="payment_amount" value="<?= number_format($defaultPrices[$r['id']] ?? 0, 2, '.', '') ?>">
                <div style="display:flex; align-items:center; justify-content:space-between;">
                    <div>
                        <div style="font-weight:700;"><?= htmlspecialchars($r['name']) ?></div>
                        <div class="muted">Rs <?= number_format($defaultPrices[$r['id']] ?? 0, 0) ?></div>
                    </div>
                    <button class="btn" type="submit" style="padding:8px 12px;">Order</button>
                </div>
            </form>
        <?php endforeach; ?>
    </div>
</div>

<div class="card" style="margin-top:16px;">
    <h2 style="margin-top:0;">Manual Order</h2>
    <form method="post" action="/pos-test-fire.php" style="display:grid; gap:12px; max-width:420px;">
        <div>
            <label class="muted">Table</label><br>
            <select name="table_id" required style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;">
                <option value="">Select table</option>
                <?php foreach ($tables as $t): ?>
                    <option value="<?= (int)$t['id'] ?>"><?= htmlspecialchars($t['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="muted">Recipe</label><br>
            <select name="recipe_id" required style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;">
                <option value="">Select recipe</option>
                <?php foreach ($recipes as $r): ?>
                    <option value="<?= (int)$r['id'] ?>"><?= htmlspecialchars($r['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="muted">Stock Location</label><br>
            <select name="location_id" required style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;">
                <option value="">Select location</option>
                <?php foreach ($locations as $l): ?>
                    <option value="<?= (int)$l['id'] ?>"><?= htmlspecialchars($l['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div style="display:grid; grid-template-columns: repeat(2, minmax(0,1fr)); gap:10px;">
            <div>
                <label class="muted">Price (Rs)</label><br>
                <input type="number" step="0.01" min="0" name="price" required style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;">
            </div>
            <div>
                <label class="muted">Tax %</label><br>
                <input type="number" step="0.01" min="0" name="tax_rate" value="0" style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;">
            </div>
        </div>
        <div>
            <label class="muted">Quantity</label><br>
            <input type="number" step="0.001" min="0.001" name="qty" required style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;">
        </div>
        <div>
            <label class="muted">Payment Method</label><br>
            <select name="payment_method" required style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;">
                <option value="cash">Cash</option>
                <option value="card">Card</option>
                <option value="room">Room Charge</option>
            </select>
        </div>
        <div style="display:grid; grid-template-columns: repeat(2, minmax(0,1fr)); gap:10px;">
            <div>
                <label class="muted">Payment Amount (Rs)</label><br>
                <input type="number" step="0.01" min="0.01" name="payment_amount" placeholder="Defaults to total" style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;">
            </div>
            <div>
                <label class="muted">Room Ref (if room charge)</label><br>
                <input type="text" name="room_ref" placeholder="Room #" style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;">
            </div>
        </div>
        <div>
            <label class="muted">Booking (if room charge)</label><br>
            <input type="number" min="1" name="booking_id" placeholder="Booking ID" style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;">
        </div>
        <div>
            <button class="btn" type="submit">Fire KOT & Deduct</button>
        </div>
    </form>
</div>
