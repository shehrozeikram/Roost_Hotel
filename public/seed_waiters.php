<?php
require_once __DIR__ . '/../bootstrap.php';

use App\Core\Database;

try {
    $pdo = Database::pdo();

    echo "<h1>Localizing Waiter Information...</h1>";

    // 1. Ensure Restaurant/POS department exists
    $pdo->exec("INSERT IGNORE INTO departments (id, name) VALUES (4, 'Restaurant / POS')");
    echo "Department 'Restaurant / POS' ensured.<br>";

    // 2. Add some localized waiters (Common names in Bagh, AJ&K region)
    $waiters = [
        ['name' => 'Hamza Ali', 'role' => 'Waiter', 'dept_id' => 4],
        ['name' => 'Rehan Ahmed', 'role' => 'Waiter', 'dept_id' => 4],
        ['name' => 'Usama Khan', 'role' => 'Waiter', 'dept_id' => 4],
        ['name' => 'Faisal Mehmood', 'role' => 'Waiter', 'dept_id' => 4],
        ['name' => 'Sajid Abbasi', 'role' => 'Waiter', 'dept_id' => 4],
        ['name' => 'Ali Raza', 'role' => 'Waiter', 'dept_id' => 4],
    ];

    $stmt = $pdo->prepare("INSERT INTO staff (name, role, department_id, join_date, base_salary) VALUES (:name, :role, :dept_id, CURDATE(), 15000)");

    foreach ($waiters as $w) {
        $check = $pdo->prepare("SELECT id FROM staff WHERE name = :name AND role = :role");
        $check->execute(['name' => $w['name'], 'role' => $w['role']]);
        if (!$check->fetch()) {
            $stmt->execute($w);
            echo "Added Waiter: " . htmlspecialchars($w['name']) . "<br>";
        } else {
            echo "Skipped existing: " . htmlspecialchars($w['name']) . "<br>";
        }
    }

    echo "<h3 style='color:green'>Success! Localized waiters added.</h3>";

} catch (Exception $e) {
    echo "<h3 style='color:red'>Error: " . $e->getMessage() . "</h3>";
}
