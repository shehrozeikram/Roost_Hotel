<?php
require_once __DIR__ . '/../bootstrap.php';
use App\Core\Database;

$pdo = Database::pdo();

echo "Starting Credit Sales Migration...\n";

try {
    // 1. Modify customers table
    echo "Modifying customers table...\n";
    $columns = $pdo->query("SHOW COLUMNS FROM customers")->fetchAll(PDO::FETCH_COLUMN);

    if (!in_array('allow_credit', $columns)) {
        $pdo->exec("ALTER TABLE customers ADD COLUMN allow_credit TINYINT(1) DEFAULT 0");
        echo "Added allow_credit column.\n";
    }

    if (!in_array('credit_limit', $columns)) {
        $pdo->exec("ALTER TABLE customers ADD COLUMN credit_limit DECIMAL(10,2) DEFAULT 0.00");
        echo "Added credit_limit column.\n";
    }

    if (!in_array('current_balance', $columns)) {
        $pdo->exec("ALTER TABLE customers ADD COLUMN current_balance DECIMAL(10,2) DEFAULT 0.00");
        echo "Added current_balance column.\n";
    }

    // 2. Create credit_ledger table
    echo "Creating credit_ledger table...\n";
    $pdo->exec("CREATE TABLE IF NOT EXISTS credit_ledger (
        id INT AUTO_INCREMENT PRIMARY KEY,
        customer_id INT NOT NULL,
        order_id INT NULL,
        type ENUM('debit', 'credit') NOT NULL,
        amount DECIMAL(10,2) NOT NULL,
        balance_after DECIMAL(10,2) NOT NULL,
        note VARCHAR(255) NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        created_by INT NULL,
        FOREIGN KEY (customer_id) REFERENCES customers(id),
        FOREIGN KEY (order_id) REFERENCES orders(id)
    )");
    echo "Created credit_ledger table.\n";

    echo "Migration completed successfully!\n";

} catch (PDOException $e) {
    echo "Migration Failed: " . $e->getMessage() . "\n";
    exit(1);
}
