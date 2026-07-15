<?php

namespace App\Models;

use App\Core\Database;

class Customer
{
    public static function findAllByUser(int $userId, ?string $search = null, int $page = 1, int $perPage = 999): array
    {
        $db = Database::getInstance();
        $sql = "SELECT * FROM customers WHERE user_id = ?";
        $params = [$userId];

        if ($search) {
            $sql .= " AND (nama LIKE ? OR no_wa LIKE ?)";
            $params[] = "%$search%";
            $params[] = "%$search%";
        }

        $sql .= " ORDER BY nama ASC";
        $sql .= " LIMIT ? OFFSET ?";
        $offset = ($page - 1) * $perPage;
        $params[] = $perPage;
        $params[] = $offset;

        return $db->fetchAll($sql, $params);
    }

    public static function countByUser(int $userId, ?string $search = null): int
    {
        $db = Database::getInstance();
        $sql = "SELECT COUNT(*) as total FROM customers WHERE user_id = ?";
        $params = [$userId];

        if ($search) {
            $sql .= " AND (nama LIKE ? OR no_wa LIKE ?)";
            $params[] = "%$search%";
            $params[] = "%$search%";
        }

        $result = $db->fetch($sql, $params);
        return (int) ($result['total'] ?? 0);
    }

    public static function findById(int $id): ?array
    {
        $db = Database::getInstance();
        return $db->fetch("SELECT * FROM customers WHERE id = ?", [$id]);
    }

    public static function create(array $data): int
    {
        $db = Database::getInstance();
        return $db->insert('customers', [
            'user_id'    => $data['user_id'],
            'nama'       => $data['nama'],
            'no_wa'      => $data['no_wa'] ?? null,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public static function update(int $id, array $data): int
    {
        $db = Database::getInstance();
        $updateData = [];

        if (isset($data['nama'])) $updateData['nama'] = $data['nama'];
        if (array_key_exists('no_wa', $data)) $updateData['no_wa'] = $data['no_wa'];
        $updateData['updated_at'] = date('Y-m-d H:i:s');

        return $db->update('customers', $updateData, 'id = ?', [$id]);
    }
}
