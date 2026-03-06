<?php
require_once __DIR__ . '/../bootstrap.php';
use App\Core\Database;

try {
    $pdo = Database::pdo();
    $users = $pdo->query("SELECT id, name, staff_id FROM users")->fetchAll(PDO::FETCH_ASSOC);
    $staff = $pdo->query("SELECT id, name FROM staff")->fetchAll(PDO::FETCH_ASSOC);

    echo "<h2>Users</h2><pre>";
    print_r($users);
    echo "</pre>";

    echo "<h2>Staff</h2><pre>";
    print_r($staff);
    echo "</pre>";
} catch (Exception $e) {
    echo $e->getMessage();
}
