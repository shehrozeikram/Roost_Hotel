<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use PDO;
use RuntimeException;

class UserController extends Controller
{
    public function index(): void
    {
        if (!Auth::check()) {
            $this->redirect('/login.php');
            return;
        }

        if (Auth::user()->role !== 'admin') {
            http_response_code(403);
            echo 'Forbidden: Only Admin can manage users.';
            exit;
        }

        $pdo = Database::pdo();
        $message = null;
        $error = null;

        // Fetch current Manager PIN with fallback
        try {
            $managerPinStmt = $pdo->prepare("SELECT value FROM settings WHERE `key` = 'manager_pin'");
            $managerPinStmt->execute();
            $managerPin = $managerPinStmt->fetchColumn() ?: '1234';
        } catch (\Throwable $e) {
            $managerPin = '1234'; // Fallback if table doesn't exist yet
        }

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $action = $_POST['action'] ?? '';
            try {
                if ($action === 'create') {
                    $name = trim($_POST['name'] ?? '');
                    $email = trim($_POST['email'] ?? '');
                    $password = $_POST['password'] ?? '';
                    $roleId = (int) ($_POST['role_id'] ?? 0);

                    if ($name === '' || $email === '' || $password === '' || $roleId <= 0) {
                        throw new RuntimeException('All fields are required.');
                    }

                    $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
                    $stmt = $pdo->prepare("INSERT INTO users (name, email, password_hash, role_id) VALUES (:n, :e, :h, :r)");
                    $stmt->execute(['n' => $name, 'e' => $email, 'h' => $hash, 'r' => $roleId]);
                    $message = 'User created successfully.';
                } elseif ($action === 'delete') {
                    $userId = (int) ($_POST['user_id'] ?? 0);
                    if ($userId === Auth::user()->id) {
                        throw new RuntimeException('You cannot delete your own account.');
                    }
                    $pdo->prepare("DELETE FROM users WHERE id = :id")->execute(['id' => $userId]);
                    $message = 'User deleted.';
                } elseif ($action === 'update_pin') {
                    $newPin = trim($_POST['manager_pin'] ?? '');
                    if ($newPin === '') {
                        throw new RuntimeException('Manager PIN cannot be empty.');
                    }
                    $stmt = $pdo->prepare("INSERT INTO settings (`key`, `value`) VALUES ('manager_pin', :v) ON DUPLICATE KEY UPDATE `value` = :v");
                    $stmt->execute(['v' => $newPin]);
                    $managerPin = $newPin;
                    $message = 'Manager PIN updated successfully.';
                } elseif ($action === 'update_user') {
                    $userId = (int) ($_POST['user_id'] ?? 0);
                    $name = trim($_POST['name'] ?? '');
                    $email = trim($_POST['email'] ?? '');
                    $roleId = (int) ($_POST['role_id'] ?? 0);
                    $staffId = (int) ($_POST['staff_id'] ?? 0);
                    $password = $_POST['password'] ?? '';

                    if ($userId <= 0 || $name === '' || $email === '' || $roleId <= 0) {
                        throw new RuntimeException('Name, email, and role are required.');
                    }

                    $params = [
                        'n' => $name,
                        'e' => $email,
                        'r' => $roleId,
                        's' => $staffId > 0 ? $staffId : null,
                        'id' => $userId
                    ];

                    $sql = "UPDATE users SET name = :n, email = :e, role_id = :r, staff_id = :s";
                    if ($password !== '') {
                        $sql .= ", password_hash = :h";
                        $params['h'] = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
                    }
                    $sql .= " WHERE id = :id";

                    $pdo->prepare($sql)->execute($params);
                    $message = 'User account updated.';
                }
            } catch (\Throwable $e) {
                $error = $e->getMessage();
            }
        }

        $users = $pdo->query("
            SELECT u.id, u.name, u.email, u.role_id, u.staff_id, r.name AS role_name, u.created_at
            FROM users u
            LEFT JOIN roles r ON r.id = u.role_id
            ORDER BY u.id ASC
        ")->fetchAll(PDO::FETCH_ASSOC);

        $roles = $pdo->query("SELECT id, name FROM roles ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
        $staff = $pdo->query("SELECT id, name FROM staff ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

        $this->view('users', [
            'title' => 'User Management',
            'users' => $users,
            'roles' => $roles,
            'managerPin' => $managerPin,
            'message' => $message,
            'error' => $error,
        ]);
    }
}
