<?php

namespace App\Core;

use App\Models\User;

class Auth
{
    private static ?User $user = null;

    public static function init(): void
    {
        $userId = $_SESSION['user_id'] ?? null;
        if ($userId) {
            self::$user = User::findById((int) $userId);
        }
    }

    public static function user(): ?User
    {
        return self::$user;
    }

    public static function check(): bool
    {
        return self::$user !== null;
    }

    public static function requireRole(string|array $roles): void
    {
        if (!self::check()) {
            header('Location: /login.php');
            exit;
        }

        $allowed = is_array($roles) ? $roles : [$roles];
        if (!in_array('admin', $allowed) && !in_array(self::$user->role, $allowed) && self::$user->role !== 'admin') {
            http_response_code(403);
            echo 'Forbidden: You do not have permission to access this module.';
            exit;
        }
    }

    /**
     * Check if current user can access a specific module.
     */
    public static function can(string $module): bool
    {
        if (!self::check()) return false;
        if (self::$user->role === 'admin' || self::$user->role === 'manager') return true;

        $permissions = [
            'pos' => ['waiter', 'front_desk', 'chef'],
            'rooms' => ['front_desk'],
            'events' => ['front_desk', 'accountant'],
            'kitchen' => ['chef'],
            'inventory' => ['procurement', 'chef'],
            'procurement' => ['procurement'],
            'reports' => ['accountant'],
            'cash' => ['accountant', 'front_desk'],
            'staff' => ['hr', 'supervisor'],
            'status' => ['admin']
        ];

        $allowedRoles = $permissions[$module] ?? [];
        return in_array(self::$user->role, $allowedRoles);
    }

    public static function attempt(string $email, string $password): bool
    {
        $identifier = trim($email);
        $user = User::findByIdentifier($identifier); // email or username
        if (!$user) {
            return false;
        }

        if (!password_verify($password, $user->password_hash)) {
            return false;
        }

        $_SESSION['user_id'] = $user->id;
        self::$user = $user;
        return true;
    }

    public static function logout(): void
    {
        unset($_SESSION['user_id']);
        self::$user = null;
        session_regenerate_id(true);
    }
}
