<?php
/**
 * Comprehensive Migration Runner
 * Access at: http://localhost:8888/migrations.php
 * 
 * This page allows you to run all database migrations for the hotel management system.
 */

require __DIR__ . '/../bootstrap.php';

use App\Core\Database;
use App\Core\Auth;
use PDO;

// Require admin authentication
if (!Auth::check() || (Auth::user()->role !== 'admin' && Auth::user()->role !== 'manager')) {
    http_response_code(403);
    die('Access denied. Admin or Manager role required.');
}

$pdo = Database::pdo();

// Define all available migrations
$migrations = [
    [
        'id' => 'schema',
        'name' => 'Core Schema',
        'description' => 'Base tables: users, roles, inventory, recipes, POS, orders, payments',
        'file' => __DIR__ . '/../db/schema.sql',
        'type' => 'schema'
    ],
    [
        'id' => 'customers',
        'name' => 'Customer Management',
        'description' => 'Customers table and customer tracking for orders',
        'file' => __DIR__ . '/../db/migration_customers.sql',
        'type' => 'migration',
        'check_table' => 'customers',
        'check_column' => ['orders' => 'customer_id']
    ],
    [
        'id' => 'event_catering',
        'name' => 'Event Catering Options',
        'description' => 'Catering options for events and catering menu items',
        'file' => __DIR__ . '/../db/migration_event_catering.sql',
        'type' => 'migration',
        'check_table' => 'event_catering_menu_items',
        'check_column' => ['events' => 'catering_option']
    ],
    [
        'id' => 'staff_salary_leaves',
        'name' => 'Staff Salary & Leave Management',
        'description' => 'Staff salaries, leave types, leave balances, and leave requests',
        'file' => __DIR__ . '/../db/migration_staff_salary_leaves.sql',
        'type' => 'migration',
        'check_table' => 'staff_salaries',
        'check_column' => []
    ],
    [
        'id' => 'expenses',
        'name' => 'Expenses Management',
        'description' => 'Expense categories and expense tracking',
        'file' => __DIR__ . '/../db/migration_expenses.sql',
        'type' => 'migration',
        'check_table' => 'expense_categories',
        'check_column' => []
    ],
    [
        'id' => 'settings',
        'name' => 'System Settings',
        'description' => 'System settings table for dynamic configuration (PINs, business info, etc.)',
        'file' => __DIR__ . '/../db/migration_settings.sql',
        'type' => 'migration',
        'check_table' => 'settings',
        'check_column' => []
    ],
    [
        'id' => 'seed',
        'name' => 'Seed Data',
        'description' => 'Initial data: roles, admin user, units, locations, sample items',
        'file' => __DIR__ . '/../db/seed.sql',
        'type' => 'seed',
        'check_table' => null
    ]
];

// Function to check if a migration has been run
function checkMigrationStatus($pdo, $migration) {
    if ($migration['type'] === 'seed') {
        // For seed data, check if roles table has data
        try {
            $stmt = $pdo->query("SELECT COUNT(*) FROM roles");
            $count = (int)$stmt->fetchColumn();
            return $count > 0;
        } catch (\PDOException $e) {
            return false;
        }
    }
    
    if (isset($migration['check_table'])) {
        try {
            $stmt = $pdo->query("SHOW TABLES LIKE '{$migration['check_table']}'");
            $exists = $stmt->rowCount() > 0;
            
            // Also check for columns if specified
            if ($exists && isset($migration['check_column']) && !empty($migration['check_column'])) {
                foreach ($migration['check_column'] as $table => $column) {
                    try {
                        $stmt = $pdo->query("SHOW COLUMNS FROM `{$table}` LIKE '{$column}'");
                        if ($stmt->rowCount() === 0) {
                            return false;
                        }
                    } catch (\PDOException $e) {
                        return false;
                    }
                }
            }
            
            return $exists;
        } catch (\PDOException $e) {
            return false;
        }
    }
    
    return false;
}

// Check status of all migrations
foreach ($migrations as &$migration) {
    $migration['status'] = checkMigrationStatus($pdo, $migration);
    $migration['file_exists'] = file_exists($migration['file']);
}
unset($migration);

