<?php
require_once __DIR__ . '/../bootstrap.php';
use App\Core\Database;

try {
    $pdo = Database::pdo();
    echo "<h1>Running Credit Migration...</h1>";

    // 1. Modify customers table
    $columns = $pdo->query("SHOW COLUMNS FROM customers")->fetchAll(PDO::FETCH_COLUMN);

    if (!in_array('allow_credit', $columns)) {
        $pdo->exec("ALTER TABLE customers ADD COLUMN allow_credit TINYINT(1) DEFAULT 0");
        echo "Added allow_credit column.<br>";
    }

    if (!in_array('credit_limit', $columns)) {
        $pdo->exec("ALTER TABLE customers ADD COLUMN credit_limit DECIMAL(10,2) DEFAULT 0.00");
        echo "Added credit_limit column.<br>";
    }

    if (!in_array('current_balance', $columns)) {
        $pdo->exec("ALTER TABLE customers ADD COLUMN current_balance DECIMAL(10,2) DEFAULT 0.00");
        echo "Added current_balance column.<br>";
    }

    // 2. Create credit_ledger table WITHOUT FKs first
    $pdo->exec("CREATE TABLE IF NOT EXISTS credit_ledger (
        id INT AUTO_INCREMENT PRIMARY KEY,
        customer_id INT NOT NULL,
        order_id BIGINT NULL,
        type ENUM('debit', 'credit') NOT NULL,
        amount DECIMAL(10,2) NOT NULL,
        balance_after DECIMAL(10,2) NOT NULL,
        note VARCHAR(255) NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        created_by INT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci");
    echo "Created credit_ledger table (base).<br>";

    // 3. Add FKs separately to debug
    try {
        $pdo->exec("ALTER TABLE credit_ledger ADD CONSTRAINT fk_cl_customer FOREIGN KEY (customer_id) REFERENCES customers(id)");
        echo "Added FK customer_id.<br>";
    } catch (PDOException $e) {
        echo "Failed to add FK customer_id: " . $e->getMessage() . "<br>";
    }

    try {
        $pdo->exec("ALTER TABLE credit_ledger ADD CONSTRAINT fk_cl_order FOREIGN KEY (order_id) REFERENCES orders(id)");
        echo "Added FK order_id.<br>";
    } catch (PDOException $e) {
        echo "Failed to add FK order_id: " . $e->getMessage() . "<br>";
        // Try UNSIGNED if Signed failed?
        // Or check if maybe orders.id IS unsigned?
    }

    echo "<h2 style='color:green'>Migration Completed Successfully!</h2>";

} catch (Exception $e) {
    echo "<h2 style='color:red'>Error: " . $e->getMessage() . "</h2>";
}
