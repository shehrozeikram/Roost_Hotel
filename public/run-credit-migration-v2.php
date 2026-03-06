<?php
require_once __DIR__ . '/../bootstrap.php';
use App\Core\Database;

try {
    $pdo = Database::pdo();
    echo "<h1>Running Credit Migration V2...</h1>";

    // DROP to ensure clean state
    $pdo->exec("DROP TABLE IF EXISTS credit_ledger");
    echo "Dropped old table (if existed).<br>";

    // 1. Modify customers table (Idempotent)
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

    // 2. Create table WITHOUT FKs
    $sql = "CREATE TABLE credit_ledger (
        id INT AUTO_INCREMENT PRIMARY KEY,
        customer_id INT NOT NULL,
        order_id BIGINT NULL,
        type ENUM('debit', 'credit') NOT NULL,
        amount DECIMAL(10,2) NOT NULL,
        balance_after DECIMAL(10,2) NOT NULL,
        note VARCHAR(255) NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        created_by INT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci";

    $pdo->exec($sql);
    echo "Created base credit_ledger table.<br>";

    // 3. Add FKs one by one
    try {
        $pdo->exec("ALTER TABLE credit_ledger ADD CONSTRAINT fk_cl_customer FOREIGN KEY (customer_id) REFERENCES customers(id)");
        echo "Added FK customer_id.<br>";
    } catch (PDOException $e) {
        echo "<span style='color:red'>Failed FK customer_id: " . $e->getMessage() . "</span><br>";
    }

    try {
        $pdo->exec("ALTER TABLE credit_ledger ADD CONSTRAINT fk_cl_order FOREIGN KEY (order_id) REFERENCES orders(id)");
        echo "Added FK order_id (SIGNED BIGINT).<br>";
    } catch (PDOException $e) {
        echo "<span style='color:red'>Failed FK order_id (SIGNED): " . $e->getMessage() . "</span><br>";

        // Retry with UNSIGNED
        try {
            echo "Retrying with UNSIGNED BIGINT...<br>";
            $pdo->exec("ALTER TABLE credit_ledger MODIFY order_id BIGINT UNSIGNED NULL");
            $pdo->exec("ALTER TABLE credit_ledger ADD CONSTRAINT fk_cl_order FOREIGN KEY (order_id) REFERENCES orders(id)");
            echo "Added FK order_id (UNSIGNED BIGINT).<br>";
        } catch (PDOException $e2) {
            echo "<span style='color:red'>Failed FK order_id (UNSIGNED): " . $e2->getMessage() . "</span><br>";
        }
    }

    echo "<h2 style='color:green'>Done sequence.</h2>";

} catch (Exception $e) {
    echo "<h2 style='color:red'>Fatal Error: " . $e->getMessage() . "</h2>";
}