// Function to execute SQL file
function executeMigration($pdo, $file) {
    $results = [];
    $errors = [];
    
    if (!file_exists($file)) {
        $errors[] = "Migration file not found: {$file}";
        return ['results' => $results, 'errors' => $errors];
    }
    
    $sql = file_get_contents($file);
    
    // Remove comments and SET statements, then split by semicolons
    $lines = explode("\n", $sql);
    $cleanLines = [];
    foreach ($lines as $line) {
        $line = trim($line);
        // Skip comments and SET statements (but keep them for execution context)
        if (empty($line) || str_starts_with($line, '--')) {
            continue;
        }
        $cleanLines[] = $line;
    }
    $cleanSQL = implode("\n", $cleanLines);
    
    // Handle SET statements separately
    $setStatements = [];
    $mainStatements = [];
    
    $parts = preg_split('/;\s*(?=\n|$)/', $cleanSQL);
    foreach ($parts as $part) {
        $part = trim($part);
        if (empty($part)) continue;
        
        if (preg_match('/^SET\s+/i', $part)) {
            $setStatements[] = $part;
        } else {
            $mainStatements[] = $part;
        }
    }
    
    // Execute SET statements first
    foreach ($setStatements as $stmt) {
        try {
            $pdo->exec($stmt);
        } catch (\PDOException $e) {
            // SET statements can fail if already set, that's okay
        }
    }
    
    // Execute main statements
    foreach ($mainStatements as $statement) {
        if (empty(trim($statement))) continue;
        
        try {
            $pdo->exec($statement);
            $results[] = [
                'type' => 'success',
                'message' => 'Executed: ' . substr($statement, 0, 80) . (strlen($statement) > 80 ? '...' : '')
            ];
        } catch (\PDOException $e) {
            $msg = $e->getMessage();
            if (str_contains($msg, 'already exists') || 
                str_contains($msg, 'Duplicate column') || 
                str_contains($msg, 'Duplicate key name') ||
                str_contains($msg, 'already has a foreign key') ||
                str_contains($msg, 'Duplicate entry') ||
                str_contains($msg, 'Duplicate column name') ||
                str_contains($msg, 'Duplicate index')) {
                $results[] = [
                    'type' => 'warning',
                    'message' => 'Already exists, skipped: ' . substr($msg, 0, 60)
                ];
            } else {
                $errors[] = $msg;
                $results[] = [
                    'type' => 'error',
                    'message' => 'Error: ' . substr($msg, 0, 100)
                ];
            }
        }
    }
    
    return ['results' => $results, 'errors' => $errors];
}

