<?php

namespace App\Models;

use App\Core\Database;

class User
{
    public static function findByUsername(string $username): ?array
    {
        $db = Database::getInstance();
        return $db->fetch("SELECT * FROM users WHERE username = ?", [$username]);
    }

    public static function findById(int $id): ?array
    {
        $db = Database::getInstance();
        return $db->fetch("SELECT * FROM users WHERE id = ?", [$id]);
    }

    public static function create(array $data): int
    {
        $db = Database::getInstance();
        return $db->insert('users', [
            'username'   => $data['username'],
            'name'       => $data['name'],
            'email'      => $data['email'],
            'password'   => password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => BCRYPT_ROUNDS]),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public static function updateLastLogin(int $id): void
    {
        $db = Database::getInstance();
        $db->update('users', [
            'last_login_at' => date('Y-m-d H:i:s'),
        ], 'id = ?', [$id]);
    }
}
