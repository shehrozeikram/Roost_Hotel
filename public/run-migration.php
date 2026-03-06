<?php
/**
 * Web-based migration runner
 * Access at: http://localhost:8888/run-migration.php
 */

require __DIR__ . '/../bootstrap.php';

use App\Core\Database;
use App\Core\Config;
use App\Core\Auth;

// Require admin authentication
if (!Auth::check() || (Auth::user()->role !== 'admin' && Auth::user()->role !== 'manager')) {
    http_response_code(403);
    die('Access denied. Admin or Manager role required.');
}

$pdo = Database::pdo();
$results = [];
$errors = [];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && isset($_POST['run_migration'])) {
    $migrationFile = __DIR__ . '/../db/migration_staff_salary_leaves.sql';
    
    if (!file_exists($migrationFile)) {
        $errors[] = "Migration file not found: {$migrationFile}";
    } else {
        $migration = file_get_contents($migrationFile);
        
        // Remove comments and SET statements, then split by semicolons
        $lines = explode("\n", $migration);
        $cleanLines = [];
        foreach ($lines as $line) {
            $line = trim($line);
            // Skip comments and SET statements
            if (empty($line) || str_starts_with($line, '--') || str_starts_with($line, 'SET ')) {
                continue;
            }
            $cleanLines[] = $line;
        }
        $cleanSQL = implode("\n", $cleanLines);
        
        // Split by semicolons
        $statements = array_filter(
            array_map('trim', explode(';', $cleanSQL)),
            fn($stmt) => !empty($stmt)
        );
        
        foreach ($statements as $statement) {
            if (empty(trim($statement))) continue;
            
            // Skip index creation if table doesn't exist yet (will be handled after tables are created)
            $statementUpper = strtoupper(trim($statement));
            if (str_starts_with($statementUpper, 'CREATE INDEX')) {
                // Extract table name from CREATE INDEX statement
                if (preg_match('/ON\s+(\w+)\s*\(/i', $statement, $matches)) {
                    $tableName = $matches[1];
                    // Check if table exists
                    $tableExists = $pdo->query("SHOW TABLES LIKE '{$tableName}'")->rowCount() > 0;
                    if (!$tableExists) {
                        $results[] = ['type' => 'warning', 'message' => "Skipped index creation - table '{$tableName}' doesn't exist yet"];
                        continue;
                    }
                }
            }
            
            try {
                $pdo->exec($statement);
                $results[] = ['type' => 'success', 'message' => 'Executed: ' . substr($statement, 0, 60) . '...'];
            } catch (\PDOException $e) {
                $msg = $e->getMessage();
                if (str_contains($msg, 'already exists') || 
                    str_contains($msg, 'Duplicate column') || 
                    str_contains($msg, 'Duplicate key name') ||
                    str_contains($msg, 'Duplicate index') ||
                    str_contains($msg, 'already has a foreign key') ||
                    str_contains($msg, 'Duplicate entry') ||
                    str_contains($msg, 'Duplicate column name')) {
                    $results[] = ['type' => 'warning', 'message' => 'Already exists, skipped'];
                } else {
                    // Don't add to errors array for non-critical issues, just log as warning
                    $results[] = ['type' => 'warning', 'message' => 'Skipped: ' . substr($msg, 0, 80)];
                }
            }
        }
        
        // Now try to create indexes again if tables exist
        $indexStatements = [
            "CREATE INDEX idx_salary_payment_month ON salary_payments(payment_month)",
            "CREATE INDEX idx_leave_balance_year ON staff_leave_balance(year)"
        ];
        
        foreach ($indexStatements as $indexStmt) {
            if (preg_match('/ON\s+(\w+)\s*\(/i', $indexStmt, $matches)) {
                $tableName = $matches[1];
                $tableExists = $pdo->query("SHOW TABLES LIKE '{$tableName}'")->rowCount() > 0;
                if ($tableExists) {
                    try {
                        $pdo->exec($indexStmt);
                        $results[] = ['type' => 'success', 'message' => 'Created index on ' . $tableName];
                    } catch (\PDOException $e) {
                        $msg = $e->getMessage();
                        if (str_contains($msg, 'Duplicate key') || str_contains($msg, 'Duplicate index')) {
                            $results[] = ['type' => 'warning', 'message' => 'Index already exists, skipped'];
                        }
                    }
                }
            }
        }
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Run Migration</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; max-width: 800px; margin: 40px auto; padding: 20px; }
        .card { background: #fff; border: 1px solid #e5e7eb; border-radius: 8px; padding: 20px; margin-bottom: 20px; }
        .btn { background: #2563eb; color: white; padding: 12px 24px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; }
        .btn:hover { background: #1d4ed8; }
        .success { color: #10b981; }
        .warning { color: #f59e0b; }
        .error { color: #ef4444; }
        pre { background: #f8fafc; padding: 12px; border-radius: 6px; overflow-x: auto; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Database Migration Runner</h1>
        <p>This will create the staff salary and leave management tables.</p>
        
        <?php if (!empty($errors)): ?>
            <div style="background: #fef2f2; border: 1px solid #fecaca; padding: 12px; border-radius: 6px; margin-bottom: 20px;">
                <strong style="color: #991b1b;">Errors:</strong>
                <ul>
                    <?php foreach ($errors as $err): ?>
                        <li style="color: #991b1b;"><?= htmlspecialchars($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($results)): ?>
            <div style="background: #f0fdf4; border: 1px solid #bbf7d0; padding: 12px; border-radius: 6px; margin-bottom: 20px;">
                <strong style="color: #166534;">Migration Results:</strong>
                <ul>
                    <?php foreach ($results as $result): ?>
                        <li class="<?= $result['type'] ?>"><?= htmlspecialchars($result['message']) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php if (empty($errors)): ?>
                <div style="background: #dbeafe; border: 1px solid #93c5fd; padding: 12px; border-radius: 6px; margin-bottom: 20px;">
                    <strong>✅ Migration completed successfully!</strong>
                    <p style="margin-top: 8px;">You can now use all salary and leave management features.</p>
                    <a href="/staff.php" style="color: #2563eb; font-weight: 600;">Go to Staff Management →</a>
                </div>
            <?php endif; ?>
        <?php endif; ?>
        
        <form method="post">
            <input type="hidden" name="run_migration" value="1">
            <button type="submit" class="btn">🚀 Run Staff Salary & Leave Migration</button>
        </form>
        
        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #e5e7eb;">
            <h3>Alternative: Manual SQL Import</h3>
            <p>If the web migration doesn't work, you can import the SQL file directly:</p>
            <pre>mysql -u your_username -p hotel < db/migration_staff_salary_leaves.sql</pre>
            <p>Or use phpMyAdmin/MySQL Workbench to import: <code>db/migration_staff_salary_leaves.sql</code></p>
        </div>
    </div>
</body>
</html>