// Handle migration execution
$executionResults = [];
$executionErrors = [];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'run_single') {
        $migrationId = $_POST['migration_id'] ?? '';
        $migration = null;
        foreach ($migrations as $m) {
            if ($m['id'] === $migrationId) {
                $migration = $m;
                break;
            }
        }
        
        if ($migration && $migration['file_exists']) {
            $pdo->beginTransaction();
            try {
                $result = executeMigration($pdo, $migration['file']);
                $executionResults = $result['results'];
                $executionErrors = $result['errors'];
                
                if (empty($executionErrors)) {
                    $pdo->commit();
                } else {
                    $pdo->rollBack();
                }
            } catch (\Throwable $e) {
                $pdo->rollBack();
                $executionErrors[] = $e->getMessage();
            }
            
            // Refresh migration status
            $migration['status'] = checkMigrationStatus($pdo, $migration);
        } else {
            $executionErrors[] = "Migration not found or file missing.";
        }
    } elseif ($action === 'run_all') {
        $pdo->beginTransaction();
        try {
            $allResults = [];
            $allErrors = [];
            
            foreach ($migrations as $migration) {
                if (!$migration['file_exists']) {
                    $allErrors[] = "File not found: {$migration['name']}";
                    continue;
                }
                
                $result = executeMigration($pdo, $migration['file']);
                $allResults = array_merge($allResults, $result['results']);
                $allErrors = array_merge($allErrors, $result['errors']);
            }
            
            $executionResults = $allResults;
            $executionErrors = $allErrors;
            
            if (empty($executionErrors)) {
                $pdo->commit();
            } else {
                $pdo->rollBack();
            }
        } catch (\Throwable $e) {
            $pdo->rollBack();
            $executionErrors[] = $e->getMessage();
        }
        
        // Refresh all migration statuses
        foreach ($migrations as &$migration) {
            $migration['status'] = checkMigrationStatus($pdo, $migration);
        }
        unset($migration);
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Migrations - Hotel Management System</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: #f3f4f6;
            color: #1f2937;
            line-height: 1.6;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .header h1 {
            font-size: 28px;
            margin-bottom: 8px;
        }
        .header p {
            opacity: 0.9;
            font-size: 14px;
        }
        .card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .migration-item {
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 16px;
            transition: all 0.2s;
        }
        .migration-item:hover {
            border-color: #667eea;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .migration-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 12px;
        }
        .migration-title {
            font-size: 18px;
            font-weight: 600;
            color: #1f2937;
        }
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .status-completed {
            background: #d1fae5;
            color: #065f46;
        }
        .status-pending {
            background: #fee2e2;
            color: #991b1b;
        }
        .migration-description {
            color: #6b7280;
            font-size: 14px;
            margin-bottom: 16px;
        }
        .migration-actions {
            display: flex;
            gap: 12px;
        }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary {
            background: #667eea;
            color: white;
        }
        .btn-primary:hover {
            background: #5568d3;
            transform: translateY(-1px);
        }
        .btn-success {
            background: #10b981;
            color: white;
        }
        .btn-success:hover {
            background: #059669;
        }
        .btn-danger {
            background: #ef4444;
            color: white;
        }
        .btn-danger:hover {
            background: #dc2626;
        }
        .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        .results-section {
            margin-top: 24px;
        }
        .result-item {
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 8px;
            font-size: 13px;
        }
        .result-success {
            background: #d1fae5;
            color: #065f46;
            border-left: 4px solid #10b981;
        }
        .result-warning {
            background: #fef3c7;
            color: #92400e;
            border-left: 4px solid #f59e0b;
        }
        .result-error {
            background: #fee2e2;
            color: #991b1b;
            border-left: 4px solid #ef4444;
        }
        .summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }
        .summary-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
        }
        .summary-card h3 {
            font-size: 32px;
            margin-bottom: 8px;
        }
        .summary-card p {
            opacity: 0.9;
            font-size: 14px;
        }
        .file-info {
            font-size: 12px;
            color: #9ca3af;
            margin-top: 8px;
        }
        .file-exists {
            color: #10b981;
        }
        .file-missing {
            color: #ef4444;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🗄️ Database Migrations</h1>
            <p>Manage and run all database migrations for the Hotel Management System</p>
        </div>

        <div class="summary">
            <div class="summary-card">
                <h3><?= count($migrations) ?></h3>
                <p>Total Migrations</p>
            </div>
            <div class="summary-card">
                <h3><?= count(array_filter($migrations, fn($m) => $m['status'])) ?></h3>
                <p>Completed</p>
            </div>
            <div class="summary-card">
                <h3><?= count(array_filter($migrations, fn($m) => !$m['status'])) ?></h3>
                <p>Pending</p>
            </div>
        </div>

        <?php if (!empty($executionErrors)): ?>
            <div class="card">
                <h2 style="margin-bottom: 16px; color: #ef4444;">❌ Execution Errors</h2>
                <?php foreach ($executionErrors as $error): ?>
                    <div class="result-item result-error">
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($executionResults)): ?>
            <div class="card results-section">
                <h2 style="margin-bottom: 16px;">📊 Execution Results</h2>
                <?php foreach ($executionResults as $result): ?>
                    <div class="result-item result-<?= $result['type'] ?>">
                        <?= htmlspecialchars($result['message']) ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                <h2 style="margin: 0;">Available Migrations</h2>
                <form method="post" style="display: inline-block;" onsubmit="return confirm('Run ALL migrations? This may take a moment.');">
                    <input type="hidden" name="action" value="run_all">
                    <button type="submit" class="btn btn-success">▶️ Run All Migrations</button>
                </form>
            </div>

            <?php foreach ($migrations as $migration): ?>
                <div class="migration-item">
                    <div class="migration-header">
                        <div>
                            <div class="migration-title">
                                <?php if ($migration['type'] === 'schema'): ?>🏗️<?php elseif ($migration['type'] === 'seed'): ?>🌱<?php else: ?>📦<?php endif; ?>
                                <?= htmlspecialchars($migration['name']) ?>
                            </div>
                            <div class="file-info <?= $migration['file_exists'] ? 'file-exists' : 'file-missing' ?>">
                                <?= $migration['file_exists'] ? '✓ File exists' : '✗ File missing' ?>
                            </div>
                        </div>
                        <span class="status-badge status-<?= $migration['status'] ? 'completed' : 'pending' ?>">
                            <?= $migration['status'] ? '✓ Completed' : '⏳ Pending' ?>
                        </span>
                    </div>
                    <div class="migration-description">
                        <?= htmlspecialchars($migration['description']) ?>
                    </div>
                    <div class="migration-actions">
                        <form method="post" style="display: inline-block;" onsubmit="return confirm('Run this migration?');">
                            <input type="hidden" name="action" value="run_single">
                            <input type="hidden" name="migration_id" value="<?= htmlspecialchars($migration['id']) ?>">
                            <button type="submit" class="btn btn-primary" <?= !$migration['file_exists'] ? 'disabled' : '' ?>>
                                ▶️ Run Migration
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="card">
            <h2 style="margin-bottom: 16px;">ℹ️ Instructions</h2>
            <ol style="padding-left: 20px; color: #6b7280;">
                <li style="margin-bottom: 8px;"><strong>Core Schema</strong> should be run first to create base tables</li>
                <li style="margin-bottom: 8px;"><strong>Migrations</strong> can be run in any order, but check dependencies</li>
                <li style="margin-bottom: 8px;"><strong>Seed Data</strong> should be run after schema to populate initial data</li>
                <li style="margin-bottom: 8px;">Migrations are idempotent - safe to run multiple times</li>
                <li style="margin-bottom: 8px;">Check the status badges to see which migrations have been completed</li>
            </ol>
        </div>
    </div>
</body>
</html>
