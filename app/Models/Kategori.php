<?php

namespace App\Models;

use App\Core\Database;

class Kategori
{
    public static function findAllByUser(int $userId): array
    {
        $db = Database::getInstance();
        return $db->fetchAll(
            "SELECT * FROM kategori WHERE user_id = ? ORDER BY nama ASC",
            [$userId]
        );
    }

    public static function findById(int $id): ?array
    {
        $db = Database::getInstance();
        return $db->fetch("SELECT * FROM kategori WHERE id = ?", [$id]);
    }

    public static function create(int $userId, string $nama): int
    {
        $db = Database::getInstance();
        return $db->insert('kategori', [
            'user_id'    => $userId,
            'nama'       => $nama,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public static function update(int $id, string $nama): int
    {
        $db = Database::getInstance();
        return $db->update('kategori', [
            'nama'       => $nama,
            'updated_at' => date('Y-m-d H:i:s'),
        ], 'id = ?', [$id]);
    }

    public static function delete(int $id): int
    {
        $db = Database::getInstance();
        return $db->delete('kategori', 'id = ?', [$id]);
    }

    public static function countMenus(int $id): int
    {
        $db = Database::getInstance();
        $result = $db->fetch("SELECT COUNT(*) as total FROM menus WHERE kategori = (SELECT nama FROM kategori WHERE id = ?)", [$id]);
        return (int) ($result['total'] ?? 0);
    }
}
