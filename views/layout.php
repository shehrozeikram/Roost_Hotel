<?php
use App\Core\Database;
use App\Core\Auth;

$lowCount = 0;
$expCount = 0;
$poCount = 0;
try {
    $pdo = Database::pdo();
    $lowCount = (int) ($pdo->query("
        SELECT COUNT(*) FROM (
            SELECT i.id
            FROM items i
            LEFT JOIN stock_batches b ON b.item_id = i.id
            GROUP BY i.id, i.min_qty
            HAVING i.min_qty > 0 AND COALESCE(SUM(b.quantity),0) < i.min_qty
        ) x
    ")->fetchColumn() ?: 0);
    $expStmt = $pdo->prepare("
        SELECT COUNT(*) FROM stock_batches
        WHERE expires_at IS NOT NULL
          AND expires_at BETWEEN :t AND DATE_ADD(:t, INTERVAL 7 DAY)
    ");
    $today = date('Y-m-d');
    $expStmt->execute(['t' => $today]);
    $expCount = (int) ($expStmt->fetchColumn() ?: 0);
    $poCount = (int) ($pdo->query("SELECT COUNT(*) FROM purchase_orders WHERE status IN ('draft','ordered')")->fetchColumn() ?: 0);
} catch (\Throwable $e) {
    // fail silently in layout
}
?>
<!DOCTYPE html>
<html lang="en" style="<?= isset($title) && $title === 'Login' ? 'overflow: hidden; height: 100vh;' : '' ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?= isset($title) ? htmlspecialchars($title) : 'Hotel Suite' ?>
    </title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/modern-normalize/modern-normalize.css">
    <style>
        :root {
            --bg: #f8fafc;
            --panel: #ffffff;
            --accent: #2563eb;
            --accent-soft: #dbeafe;
            --accent-2: #7c3aed;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --muted: #64748b;
            --text: #0f172a;
            --border: #e2e8f0;
            --sidebar: #0f172a;
            --sidebar-text: #f1f5f9;
            --sidebar-muted: #94a3b8;
            --radius: 12px;
            --shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            margin: 0;
            padding: 0;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
        }

        a {
            color: var(--accent);
            text-decoration: none;
            transition: all 0.2s;
        }

        a:hover {
            color: var(--accent-2);
        }

        .layout {
            display: grid;
            grid-template-columns: 260px 1fr;
            min-height: 100vh;
        }

        aside {
            background: var(--sidebar);
            color: var(--sidebar-text);
            padding: 24px 16px;
            border-right: 1px solid rgba(255, 255, 255, 0.05);
            position: sticky;
            top: 0;
            height: 100vh;
            box-sizing: border-box;
            overflow-y: auto;
        }

        aside::-webkit-scrollbar {
            width: 4px;
        }

        aside::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 800;
            font-size: 20px;
            margin-bottom: 32px;
            letter-spacing: -0.025em;
            color: #fff;
        }

        .brand-dot {
            width: 12px;
            height: 12px;
            border-radius: 4px;
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            transform: rotate(45deg);
        }

        .nav-section {
            margin-bottom: 24px;
        }

        .nav-link,
        summary {
            color: var(--sidebar-text);
            display: block;
            padding: 12px 14px;
            border-radius: var(--radius);
            font-size: 14px;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.2s;
            margin-bottom: 4px;
            font-weight: 500;
        }

        .nav-link:hover,
        summary:hover {
            background: rgba(255, 255, 255, 0.08);
            transform: translateX(4px);
        }

        details {
            border-radius: var(--radius);
            margin-bottom: 4px;
        }

        details[open] summary {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #fff;
        }

        .sub-links {
            margin: 4px 0 12px 18px;
            padding-left: 12px;
            border-left: 1px solid rgba(255, 255, 255, 0.15);
        }

        .sub-links a {
            display: block;
            padding: 8px 10px;
            color: var(--sidebar-muted);
            font-size: 13px;
            border-radius: 8px;
            transition: all 0.2s;
        }

        .sub-links a:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.05);
            padding-left: 14px;
        }

        main {
            padding: 32px 40px;
            max-width: 1400px;
            margin: 0 auto;
            width: 100%;
            box-sizing: border-box;
        }

        .card {
            background: var(--panel);
            padding: 24px;
            border-radius: var(--radius);
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .card:hover {
            box-shadow: var(--shadow-lg);
        }

        .grid {
            display: grid;
            gap: 24px;
        }

        .grid-2 {
            grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
        }

        .grid-3 {
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        }

        .grid-4 {
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        th,
        td {
            padding: 14px 16px;
            border-bottom: 1px solid var(--border);
            text-align: left;
        }

        th {
            color: var(--muted);
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            background: #fafafa;
        }

        td {
            font-size: 14px;
            color: var(--text);
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover td {
            background: #fcfcfc;
        }

        .pill {
            display: inline-flex;
            align-items: center;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            background: var(--accent-soft);
            color: var(--accent);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: var(--accent);
            color: #fff;
            border: none;
            padding: 12px 20px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.2s;
            box-shadow: 0 4px 14px 0 rgba(37, 99, 235, 0.39);
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.23);
            background: #1d4ed8;
        }

        .btn:active {
            transform: translateY(0);
        }

        .btn-danger {
            background: var(--danger);
            box-shadow: 0 4px 14px 0 rgba(239, 68, 68, 0.39);
        }

        .btn-danger:hover {
            background: #dc2626;
            box-shadow: 0 6px 20px rgba(239, 68, 68, 0.23);
        }

        .input-group {
            margin-bottom: 16px;
        }

        .input-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--muted);
            margin-bottom: 6px;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid var(--border);
            border-radius: 10px;
            font-size: 14px;
            transition: all 0.2s;
            background: #fff;
            box-sizing: border-box;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 4px var(--accent-soft);
        }

        .muted {
            color: var(--muted);
        }

        .badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--danger);
            color: #fff;
            min-width: 20px;
            height: 20px;
            padding: 0 6px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            margin-left: auto;
        }

        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .section-title {
            font-size: 24px;
            font-weight: 800;
            margin: 0;
            letter-spacing: -0.025em;
        }
    </style>
