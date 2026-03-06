<div class="section-header">
    <h1 class="section-title">Halls & Events</h1>
    <div class="pill">Upcoming: <?= count($events) ?></div>
</div>

<?php if (!empty($message)): ?>
    <div class="card"
        style="border-left:4px solid var(--success); margin-bottom:24px; background:#f0fdf4; color:#166534; font-weight:600;">
        <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="card"
        style="border-left:4px solid var(--danger); margin-bottom:24px; background:#fef2f2; color:#991b1b; font-weight:600;">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<div class="grid grid-2" style="margin-bottom:32px; align-items: stretch;">
    <div class="card">
        <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">🎪 New Event Booking</h2>
        <form method="post" action="/events.php" style="display:grid; gap:16px;">
            <input type="hidden" name="action" value="event">
            <div class="input-group">
                <label>Event Name / Host</label>
                <input name="name" required placeholder="e.g. Wedding of Bilal & Zara">
            </div>
            <div class="grid grid-3">
                <div class="input-group">
                    <label>Date</label>
                    <input type="date" name="event_date" required value="<?= date('Y-m-d', strtotime('+1 week')) ?>">
                </div>
                <div class="input-group">
                    <label>Slot</label>
                    <select name="slot" required>
                        <option value="Morning">Morning</option>
                        <option value="Evening" selected>Evening</option>
                    </select>
                </div>
                <div class="input-group">
                    <label>Hall</label>
                    <select name="hall_id" required>
                        <?php foreach ($halls as $h): ?>
                            <option value="<?= (int) $h['id'] ?>"><?= htmlspecialchars($h['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="grid grid-2">
                <div class="input-group">
                    <label>Total Guests</label>
                    <input type="number" min="0" name="guests" required value="100">
                </div>
                <div class="input-group">
                    <label>Package Name</label>
                    <input name="package" placeholder="e.g. Platinum">
                </div>
            </div>
            <div class="grid grid-3">
                <div class="input-group">
                    <label>Package (Rs)</label>
                    <input type="number" step="0.01" min="0" name="package_price" required value="0">
                </div>
                <div class="input-group">
                    <label>Per-Guest (Rs)</label>
                    <input type="number" step="0.01" min="0" name="per_guest_rate" required value="0">
                </div>
                <div class="input-group">
                    <label>Extra Fee (Rs)</label>
                    <input type="number" step="0.01" min="0" name="extra_guest_fee" value="0">
                </div>
            </div>
            <div class="input-group">
                <label>Estimated Cost (Rs)</label>
                <input type="number" step="0.01" min="0" name="estimated_cost" required value="0">
            </div>
            <div class="input-group">
                <label>Catering Option</label>
                <div style="display:flex; gap:20px; margin-top:8px;">
                    <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                        <input type="radio" name="catering_option" value="not_included" checked
                            id="catering-not-included">
                        <span>1. Catering Not Included</span>
                    </label>
                    <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                        <input type="radio" name="catering_option" value="included" id="catering-included">
                        <span>2. Catering Included</span>
                    </label>
                </div>
            </div>
            <div id="catering-menu-section"
                style="display:none; padding:16px; background:#f0f9ff; border:1px solid #93c5fd; border-radius:8px;">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
                    <h4 style="margin:0; font-size:15px; color:#1e40af;">🍽️ Catering Menu Items</h4>
                    <button type="button" class="btn" id="open-catering-popup"
                        style="background:#3b82f6; padding:8px 16px; font-size:13px;">Select Menu Items</button>
                </div>
                <div id="selected-catering-items" style="font-size:13px; color:#1e40af;">
                    <em>No items selected yet. Click "Select Menu Items" to add items.</em>
                </div>
                <input type="hidden" name="catering_menu_items" id="catering-menu-items-input" value="">
            </div>
            <button class="btn" type="submit" style="background:var(--accent-2);">Book Event Slot</button>
        </form>
    </div>

    <div style="display:grid; gap:24px;">
        <div class="card">
            <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">💵 Record Payment</h2>
            <form method="post" action="/events.php" style="display:grid; gap:16px;">
                <input type="hidden" name="action" value="payment">
                <div class="input-group">
                    <label>Select Event</label>
                    <select name="event_id" required>
                        <option value="">Choose an event</option>
                        <?php foreach ($events as $e):
                            if ($e['status'] == 'booked'): ?>
                                <option value="<?= (int) $e['id'] ?>"><?= htmlspecialchars($e['name']) ?>
                                    (<?= date('M j', strtotime($e['event_date'])) ?>)</option>
                            <?php endif; endforeach; ?>
                    </select>
                </div>
                <div class="grid grid-2">
                    <div class="input-group">
                        <label>Amount (Rs)</label>
                        <input type="number" step="0.01" min="0.01" name="amount" required>
                    </div>
                    <div class="input-group">
                        <label>Method</label>
                        <select name="method" required
                            onchange="document.getElementById('evt-cust-div').style.display = (this.value==='credit' ? 'block' : 'none');">
                            <option value="cash">💵 Cash</option>
                            <option value="card">💳 Card</option>
                            <option value="pending">⏳ Pending (Pay Later)</option>
                            <option value="transfer" selected>🏦 Transfer</option>
                            <option value="credit">🤝 Credit (Owe)</option>
                        </select>
                    </div>
                </div>
                <div class="input-group" id="evt-cust-div" style="display:none;">
                    <label>Select Credit Customer</label>
                    <select name="customer_id" style="width:100%;">
                        <option value="">Select Customer</option>
                        <?php foreach ($allCustomers as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?>
                                (<?= htmlspecialchars($c['phone']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button class="btn" type="submit" style="background:var(--success);">Record Payment</button>
            </form>
        </div>

        <div class="card">
            <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">📋 Tasks & Addons</h2>
            <div class="grid grid-2">
                <details class="card"
                    style="padding:0; background:#f8fafc; border:1px solid var(--border); overflow:hidden;">
                    <summary
                        style="padding:12px 16px; font-size:13px; font-weight:700; cursor:pointer; background:#f1f5f9; color:#334155; border-bottom:1px solid transparent;">
                        Add Addon</summary>
                    <div style="padding:16px; border-top:1px solid var(--border);">
                        <form method="post" action="/events.php" style="display:grid; gap:8px;">
                            <input type="hidden" name="action" value="addon">
                            <input type="number" name="event_id" placeholder="Event ID" required
                                style="font-size:12px; padding:8px; border:1px solid var(--border); border-radius:4px;">
                            <input name="name" placeholder="Addon Name" required
                                style="font-size:12px; padding:8px; border:1px solid var(--border); border-radius:4px;">
                            <input type="number" name="price" placeholder="Price Rs" required
                                style="font-size:12px; padding:8px; border:1px solid var(--border); border-radius:4px;">
                            <button class="btn" type="submit"
                                style="padding:8px; font-size:12px; background:var(--accent);">Add Addon</button>
                        </form>
                    </div>
                </details>
                <details class="card"
                    style="padding:0; background:#f8fafc; border:1px solid var(--border); overflow:hidden;">
                    <summary
                        style="padding:12px 16px; font-size:13px; font-weight:700; cursor:pointer; background:#f1f5f9; color:#334155; border-bottom:1px solid transparent;">
                        Add Cost</summary>
                    <div style="padding:16px; border-top:1px solid var(--border);">
                        <form method="post" action="/events.php" style="display:grid; gap:8px;">
                            <input type="hidden" name="action" value="cost_item">
                            <input type="number" name="event_id" placeholder="Event ID" required
                                style="font-size:12px; padding:8px; border:1px solid var(--border); border-radius:4px;">
                            <input name="name" placeholder="Cost Name" required
                                style="font-size:12px; padding:8px; border:1px solid var(--border); border-radius:4px;">
                            <input type="number" name="cost" placeholder="Amount Rs" required
                                style="font-size:12px; padding:8px; border:1px solid var(--border); border-radius:4px;">
                            <button class="btn" type="submit"
                                style="padding:8px; font-size:12px; background:var(--danger); color:white;">Log Event
                                Cost</button>
                        </form>
                    </div>
                </details>
            </div>
        </div>
    </div>
</div>

<div class="card" style="margin-bottom: 32px;">
    <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">📅 Event Manifest</h2>
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>Event Details</th>
                    <th>Hall/Slot</th>
                    <th style="text-align:right;">Financials</th>
                    <th style="text-align:right;">Balance</th>
                    <th style="text-align:right;">Net Profit</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($events as $e): ?>
                    <tr>
                        <td>
                            <div style="font-weight:700; color:var(--text);">ID #<?= (int) $e['id'] ?>:
                                <?= htmlspecialchars($e['name']) ?>
                            </div>
                            <div class="muted" style="font-size:12px;"><?= date('D, M j, Y', strtotime($e['event_date'])) ?>
                            </div>
                        </td>
                        <td>
                            <span class="pill"
                                style="background:var(--accent-soft); color:var(--accent); font-size:11px;"><?= htmlspecialchars($e['hall_name'] ?? 'Hall') ?></span><br>
                            <small class="muted"><?= htmlspecialchars($e['slot']) ?> • <?= (int) $e['guests'] ?>
                                guests</small>
                        </td>
                        <td style="text-align:right;">
                            <div style="font-size:13px;">Total: Rs <?= number_format($e['total_price'], 0) ?></div>
                            <div style="font-size:11px; color:var(--success);">Paid: Rs
                                <?= number_format($e['payments_total'], 0) ?>
                            </div>
                        </td>
                        <td
                            style="text-align:right; font-weight:700; color:<?= ($e['balance'] <= 0) ? 'var(--success)' : 'var(--danger)' ?>;">
                            Rs <?= number_format($e['balance'], 0) ?>
                        </td>
                        <td
                            style="text-align:right; font-weight:700; color:<?= ($e['profit'] >= 0) ? 'var(--success)' : 'var(--danger)' ?>;">
                            Rs <?= number_format($e['profit'], 0) ?>
                        </td>
                        <td><span class="pill"
                                style="text-transform:uppercase; font-size:10px;"><?= htmlspecialchars($e['status']) ?></span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <h2 style="margin-top:0; font-size: 18px; margin-bottom: 20px;">🥘 Catering & Inventory Sync</h2>
    <form method="post" action="/events.php"
        style="display:grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap:16px; margin-bottom: 20px;">
        <input type="hidden" name="action" value="catering">
        <div class="input-group">
            <label>Select Event</label>
            <select name="event_id" required>
                <option value="">Select event</option>
                <?php foreach ($events as $e):
                    if ($e['status'] === 'booked'): ?>
                        <option value="<?= (int) $e['id'] ?>"><?= htmlspecialchars($e['name']) ?> (ID #<?= (int) $e['id'] ?>)
                        </option>
                    <?php endif; endforeach; ?>
            </select>
        </div>
        <div class="input-group">
            <label>Menu Item</label>
            <select name="recipe_id" required>
                <option value="">Select recipe</option>
                <?php foreach ($recipes as $r): ?>
                    <option value="<?= (int) $r['id'] ?>"><?= htmlspecialchars($r['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="input-group">
            <label>Kitchen Location</label>
            <select name="location_id" required>
                <?php foreach ($locations as $l): ?>
                    <option value="<?= (int) $l['id'] ?>"><?= htmlspecialchars($l['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="input-group">
            <label>Qty (Full Batches)</label>
            <input type="number" step="0.001" min="0.001" name="qty" required value="1">
        </div>
        <div style="display:flex; align-items:flex-end; padding-bottom:16px;">
            <button class="btn" type="submit" style="width:100%;">Deduct Inventory</button>
        </div>
    </form>

    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th>For Event</th>
                    <th style="text-align:right;">Qty</th>
                    <th>Linked POS</th>
                    <th style="text-align:right;">Time</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($catering as $c): ?>
                    <tr>
                        <td style="font-weight:600;"><?= htmlspecialchars($c['recipe_name']) ?></td>
                        <td><?= htmlspecialchars($c['event_name']) ?> <small class="muted">(ID
                                #<?= (int) $c['event_id'] ?>)</small></td>
                        <td style="text-align:right; font-weight:700;"><?= number_format((float) $c['qty'], 1) ?></td>
                        <td><span class="pill" style="font-size:10px;">ORDER #<?= (int) $c['pos_order_id'] ?></span></td>
                        <td class="muted" style="text-align:right; font-size:11px;">
                            <?= date('H:i, M j', strtotime($c['created_at'])) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Catering Menu Items Popup -->
<div id="catering-popup"
    style="display:none; position:fixed; top:0; left:0; right:0; bottom:0; background:rgba(0,0,0,0.5); z-index:10000; overflow-y:auto; padding:20px;">
    <div
        style="max-width:900px; margin:40px auto; background:white; border-radius:12px; padding:24px; box-shadow:0 20px 25px -5px rgba(0,0,0,0.1);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
            <h2 style="margin:0; font-size:20px; color:var(--text);">🍽️ Select Catering Menu Items</h2>
            <button type="button" id="close-catering-popup"
                style="background:none; border:none; font-size:24px; cursor:pointer; color:#6b7280;">&times;</button>
        </div>
        <div style="margin-bottom:16px; padding:12px; background:#f0f9ff; border-radius:8px;">
            <label style="display:block; margin-bottom:8px; font-weight:600; color:#1e40af;">Number of Guests:</label>
            <input type="number" id="catering-guests-count" min="1" value="100"
                style="width:150px; padding:8px; border:1px solid #93c5fd; border-radius:6px;">
            <p style="margin-top:8px; font-size:12px; color:#64748b;">Enter the number of guests to calculate quantities
                per person.</p>
        </div>
        <div style="max-height:500px; overflow-y:auto; border:1px solid #e5e7eb; border-radius:8px; padding:16px;">
            <div id="catering-items-list" style="display:grid; gap:12px;">
                <!-- Items will be loaded here -->
            </div>
        </div>
        <div style="margin-top:24px; display:flex; gap:12px; justify-content:flex-end;">
            <button type="button" id="cancel-catering-popup" class="btn" style="background:#6b7280;">Cancel</button>
            <button type="button" id="save-catering-items" class="btn" style="background:var(--accent);">Save Selected
                Items</button>
        </div>
    </div>
</div>

<script>
    // Catering option toggle
    document.addEventListener('DOMContentLoaded', function () {
        const cateringNotIncluded = document.getElementById('catering-not-included');
        const cateringIncluded = document.getElementById('catering-included');
        const cateringMenuSection = document.getElementById('catering-menu-section');
        const openCateringPopup = document.getElementById('open-catering-popup');
        const cateringPopup = document.getElementById('catering-popup');
        const closeCateringPopup = document.getElementById('close-catering-popup');
        const cancelCateringPopup = document.getElementById('cancel-catering-popup');
        const saveCateringItems = document.getElementById('save-catering-items');
        const cateringItemsList = document.getElementById('catering-items-list');
        const selectedCateringItems = document.getElementById('selected-catering-items');
        const cateringMenuItemsInput = document.getElementById('catering-menu-items-input');
        const cateringGuestsCount = document.getElementById('catering-guests-count');

        let selectedItems = {};
        let allRecipes = <?= json_encode($recipes) ?>;

        // Toggle catering menu section
        function toggleCateringSection() {
            if (cateringIncluded.checked) {
                cateringMenuSection.style.display = 'block';
            } else {
                cateringMenuSection.style.display = 'none';
                selectedItems = {};
                updateSelectedItemsDisplay();
            }
        }

        cateringNotIncluded.addEventListener('change', toggleCateringSection);
        cateringIncluded.addEventListener('change', toggleCateringSection);

        // Load recipes into popup
        function loadRecipesIntoPopup() {
            cateringItemsList.innerHTML = '';
            allRecipes.forEach(recipe => {
                const itemDiv = document.createElement('div');
                itemDiv.style.cssText = 'padding:12px; border:1px solid #e5e7eb; border-radius:6px; display:flex; align-items:center; gap:12px;';

                const checkbox = document.createElement('input');
                checkbox.type = 'checkbox';
                checkbox.value = recipe.id;
                checkbox.id = 'recipe-' + recipe.id;
                checkbox.checked = selectedItems[recipe.id] ? true : false;
                checkbox.addEventListener('change', function () {
                    if (this.checked) {
                        selectedItems[recipe.id] = {
                            id: recipe.id,
                            name: recipe.name,
                            quantity_per_person: 0,
                            total_quantity: 0
                        };
                    } else {
                        delete selectedItems[recipe.id];
                    }
                    updateQuantityInputs();
                });

                const label = document.createElement('label');
                label.htmlFor = 'recipe-' + recipe.id;
                label.style.cssText = 'flex:1; cursor:pointer; font-weight:500;';
                label.textContent = recipe.name;

                const qtyInput = document.createElement('input');
                qtyInput.type = 'number';
                qtyInput.step = '1';
                qtyInput.min = '0';
                qtyInput.placeholder = 'Qty per person';
                qtyInput.style.cssText = 'width:120px; padding:6px; border:1px solid #d1d5db; border-radius:4px;';
                qtyInput.value = selectedItems[recipe.id]?.quantity_per_person || 1;
                qtyInput.dataset.recipeId = recipe.id;
                qtyInput.addEventListener('input', function () {
                    const recipeId = parseInt(this.dataset.recipeId);
                    if (selectedItems[recipeId]) {
                        const qtyPerPerson = parseFloat(this.value) || 0;
                        const guests = parseInt(cateringGuestsCount.value) || 1;
                        selectedItems[recipeId].quantity_per_person = qtyPerPerson;
                        selectedItems[recipeId].total_quantity = qtyPerPerson * guests;
                    }
                });

                itemDiv.appendChild(checkbox);
                itemDiv.appendChild(label);
                itemDiv.appendChild(qtyInput);
                cateringItemsList.appendChild(itemDiv);
            });
            updateQuantityInputs();
        }

        function updateQuantityInputs() {
            const guests = parseInt(cateringGuestsCount.value) || 1;
            Object.keys(selectedItems).forEach(recipeId => {
                const item = selectedItems[recipeId];
                const qtyInput = document.querySelector(`input[data-recipe-id="${recipeId}"]`);
                if (qtyInput && item.quantity_per_person) {
                    item.total_quantity = item.quantity_per_person * guests;
                }
            });
        }

        cateringGuestsCount.addEventListener('input', function () {
            updateQuantityInputs();
            // Also update the display if items are selected
            const itemsArray = Object.values(selectedItems);
            if (itemsArray.length > 0) {
                updateSelectedItemsDisplay();
            }
        });

        // Sync form guests to popup when form guests changes
        const formGuestsInput = document.querySelector('input[name="guests"]');
        if (formGuestsInput) {
            formGuestsInput.addEventListener('input', function () {
                if (cateringGuestsCount && cateringPopup.style.display === 'block') {
                    cateringGuestsCount.value = this.value || 100;
                    updateQuantityInputs();
                }
            });
        }

        // Open popup
        openCateringPopup?.addEventListener('click', function () {
            // Sync guests count from form
            const formGuestsInput = document.querySelector('input[name="guests"]');
            if (formGuestsInput && formGuestsInput.value) {
                cateringGuestsCount.value = formGuestsInput.value;
            }
            loadRecipesIntoPopup();
            cateringPopup.style.display = 'block';
        });

        // Close popup
        function closePopup() {
            cateringPopup.style.display = 'none';
        }

        closeCateringPopup?.addEventListener('click', closePopup);
        cancelCateringPopup?.addEventListener('click', closePopup);
        cateringPopup?.addEventListener('click', function (e) {
            if (e.target === cateringPopup) {
                closePopup();
            }
        });

        // Save selected items
        saveCateringItems?.addEventListener('click', function () {
            const itemsArray = Object.values(selectedItems);
            cateringMenuItemsInput.value = JSON.stringify(itemsArray);
            updateSelectedItemsDisplay();
            closePopup();
        });

        // Update selected items display
        function updateSelectedItemsDisplay() {
            const itemsArray = Object.values(selectedItems);
            if (itemsArray.length === 0) {
                selectedCateringItems.innerHTML = '<em>No items selected yet. Click "Select Menu Items" to add items.</em>';
            } else {
                let html = '<div style="display:grid; gap:8px;">';
                itemsArray.forEach(item => {
                    html += `<div style="padding:8px; background:white; border:1px solid #cbd5e1; border-radius:6px; display:flex; justify-content:space-between; align-items:center;">
                    <span style="font-weight:500;">${item.name}</span>
                    <span style="color:#64748b; font-size:12px;">${item.quantity_per_person} per person × ${cateringGuestsCount.value || 1} guests = ${item.total_quantity.toFixed(2)}</span>
                </div>`;
                });
                html += '</div>';
                selectedCateringItems.innerHTML = html;
            }
        }
    });
</script>