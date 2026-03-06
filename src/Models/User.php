<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class User
{
    public int $id;
    public string $name;
    public string $email;
    public string $password_hash;
    public ?string $role = null;
    public ?int $staff_id = null;

    public static function findById(int $id): ?self
    {
        $stmt = Database::pdo()->prepare('SELECT u.id, u.name, u.email, u.password_hash, u.staff_id, r.name AS role_name FROM users u LEFT JOIN roles r ON r.id = u.role_id WHERE u.id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        $user = new self();
        $user->id = (int) $row['id'];
        $user->name = $row['name'];
        $user->email = $row['email'];
        $user->password_hash = $row['password_hash'];
        $user->role = $row['role_name'] ?? null;
        $user->staff_id = $row['staff_id'] !== null ? (int)$row['staff_id'] : null;

        return $user;
    }

    /**
     * Find by email or username (email column or name column)
     */
    public static function findByIdentifier(string $identifier): ?self
    {
        $stmt = Database::pdo()->prepare('
            SELECT u.id, u.name, u.email, u.password_hash, u.staff_id, r.name AS role_name
            FROM users u
            LEFT JOIN roles r ON r.id = u.role_id
            WHERE u.email = :id OR u.name = :id
            LIMIT 1
        ');
        $stmt->execute(['id' => $identifier]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        $user = new self();
        $user->id = (int) $row['id'];
        $user->name = $row['name'];
        $user->email = $row['email'];
        $user->password_hash = $row['password_hash'];
        $user->role = $row['role_name'] ?? null;
        $user->staff_id = $row['staff_id'] !== null ? (int)$row['staff_id'] : null;

        return $user;
    }

    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }
}