</head>

<?php $isLogin = isset($title) && $title === 'Login'; ?>

<?php if ($isLogin): ?>
    <style>
        .login-layout {
            height: 100vh;
            width: 100vw;
            display: grid;
            place-items: center;
            background: radial-gradient(circle at top right, #1e293b, #0f172a);
            position: relative;
            overflow: hidden;
        }

        .login-layout::before {
            content: '';
            position: absolute;
            width: 150%;
            height: 150%;
            background: radial-gradient(circle at center, var(--accent) 0%, transparent 40%);
            opacity: 0.1;
            top: -25%;
            left: -25%;
            animation: pulse 10s infinite alternate;
            z-index: 0;
        }

        @keyframes pulse {
            0% {
                transform: scale(1) translate(0, 0);
            }

            100% {
                transform: scale(1.1) translate(5%, 5%);
            }
        }
    </style>
<?php endif; ?>

<body
    style="<?= $isLogin ? 'margin: 0; padding: 0; overflow: hidden; height: 100vh; width: 100vw; background: #0f172a; color: white;' : '' ?>">
    <div class="<?= $isLogin ? 'login-layout' : 'layout' ?>">
        <?php if (!$isLogin): ?>
            <aside>
                <div class="brand" style="margin-bottom: 40px; justify-content: center; padding: 10px 0;">
                    <img src="/images/logo.png" alt="Hotel Logo"
                        style="max-width: 180px; height: auto; border-radius: 8px;">
                </div>
                <div class="nav-section">
                    <?php $isHome = $_SERVER['REQUEST_URI'] == '/' || $_SERVER['REQUEST_URI'] == '/index.php' || $_SERVER['REQUEST_URI'] == ''; ?>
                    <a class="nav-link" href="/"
                        style="margin-bottom: 20px; padding: 14px; <?= $isHome ? 'background: linear-gradient(135deg, var(--accent), var(--accent-2)); color: white; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.4);' : 'background: rgba(255,255,255,0.05); color: rgba(255,255,255,0.8); border: 1px solid rgba(255,255,255,0.1);' ?> font-weight: 700; font-size: 15px; display: flex; align-items: center; gap: 10px;">
                        <span
                            style="font-size: 18px; filter: <?= $isHome ? 'none' : 'grayscale(0.5) opacity(0.8)' ?>;">📊</span>
                        Dashboard
                    </a>

                    <!-- 1. POS Operations -->
                    <?php if (Auth::can('pos')): ?>
                        <details <?= str_contains($_SERVER['REQUEST_URI'], 'pos') || str_contains($_SERVER['REQUEST_URI'], 'discount') ? 'open' : '' ?>>
                            <summary>🍽️ Restaurant POS</summary>
                            <div class="sub-links">
                                <a href="/pos.php"
                                    style="<?= str_contains($_SERVER['REQUEST_URI'], 'pos.php') && !str_contains($_SERVER['REQUEST_URI'], 'test') ? 'color:var(--accent); font-weight:600;' : '' ?>">Live
                                    POS</a>
                                <a href="/pos-active.php"
                                    style="<?= str_contains($_SERVER['REQUEST_URI'], 'pos-active.php') ? 'color:var(--accent); font-weight:600;' : '' ?>">Active
                                    Dine-In</a>
                                <a href="/customers.php"
                                    style="<?= str_contains($_SERVER['REQUEST_URI'], 'customers.php') ? 'color:var(--accent); font-weight:600;' : '' ?>">Customer
                                    Management</a>
                                <a href="/discounts.php"
                                    style="<?= str_contains($_SERVER['REQUEST_URI'], 'discounts.php') ? 'color:var(--accent); font-weight:600;' : '' ?>">Discounts
                                    / Voids</a>
                            </div>
                        </details>
                    <?php endif; ?>

                    <!-- 2. Front Desk -->
                    <?php if (Auth::can('rooms')): ?>
                        <details <?= str_contains($_SERVER['REQUEST_URI'], 'rooms') || str_contains($_SERVER['REQUEST_URI'], 'folio') ? 'open' : '' ?>>
                            <summary>🔑 Hotel Room</summary>
                            <div class="sub-links">
                                <a href="/rooms.php"
                                    style="<?= str_contains($_SERVER['REQUEST_URI'], 'rooms.php') ? 'color:var(--accent); font-weight:600;' : '' ?>">Rooms
                                    & Bookings</a>
                                <a href="/rooms-calendar.php"
                                    style="<?= str_contains($_SERVER['REQUEST_URI'], 'rooms-calendar.php') ? 'color:var(--accent); font-weight:600;' : '' ?>">Room
                                    Calendar</a>
                            </div>
                        </details>
                    <?php endif; ?>

                    <!-- 3. Events -->
                    <?php if (Auth::can('events')): ?>
                        <details <?= str_contains($_SERVER['REQUEST_URI'], 'events') ? 'open' : '' ?>>
                            <summary>🎪 Halls & Events</summary>
                            <div class="sub-links">
                                <a href="/events.php"
                                    style="<?= str_contains($_SERVER['REQUEST_URI'], 'events.php') && !str_contains($_SERVER['REQUEST_URI'], 'calendar') ? 'color:var(--accent); font-weight:600;' : '' ?>">Event
                                    Booking</a>
                                <a href="/events-calendar.php"
                                    style="<?= str_contains($_SERVER['REQUEST_URI'], 'events-calendar.php') ? 'color:var(--accent); font-weight:600;' : '' ?>">Event
                                    Calendar</a>
                            </div>
                        </details>
                    <?php endif; ?>

                    <!-- 4. Kitchen -->
                    <?php if (Auth::can('kitchen')): ?>
                        <details <?= str_contains($_SERVER['REQUEST_URI'], 'kds') || str_contains($_SERVER['REQUEST_URI'], 'prep') || str_contains($_SERVER['REQUEST_URI'], 'production') || str_contains($_SERVER['REQUEST_URI'], 'wastage') ? 'open' : '' ?>>
                            <summary>👨‍🍳 Kitchen Control</summary>
                            <div class="sub-links">
                                <a href="/kds.php"
                                    style="<?= str_contains($_SERVER['REQUEST_URI'], 'kds.php') ? 'color:var(--accent); font-weight:600;' : '' ?>">Kitchen
                                    Display (KDS)</a>
                                <a href="/production.php"
                                    style="<?= str_contains($_SERVER['REQUEST_URI'], 'production.php') ? 'color:var(--accent); font-weight:600;' : '' ?>">Production
                                    Batches</a>
                                <a href="/prep.php"
                                    style="<?= str_contains($_SERVER['REQUEST_URI'], 'prep.php') ? 'color:var(--accent); font-weight:600;' : '' ?>">Prep
                                    Sheets</a>
                                <a href="/wastage.php"
                                    style="<?= str_contains($_SERVER['REQUEST_URI'], 'wastage.php') ? 'color:var(--accent); font-weight:600;' : '' ?>">Wastage
                                    Logging</a>
                                <a href="/wastage-report.php"
                                    style="<?= str_contains($_SERVER['REQUEST_URI'], 'wastage-report.php') ? 'color:var(--accent); font-weight:600;' : '' ?>">Yield
                                    Analysis</a>
                            </div>
                        </details>
                    <?php endif; ?>

                    <!-- 5. Inventory & Buying -->
                    <?php if (Auth::can('inventory')): ?>
                        <details <?= str_contains($_SERVER['REQUEST_URI'], 'inventory') || str_contains($_SERVER['REQUEST_URI'], 'procurement') || str_contains($_SERVER['REQUEST_URI'], 'transfers') ? 'open' : '' ?>>
                            <summary>📦 Stock & Supply</summary>
                            <div class="sub-links">
                                <a href="/inventory.php"
                                    style="<?= str_contains($_SERVER['REQUEST_URI'], 'inventory.php') ? 'color:var(--accent); font-weight:600;' : '' ?>">Stock
                                    Overview</a>
                                <?php if (Auth::can('procurement')): ?>
                                    <a href="/procurement.php"
                                        style="<?= str_contains($_SERVER['REQUEST_URI'], 'procurement.php') ? 'color:var(--accent); font-weight:600;' : '' ?>">
                                        POs & GRNs
                                        <?= $poCount ? "<span class='badge'>$poCount</span>" : "" ?>
                                    </a>
                                <?php endif; ?>
                                <a href="/transfers.php"
                                    style="<?= str_contains($_SERVER['REQUEST_URI'], 'transfers.php') ? 'color:var(--accent); font-weight:600;' : '' ?>">Inter-Stock
                                    Transfer</a>
                                <a href="/inventory.php#alerts"
                                    style="color: <?= ($lowCount || $expCount) ? '#f87171' : '' ?>;">
                                    Stock Alerts
                                    <?= ($lowCount || $expCount) ? "<span class='badge'>" . ($lowCount + $expCount) . "</span>" : "" ?>
                                </a>
                            </div>
                        </details>
                    <?php endif; ?>

                    <!-- 6. Finance & Money -->
                    <?php if (Auth::can('reports') || Auth::can('cash')): ?>
                        <details <?= str_contains($_SERVER['REQUEST_URI'], 'cash') || str_contains($_SERVER['REQUEST_URI'], 'expenses') || str_contains($_SERVER['REQUEST_URI'], 'summary') ? 'open' : '' ?>>
                            <summary>💰 Accounts & Cash</summary>
                            <div class="sub-links">
                                <a href="/cash.php"
                                    style="<?= str_contains($_SERVER['REQUEST_URI'], 'cash.php') && !str_contains($_SERVER['REQUEST_URI'], 'report') ? 'color:var(--accent); font-weight:600;' : '' ?>">Till
                                    / Cash Drawer</a>
                                <a href="/expenses.php"
                                    style="<?= str_contains($_SERVER['REQUEST_URI'], 'expenses.php') ? 'color:var(--accent); font-weight:600;' : '' ?>">Expense
                                    Logging</a>
                                <a href="/reports/summary.php"
                                    style="<?= str_contains($_SERVER['REQUEST_URI'], 'summary.php') ? 'color:var(--accent); font-weight:600;' : '' ?>">P&L
                                    Statement</a>
                                <a href="/credit.php"
                                    style="<?= str_contains($_SERVER['REQUEST_URI'], 'credit.php') ? 'color:var(--accent); font-weight:600;' : '' ?>">Credit
                                    Management</a>
                                <a href="/pending-bills.php"
                                    style="<?= str_contains($_SERVER['REQUEST_URI'], 'pending-bills.php') ? 'color:var(--accent); font-weight:600;' : '' ?>">Pending
                                    Bills</a>
                                <a href="/reports-full-breakdown.php"
                                    style="<?= str_contains($_SERVER['REQUEST_URI'], 'reports-full-breakdown.php') ? 'color:var(--accent); font-weight:600;' : '' ?>">Performance
                                    Breakdown</a>
                            </div>
                        </details>
                    <?php endif; ?>

                    <!-- 7. Administration -->
                    <?php if (Auth::can('staff') || Auth::can('status')): ?>
                        <details <?= str_contains($_SERVER['REQUEST_URI'], 'staff') || str_contains($_SERVER['REQUEST_URI'], 'register') || str_contains($_SERVER['REQUEST_URI'], 'status') || str_contains($_SERVER['REQUEST_URI'], 'manage') ? 'open' : '' ?>>
                            <summary>🏢 Admin & HR</summary>
                            <div class="sub-links">
                                <a href="/staff.php"
                                    style="<?= str_contains($_SERVER['REQUEST_URI'], 'staff.php') ? 'color:var(--accent); font-weight:600;' : '' ?>">Staff
                                    & Attendance</a>
                                <a href="/attendance-register.php"
                                    style="<?= str_contains($_SERVER['REQUEST_URI'], 'attendance-register.php') ? 'color:var(--accent); font-weight:600;' : '' ?>">Attendance
                                    Register</a>
                                <a href="/manage-recipes.php"
                                    style="<?= str_contains($_SERVER['REQUEST_URI'], 'manage-recipes.php') ? 'color:var(--accent); font-weight:600;' : '' ?>">Menu
                                    & Recipe Setup</a>
                                <a href="/manage-items.php"
                                    style="<?= str_contains($_SERVER['REQUEST_URI'], 'manage-items.php') ? 'color:var(--accent); font-weight:600;' : '' ?>">Inventory
                                    Item Setup</a>
                                <a href="/manage-tables.php"
                                    style="<?= str_contains($_SERVER['REQUEST_URI'], 'manage-tables.php') ? 'color:var(--accent); font-weight:600;' : '' ?>">Dining
                                    Tables</a>
                                <a href="/status.php"
                                    style="<?= str_contains($_SERVER['REQUEST_URI'], 'status.php') ? 'color:var(--accent); font-weight:600;' : '' ?>">System
                                    Status</a>
                            </div>
                        </details>
                    <?php endif; ?>
                </div>
                <div class="nav-section"
                    style="margin-top: auto; padding-top: 24px; border-top: 1px solid rgba(255,255,255,0.1);">
                    <?php if (\App\Core\Auth::check()): ?>
                        <div style="padding: 12px 14px; margin-bottom: 12px;">
                            <div style="font-size: 13px; font-weight: 700; color: #fff;">
                                <?= htmlspecialchars(\App\Core\Auth::user()->name) ?>
                            </div>
                            <div class="muted" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em;">
                                <?= htmlspecialchars(\App\Core\Auth::user()->role) ?>
                            </div>
                        </div>
                        <?php if (\App\Core\Auth::user()->role === 'admin'): ?>
                            <a class="nav-link" href="/users.php"
                                style="<?= str_contains($_SERVER['REQUEST_URI'], 'users.php') ? 'background:rgba(255,255,255,0.1); font-weight:600;' : '' ?>">
                                👥 User Management
                            </a>
                        <?php endif; ?>

                        <a class="nav-link" href="/portal.php"
                            style="<?= str_contains($_SERVER['REQUEST_URI'], 'portal.php') ? 'background:rgba(255,255,255,0.1); font-weight:600;' : '' ?>">
                            📅 Attendance and Leaves
                        </a>

                        <a class="nav-link" href="/logout.php" style="color: var(--danger);">🚪 Logout</a>
                    <?php else: ?>
                        <a class="nav-link" href="/login.php">🔑 Login</a>
                    <?php endif; ?>
                </div>
            </aside>
        <?php endif; ?>

        <main
            style="<?= $isLogin ? 'padding: 0; max-width: none; background: transparent; display: flex; align-items: center; justify-content: center; width: 100%; height: 100%; z-index: 1; border: none;' : '' ?>">
            <?= $content ?? '' ?>
        </main>
    </div>
</body>

</html>