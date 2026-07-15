<?php

namespace App\Models;

use App\Core\Database;

class Menu
{
    public static function findAllByUser(int $userId, ?string $kategori = null, ?string $search = null, int $page = 1, int $perPage = 999): array
    {
        $db = Database::getInstance();
        $sql = "SELECT * FROM menus WHERE user_id = ?";
        $params = [$userId];

        if ($kategori) {
            $sql .= " AND kategori = ?";
            $params[] = $kategori;
        }

        if ($search) {
            $sql .= " AND (nama LIKE ? OR deskripsi LIKE ?)";
            $params[] = "%$search%";
            $params[] = "%$search%";
        }

        $sql .= " ORDER BY created_at DESC";
        $sql .= " LIMIT ? OFFSET ?";
        $offset = ($page - 1) * $perPage;
        $params[] = $perPage;
        $params[] = $offset;

        return $db->fetchAll($sql, $params);
    }

    public static function countByUser(int $userId, ?string $kategori = null, ?string $search = null): int
    {
        $db = Database::getInstance();
        $sql = "SELECT COUNT(*) as total FROM menus WHERE user_id = ?";
        $params = [$userId];

        if ($kategori) {
            $sql .= " AND kategori = ?";
            $params[] = $kategori;
        }

        if ($search) {
            $sql .= " AND (nama LIKE ? OR deskripsi LIKE ?)";
            $params[] = "%$search%";
            $params[] = "%$search%";
        }

        $result = $db->fetch($sql, $params);
        return (int) ($result['total'] ?? 0);
    }

    public static function findById(int $id): ?array
    {
        $db = Database::getInstance();
        return $db->fetch("SELECT * FROM menus WHERE id = ?", [$id]);
    }

    public static function create(array $data): int
    {
        $db = Database::getInstance();
        $insertData = [
            'user_id'    => $data['user_id'],
            'nama'       => $data['nama'],
            'kategori'   => $data['kategori'],
            'harga'      => $data['harga'],
            'deskripsi'  => $data['deskripsi'] ?? '',
            'foto'       => $data['foto'] ?? null,
            'status'     => $data['status'] ?? 'Tersedia',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        return $db->insert('menus', $insertData);
    }

    public static function update(int $id, array $data): int
    {
        $db = Database::getInstance();
        $updateData = [];
        $allowed = ['nama', 'kategori', 'harga', 'deskripsi', 'foto', 'status'];

        foreach ($allowed as $field) {
            if (array_key_exists($field, $data)) {
                $updateData[$field] = $data[$field];
            }
        }

        if (empty($updateData)) {
            return 0;
        }

        $updateData['updated_at'] = date('Y-m-d H:i:s');

        return $db->update('menus', $updateData, 'id = ?', [$id]);
    }

    public static function delete(int $id): int
    {
        $db = Database::getInstance();
        return $db->delete('menus', 'id = ?', [$id]);
    }

    public static function getKategoriList(int $userId): array
    {
        $db = Database::getInstance();
        $rows = $db->fetchAll("SELECT nama FROM kategori WHERE user_id = ? ORDER BY nama ASC", [$userId]);
        return array_map(fn($r) => $r['nama'], $rows);
    }
}
