<?php
use App\Core\Auth;
use App\Core\Database;

$message = $message ?? '';
$error = $error ?? '';
?>

<div class="pos-container"
    style="display: grid; grid-template-columns: 1fr 380px; gap: 24px; height: calc(100vh - 140px);">

    <!-- LEFT: MENU AREA -->
    <div class="menu-area" style="overflow-y: auto; padding-right: 10px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <div style="display: flex; gap: 12px; align-items: center;">
                <select id="table-selector" class="pill"
                    style="padding: 8px 16px; font-weight: 700; border: 1px solid var(--border);">
                    <option value="<?= $firstTableId ?>">Select Table</option>
                    <?php foreach ($tableStatus as $ts): ?>
                        <option value="<?= $ts['id'] ?>" <?= $ts['id'] == $firstTableId ? 'selected' : '' ?>>
                            <?= $ts['open_orders'] > 0 ? '🔴 ' : '🟢 ' ?>     <?= htmlspecialchars($ts['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <div class="pill" style="background: var(--accent-soft); color: var(--accent); font-weight: 600;">
                    📍 <?= htmlspecialchars($locations[0]['name'] ?? 'Kitchen') ?>
                </div>
                <div style="position: relative; margin-left: 8px;">
                    <span
                        style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--text-muted); pointer-events: none;">🔍</span>
                    <input type="text" id="menu-search" placeholder="Search menu..." onkeyup="filterMenu()"
                        style="padding: 8px 12px 8px 34px; border-radius: 20px; border: 1px solid var(--border); background: white; font-size: 13px; width: 180px; transition: all 0.2s; outline: none;"
                        onfocus="this.style.width='250px'; this.style.borderColor='var(--accent)';"
                        onblur="this.style.width='180px'; this.style.borderColor='var(--border)';">
                </div>
            </div>
            <div style="display: flex; gap: 8px;">
                <button class="pill active" style="padding: 8px 16px;">All Items</button>
            </div>
        </div>

        <?php if ($message): ?>
            <div class="card"
                style="border-left: 4px solid var(--success); margin-bottom: 20px; background: #f0fdf4; color: #166534; padding: 12px 20px; font-weight: 600;">
                <?= $message ?>
            </div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="card"
                style="border-left: 4px solid var(--danger); margin-bottom: 20px; background: #fef2f2; color: #991b1b; padding: 12px 20px; font-weight: 600;">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <div class="grid grid-3" style="gap: 20px;">
            <?php foreach ($recipes as $r): ?>
                <?php
                $price = $defaultPrices[$r['id']] ?? 0;
                $img = $defaultImages[$r['id']] ?? '/images/dish.jpg';
                $avail = $availability[$r['id']] ?? 0;
                ?>
                <div class="card item-card <?= $avail <= 0 ? 'disabled' : '' ?>"
                    data-name="<?= htmlspecialchars(strtolower($r['name'])) ?>"
                    onclick="<?= $avail > 0 ? "addToCart(" . (int) $r['id'] . ", '" . addslashes($r['name']) . "', " . $price . ")" : "" ?>"
                    style="padding: 0; cursor: pointer; transition: transform 0.2s; position: relative; overflow: hidden; border: 1px solid var(--border); border-radius: 20px;">
                    <img src="<?= $img ?>" style="width: 100%; height: 160px; object-fit: cover;">
                    <div style="padding: 16px;">
                        <div
                            style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 8px;">
                            <span style="font-weight: 700; font-size: 15px;"><?= htmlspecialchars($r['name']) ?></span>
                            <span style="color: var(--accent); font-weight: 800; font-size: 14px;">Rs
                                <?= number_format($price) ?></span>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span class="muted" style="font-size: 12px;">Stock: <strong><?= $avail ?></strong></span>
                            <?php if ($avail > 0): ?>
                                <span style="font-size: 18px;">➕</span>
                            <?php else: ?>
                                <span class="pill"
                                    style="background: #fee2e2; color: #b91c1c; font-size: 10px; padding: 2px 6px;">OUT</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- RIGHT: CART AREA -->
    <div class="card cart-area"
        style="display: flex; flex-direction: column; height: 100%; padding: 0; border-radius: 24px; border: 1px solid var(--border);">
        <div
            style="padding: 24px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
            <h2 style="margin: 0; font-size: 18px; font-weight: 800;">🛒 Current Order</h2>
            <button class="pill" onclick="clearCart()"
                style="background: #fee2e2; color: #b91c1c; border: none; font-size: 11px; cursor: pointer;">Clear</button>
        </div>

        <div id="cart-items" style="flex: 1; overflow-y: auto; padding: 20px;">
            <div class="muted" style="text-align: center; padding: 40px 0;">Your cart is empty</div>
        </div>

        <div
            style="padding: 24px; background: #f8fafc; border-top: 1px solid var(--border); border-radius: 0 0 24px 24px;">
            <div style="display: grid; gap: 12px; margin-bottom: 20px;">
                <div style="display: flex; justify-content: space-between; font-size: 14px;">
                    <span class="muted">Subtotal</span>
                    <span id="cart-subtotal" style="font-weight: 600;">Rs 0.00</span>
                </div>
                <div
                    style="border-top: 1px dashed var(--border); margin: 8px 0; padding-top: 12px; display: flex; justify-content: space-between; font-size: 20px; font-weight: 800;">
                    <span>Total</span>
                    <span id="cart-total" style="color: var(--accent);">Rs 0.00</span>
                </div>
            </div>

            <button id="open-checkout" class="btn"
                style="width: 100%; padding: 18px; font-size: 16px; font-weight: 700; border-radius: 16px; background: linear-gradient(135deg, var(--accent), var(--accent-2)); cursor: pointer;">
                Checkout Now 🏁
            </button>
        </div>
    </div>
</div>

<!-- CHECKOUT MODAL -->
<div id="checkout-modal"
    style="position: fixed; inset: 0; background: rgba(15, 23, 42, 0.8); backdrop-filter: blur(8px); display: none; align-items: center; justify-content: center; z-index: 1000; padding: 20px;">
    <div class="card"
        style="width: 100%; max-width: 900px; padding: 0; border-radius: 32px; overflow: hidden; background: #fff; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);">

        <form id="pos-form" method="post" action="/pos.php">
            <input type="hidden" name="action" value="process_order">
            <input type="hidden" name="location_id" value="<?= $firstLocationId ?>">
            <input type="hidden" name="checkout_mode" id="checkout-mode" value="pay_now">
            <input type="hidden" name="existing_order_id" id="hidden-existing-order-id" value="0">

            <!-- Items for Controller -->
            <div id="hidden-item-inputs" style="display: none;"></div>

            <div style="display: grid; grid-template-columns: 1fr 400px; max-height: 85vh;">
                <!-- Left: Order Summary & Details -->
                <div style="padding: 40px; border-right: 1px solid var(--border); overflow-y: auto;">
                    <h2 style="font-size: 24px; margin: 0 0 32px 0; font-weight: 800;">Complete Transaction</h2>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 32px;">
                        <div class="input-group">
                            <label>Service Mode</label>
                            <select name="service_mode" id="service-mode-select" style="padding: 14px;">
                                <option value="dine-in">🍽️ Dine-In</option>
                                <option value="takeaway">🛍️ Takeaway</option>
                                <option value="delivery">🛵 Delivery</option>
                                <option value="room-service">🛏️ Room Service</option>
                            </select>
                        </div>
                        <div class="input-group">
                            <label>Table Number</label>
                            <select name="table_id" id="modal-table-selector" style="padding: 14px;">
                                <?php foreach ($tableStatus as $ts): ?>
                                    <option value="<?= $ts['id'] ?>" <?= $ts['id'] == $firstTableId ? 'selected' : '' ?>>
                                        <?= $ts['open_orders'] > 0 ? '🔴 ' : '🟢 ' ?>     <?= htmlspecialchars($ts['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 32px;">
                        <div class="input-group" style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                            <div>
                                <label>Tax (%)</label>
                                <input type="number" step="0.01" name="tax_rate" id="tax_rate" value="16"
                                    style="padding: 14px;">
                            </div>
                            <div>
                                <label>Svc (%)</label>
                                <input type="number" step="0.01" name="service_charge_rate" id="service_charge_rate"
                                    value="0" style="padding: 14px;">
                            </div>
                        </div>
                    </div>

                    <div id="customer-info-section"
                        style="background: #f8fafc; padding: 24px; border-radius: 20px; border: 1px solid var(--border); margin-bottom: 32px;">
                        <h3 style="font-size: 16px; margin: 0 0 16px 0; color: var(--accent);">👤 Customer Details</h3>
                        <div style="display: grid; gap: 12px;">
                            <input type="text" name="customer_phone" id="customer-phone" placeholder="Phone lookup..."
                                style="padding: 14px; border: 1px solid var(--border); border-radius: 12px;">
                            <div id="customer-match-info"
                                style="display:none; padding:10px; border-radius:8px; font-size:12px; background:#dcfce7; color:#166534;">

                                <input type="hidden" name="selected_customer_id" id="selected_customer_id_hidden"
                                    value="">
                                <span id="customer-match-text"></span>
                            </div>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                                <input type="text" name="customer_name" id="customer-name" placeholder="Name"
                                    style="padding: 14px; border: 1px solid var(--border); border-radius: 12px;">
                                <input type="email" name="customer_email" id="customer-email" placeholder="Email"
                                    style="padding: 14px; border: 1px solid var(--border); border-radius: 12px;">
                            </div>
                        </div>
                    </div>

                    <div style="border-top: 1px solid var(--border); padding-top: 24px; margin-top: 24px;">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            <div class="input-group">
                                <label>No. of Persons</label>
                                <input type="number" min="1" name="guest_count" id="guest_count" value="1"
                                    style="padding: 14px; width: 100%; border: 1px solid var(--border); border-radius: 12px;"
                                    onchange="checkDynamicSvc()">
                            </div>
                            <div class="input-group">
                                <label>Discount (Rs)</label>
                                <div style="display: flex; gap: 10px;">
                                    <input type="number" step="0.01" min="0" name="discount" id="discount_amount"
                                        value="0"
                                        style="padding: 14px; flex: 1; border: 1px solid var(--border); border-radius: 12px;">
                                    <input type="password" name="manager_pin" placeholder="PIN"
                                        style="padding: 14px; width: 100px; font-size: 12px; border: 1px solid var(--border); border-radius: 12px;">
                                </div>
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            <div class="input-group">
                                <label>Waiter / Server</label>
                                <select name="waiter_id"
                                    style="padding: 14px; border: 1px solid var(--border); border-radius: 12px; width: 100%;">
                                    <option value="">Select Waiter</option>
                                    <?php foreach ($staff as $s): ?>
                                        <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="input-group">
                                <label>Tip (Rs)</label>
                                <input type="number" step="0.01" min="0" name="tip" id="tip_amount" value="0"
                                    style="padding: 14px; width: 100%;">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Settlement -->
                <div style="background: #f8fafc; padding: 40px; display: flex; flex-direction: column;">
                    <h3 style="font-size: 18px; margin: 0 0 24px 0; color: var(--accent);">💳 Payment</h3>

                    <!-- Dynamic Customer Selector for Credit -->
                    <div id="modal-customer-select-div"
                        style="display:none; margin-bottom:16px; background:#eff6ff; padding:12px; border-radius:12px; border:1px solid #bfdbfe;">
                        <label
                            style="display:block; font-size:12px; font-weight:700; color:#1e40af; margin-bottom:8px;">Select
                            Credit Customer</label>
                        <select id="modal_customer_select" style="width:100%; border:1px solid #93c5fd;"
                            onchange="document.getElementById('selected_customer_id_hidden').value = this.value">
                            <option value="">Choose Customer...</option>
                            <?php if (!empty($allCustomers)):
                                foreach ($allCustomers as $c): ?>
                                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?>
                                        (<?= htmlspecialchars($c['phone']) ?>)</option>
                                <?php endforeach; endif; ?>
                        </select>
                    </div>

                    <div style="display: grid; gap: 12px; margin-bottom: 24px;">
                        <?php for ($i = 1; $i <= 3; $i++): ?>
                            <div
                                style="display: flex; gap: 10px; background: #fff; padding: 12px; border-radius: 16px; border: 1px solid var(--border);">
                                <select name="payment_method<?= $i ?>"
                                    style="flex: 1.2; border: none; padding: 0; font-weight: 600;"
                                    onchange="checkCreditSelection()">
                                    <option value="">Method <?= $i ?></option>
                                    <option value="pending">⏳ Pending (Pay Later)</option>
                                    <option value="cash" <?= $i == 1 ? 'selected' : '' ?>>💵 Cash</option>
                                    <option value="card">💳 Card</option>
                                    <option value="room">🛏️ Room</option>
                                    <option value="credit">🤝 Credit (Owe)</option>
                                </select>
                                <input type="number" step="0.01" min="0" name="payment_amount<?= $i ?>" placeholder="0.00"
                                    style="flex: 1; border: none; padding: 0; text-align: right; font-weight: 700;">
                            </div>
                        <?php endfor; ?>
                    </div>

                    <script>
                        function checkCreditSelection() {
                            const selects = document.querySelectorAll('select[name^="payment_method"]');
                            let hasCredit = false;
                            selects.forEach(s => {
                                if (s.value === 'credit') hasCredit = true;
                            });
                            const div = document.getElementById('modal-customer-select-div');
                            if (div) div.style.display = hasCredit ? 'block' : 'none';
                        }
                    </script>

                    <h3 style="font-size: 16px; margin: 24px 0 12px 0; color: var(--accent);">🔗 Folio / Event</h3>
                    <div style="display: grid; gap: 10px; margin-bottom: 32px;">
                        <select name="booking_id" id="booking-selector"
                            style="padding: 14px; border: 1px solid var(--border); border-radius: 12px;">
                            <option value="">Select Checked-in Room</option>
                            <?php foreach ($activeBookings as $b): ?>
                                <option value="<?= (int) $b['id'] ?>"
                                    data-room="<?= htmlspecialchars($b['room_number']) ?>">
                                    Room <?= htmlspecialchars($b['room_number']) ?> -
                                    <?= htmlspecialchars($b['customer_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <input type="hidden" name="room_ref" id="room-ref-hidden">

                        <select name="event_id"
                            style="padding: 14px; border: 1px solid var(--border); border-radius: 12px;">
                            <option value="">Select Event (Optional)</option>
                            <?php foreach ($upcomingEvents as $ev): ?>
                                <option value="<?= (int) $ev['id'] ?>"><?= htmlspecialchars($ev['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div style="flex:1;"></div>

                    <label
                        style="display: flex; gap: 8px; align-items: center; cursor: pointer; font-weight: 600; font-size: 13px; margin-bottom: 24px;">
                        <input type="checkbox" name="print_kot" value="1" checked style="width: 18px; height: 18px;">
                        Print Chef's Receipt (KOT)
                    </label>

                    <div style="display: grid; gap: 12px;">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                            <button class="btn" type="submit"
                                onclick="document.getElementById('checkout-mode').value='pay_now'"
                                style="padding: 18px; font-weight: 800; border-radius: 16px; background: var(--success);">Pay
                                & Complete</button>
                            <button class="btn" type="button" onclick="submitDineIn()"
                                style="padding: 18px; font-weight: 800; border-radius: 16px; background: var(--accent-2);">Dine-In</button>
                        </div>
                        <button class="btn" type="button" onclick="postToRoom()"
                            style="padding: 18px; font-weight: 800; border-radius: 16px; background: #8b5cf6; color: white;">Post
                            to Room Bill</button>
                        <button class="btn" type="button" onclick="payLater()"
                            style="padding: 18px; font-weight: 800; border-radius: 16px; background: #3b82f6; color: white;">Pay
                            Later (Pending)</button>
                        <button class="btn" type="button" onclick="chargeToCredit()"
                            style="padding: 18px; font-weight: 800; border-radius: 16px; background: #6366f1; color: white;">Charge
                            to Credit Account</button>
                        <button id="add-to-existing-btn" class="btn" type="button" onclick="submitAddToExisting()"
                            style="padding: 18px; font-weight: 800; border-radius: 16px; background: #f59e0b; display: none;">Add
                            to Current Order ➕</button>
                        <button id="close-checkout" type="button" class="btn"
                            style="padding: 12px; font-size: 13px; background: transparent; color: var(--text-muted); border: 1px solid var(--border);">Cancel</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    let cart = [];
    const taxRateInput = document.getElementById('tax_rate');
    const svcRateInput = document.getElementById('service_charge_rate');
    const discountInput = document.getElementById('discount_amount');
    const tipInput = document.getElementById('tip_amount');

    function addToCart(rid, name, price) {
        const item = cart.find(i => i.id === rid);
        if (item) {
            item.qty++;
        } else {
            cart.push({ id: rid, name: name, price: price, qty: 1 });
        }
        updateCart();
    }

    function changeQty(rid, delta) {
        const item = cart.find(i => i.id === rid);
        if (item) {
            item.qty += delta;
            if (item.qty <= 0) {
                cart = cart.filter(i => i.id !== rid);
            }
        }
        updateCart();
    }

    function setQty(rid, val) {
        const item = cart.find(i => i.id === rid);
        if (item) {
            let n = parseInt(val);
            if (isNaN(n) || n < 1) n = 1;
            item.qty = n;
        }
        updateCart();
    }

    function clearCart() {
        cart = [];
        updateCart();
    }

    function updateCart() {
        const list = document.getElementById('cart-items');
        const hidden = document.getElementById('hidden-item-inputs');

        if (cart.length === 0) {
            list.innerHTML = '<div class="muted" style="text-align: center; padding: 40px 0;">Your cart is empty</div>';
            hidden.innerHTML = '';
            syncTotals();
            return;
        }

        list.innerHTML = cart.map(i => `
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; padding: 12px; background: #fff; border: 1px solid var(--border); border-radius: 16px; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">
                <div style="flex: 1;">
                    <div style="font-weight: 700; font-size: 14px; color: var(--text);">${i.name}</div>
                    <div class="muted" style="font-size: 12px;">Rs ${i.price.toLocaleString()}</div>
                </div>
                <div style="display: flex; align-items: center; gap: 8px;">
                    <button onclick="changeQty(${i.id}, -1)" style="width:28px; height:28px; border-radius:8px; border:1px solid var(--border); background:#fff; cursor:pointer; font-weight: 800; color: var(--danger); transition: all 0.2s;">-</button>
                    <input type="number" value="${i.qty}" min="1" step="1" 
                        onchange="setQty(${i.id}, this.value)"
                        style="width: 50px; text-align: center; border: 1px solid var(--border); border-radius: 8px; padding: 4px; font-weight: 800; font-size: 13px; color: var(--accent); background: #f8fafc;">
                    <button onclick="changeQty(${i.id}, 1)" style="width:28px; height:28px; border-radius:8px; border:1px solid var(--border); background:#fff; cursor:pointer; font-weight: 800; color: var(--success); transition: all 0.2s;">+</button>
                    <div style="font-weight: 800; min-width: 80px; text-align: right; font-size: 14px; color: var(--text);">Rs ${(i.qty * i.price).toLocaleString()}</div>
                </div>
            </div>
        `).join('');

        hidden.innerHTML = cart.map((i, idx) => `
            <input type="hidden" name="recipe_id[${idx}]" value="${i.id}">
            <input type="hidden" name="qty[${idx}]" value="${i.qty}">
            <input type="hidden" name="price[${idx}]" value="${i.price}">
            <input type="hidden" name="line_discount[${idx}]" value="0">
            <input type="hidden" name="line_note[${idx}]" value="">
        `).join('');

        syncTotals();
    }

    function syncTotals() {
        const subtotal = cart.reduce((sum, i) => sum + (i.qty * i.price), 0);
        const taxRate = parseFloat(taxRateInput.value || 16) / 100;
        const svcRate = parseFloat(svcRateInput.value || 0) / 100;
        const discount = parseFloat(discountInput.value || 0);
        const tip = parseFloat(tipInput.value || 0);

        const tax = subtotal * taxRate;
        const svc = subtotal * svcRate;
        const total = subtotal + tax + svc - discount + tip;

        document.getElementById('cart-subtotal').innerText = 'Rs ' + subtotal.toLocaleString(undefined, { minimumFractionDigits: 2 });
        document.getElementById('cart-total').innerText = 'Rs ' + total.toLocaleString(undefined, { minimumFractionDigits: 2 });

        const mainPayment = document.querySelector('input[name="payment_amount1"]');
        if (mainPayment) mainPayment.value = total.toFixed(2);
    }

    function getLiveTotal() {
        const subtotal = cart.reduce((sum, i) => sum + (i.qty * i.price), 0);
        const taxRate = parseFloat(taxRateInput.value || 16) / 100;
        const svcRate = parseFloat(svcRateInput.value || 0) / 100;
        const discount = parseFloat(discountInput.value || 0);
        const tip = parseFloat(tipInput.value || 0);
        return subtotal + (subtotal * taxRate) + (subtotal * svcRate) - discount + tip;
    }

    // Modal
    const modal = document.getElementById('checkout-modal');
    document.getElementById('open-checkout').addEventListener('click', () => {
        if (cart.length === 0) { alert('Cart is empty'); return; }
        modal.style.display = 'flex';
        syncTotals();
    });
    document.getElementById('close-checkout').addEventListener('click', () => modal.style.display = 'none');

    // Sync 
    [taxRateInput, svcRateInput, discountInput, tipInput].forEach(el => el.addEventListener('input', syncTotals));

    // Table Syncing
    const mainTableSel = document.getElementById('table-selector');
    const modalTableSel = document.getElementById('modal-table-selector');
    const addToExistingBtn = document.getElementById('add-to-existing-btn');
    const hiddenExistingId = document.getElementById('hidden-existing-order-id');

    async function updateTableStatus() {
        const tableId = modalTableSel.value;
        if (tableId > 0) {
            try {
                const response = await fetch(`/api/check-table-status.php?table_id=${tableId}`);
                const data = await response.json();
                if (data.occupied) {
                    addToExistingBtn.style.display = 'block';
                    hiddenExistingId.value = data.order_id;
                } else {
                    addToExistingBtn.style.display = 'none';
                    hiddenExistingId.value = '0';
                }
            } catch (err) {
                console.error('Table status check failed', err);
            }
        }
    }

    if (mainTableSel && modalTableSel) {
        mainTableSel.addEventListener('change', () => {
            modalTableSel.value = mainTableSel.value;
            updateTableStatus();
        });
        modalTableSel.addEventListener('change', () => {
            mainTableSel.value = modalTableSel.value;
            updateTableStatus();
        });
    }

    async function validateTable() {
        const mode = document.getElementById('checkout-mode').value;
        const tableId = modalTableSel ? modalTableSel.value : 0;
        if (mode === 'save_table' && tableId > 0) {
            try {
                const response = await fetch(`/api/check-table-status.php?table_id=${tableId}`);
                const data = await response.json();
                if (data.occupied) {
                    alert("This table already has an active order. Please settle it first or use the 'Active Tables' page.");
                    return false;
                }
            } catch (err) {
                console.error('Table check failed', err);
            }
        }
        return true;
    }

    window.submitDineIn = async function () {
        document.getElementById('checkout-mode').value = 'save_table';
        hiddenExistingId.value = '0'; // force new
        if (await validateTable()) {
            document.getElementById('pos-form').submit();
        }
    };

    window.submitAddToExisting = function () {
        document.getElementById('checkout-mode').value = 'save_table';
        // hiddenExistingId is already set by updateTableStatus
        document.getElementById('pos-form').submit();
    };

    window.postToRoom = async function () {
        if (!bookingSel.value) { alert('Select a room'); return; }
        document.getElementById('checkout-mode').value = 'pay_now';
        document.querySelector('select[name="payment_method1"]').value = 'room';
        document.querySelector('input[name="payment_amount1"]').value = getLiveTotal().toFixed(2);
        if (await validateTable()) {
            document.getElementById('pos-form').submit();
        }
    };

    window.payLater = async function () {
        document.getElementById('checkout-mode').value = 'pay_now';
        document.querySelector('select[name="payment_method1"]').value = 'pending';
        document.querySelector('input[name="payment_amount1"]').value = getLiveTotal().toFixed(2);
        if (await validateTable()) {
            document.getElementById('pos-form').submit();
        }
    };

    window.chargeToCredit = async function () {
        document.getElementById('checkout-mode').value = 'pay_now';
        document.querySelector('select[name="payment_method1"]').value = 'credit';
        document.querySelector('input[name="payment_amount1"]').value = getLiveTotal().toFixed(2);

        // Trigger the change event to show the customer selector if not already visible
        document.querySelector('select[name="payment_method1"]').dispatchEvent(new Event('change'));

        const custId = document.getElementById('selected_customer_id_hidden').value;
        if (!custId) {
            alert('Please select a customer for Credit payment.');
            return;
        }

        if (await validateTable()) {
            // Need to use requestSubmit to trigger the 'submit' listener which handles credit check
            const form = document.getElementById('pos-form');
            if (typeof form.requestSubmit === 'function') {
                form.requestSubmit();
            } else {
                form.dispatchEvent(new Event('submit', { cancelable: true }));
            }
        }
    };

    function checkDynamicSvc() {
        const persons = parseInt(document.getElementById('guest_count').value || 1);
        const svcInput = document.getElementById('service_charge_rate');
        if (persons > 5) {
            svcInput.value = 10;
        } else {
            svcInput.value = 0;
        }
        syncTotals();
    }

    // Customer Lookup
    const phoneInput = document.getElementById('customer-phone');
    if (phoneInput) {
        phoneInput.addEventListener('input', function () {
            if (this.value.length >= 7) {
                fetch(`/api/customer-lookup.php?phone=${encodeURIComponent(this.value)}`)
                    .then(r => r.json())
                    .then(d => {
                        if (d.found) {
                            document.getElementById('customer-match-info').style.display = 'block';
                            document.getElementById('customer-match-text').innerText = 'Returning: ' + d.name;
                            document.getElementById('customer-name').value = d.name;
                            document.getElementById('customer-email').value = d.email || '';
                        }
                    });
            }
        });
    }

    function filterMenu() {
        const query = document.getElementById('menu-search').value.toLowerCase();
        const cards = document.querySelectorAll('.item-card');

        let found = 0;
        cards.forEach(card => {
            const name = card.getAttribute('data-name');
            if (name.includes(query)) {
                card.style.display = 'block';
                found++;
            } else {
                card.style.display = 'none';
            }
        });
    }

    // Room Booking Selector
    const bookingSel = document.getElementById('booking-selector');
    const roomRefHid = document.getElementById('room-ref-hidden');
    if (bookingSel) {
        bookingSel.addEventListener('change', () => {
            roomRefHid.value = bookingSel.options[bookingSel.selectedIndex].getAttribute('data-room') || '';
        });
    }

    // Validate Credit and Submit
    let isSubmitting = false;

    document.getElementById('pos-form').addEventListener('submit', async function (e) {
        if (isSubmitting) return;
        e.preventDefault();

        if (!(await validateTable())) return;

        const mode = document.getElementById('checkout-mode').value;
        if (mode === 'pay_now') {
            const selects = document.querySelectorAll('select[name^="payment_method"]');
            let hasCredit = false;
            let creditAmount = 0;

            selects.forEach((s, idx) => {
                if (s.value === 'credit') {
                    hasCredit = true;
                    const amtInput = document.querySelector(`input[name="payment_amount${idx + 1}"]`);
                    if (amtInput) creditAmount += parseFloat(amtInput.value || 0);
                }
            });

            if (hasCredit) {
                const custId = document.getElementById('selected_customer_id_hidden').value;
                if (!custId) {
                    checkCreditSelection();
                    alert('Please select a customer for Credit payment from the dropdown.');
                    return;
                }

                try {
                    const response = await fetch(`/api/check-credit.php?customer_id=${custId}&amount=${creditAmount}`);
                    const data = await response.json();
                    if (!data.approved) {
                        alert(data.reason || 'Credit transaction rejected.');
                        return;
                    }
                } catch (err) {
                    alert('Error checking credit status.');
                    return;
                }
            }
        }

        // If we reached here, validation passed
        isSubmitting = true;
        this.submit();
    });

    // Initial check for credit selector visibility
    if (typeof checkCreditSelection === 'function') checkCreditSelection();
    updateTableStatus();
</script>