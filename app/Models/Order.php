<?php

namespace App\Models;

use App\Core\Database;

class Order
{
    public static function findAllByUser(int $userId, ?string $status = null, ?string $search = null, ?string $dateFrom = null, ?string $dateTo = null, int $page = 1, int $perPage = 999): array
    {
        $db = Database::getInstance();
        $sql = "SELECT o.*, c.no_wa
                FROM orders o
                LEFT JOIN customers c ON o.customer_id = c.id
                WHERE o.user_id = ?";
        $params = [$userId];

        if ($status) {
            $sql .= " AND o.status = ?";
            $params[] = $status;
        }

        if ($search) {
            $sql .= " AND (o.customer_name LIKE ? OR o.catatan LIKE ?)";
            $params[] = "%$search%";
            $params[] = "%$search%";
        }

        if ($dateFrom) {
            $sql .= " AND o.order_date >= ?";
            $params[] = $dateFrom;
        }

        if ($dateTo) {
            $sql .= " AND o.order_date <= ?";
            $params[] = $dateTo;
        }

        $sql .= " ORDER BY o.created_at DESC";
        $sql .= " LIMIT ? OFFSET ?";
        $offset = ($page - 1) * $perPage;
        $params[] = $perPage;
        $params[] = $offset;

        return $db->fetchAll($sql, $params);
    }

    public static function countByUser(int $userId, ?string $status = null, ?string $search = null, ?string $dateFrom = null, ?string $dateTo = null): int
    {
        $db = Database::getInstance();
        $sql = "SELECT COUNT(*) as total
                FROM orders o
                LEFT JOIN customers c ON o.customer_id = c.id
                WHERE o.user_id = ?";
        $params = [$userId];

        if ($status) {
            $sql .= " AND o.status = ?";
            $params[] = $status;
        }

        if ($search) {
            $sql .= " AND (o.customer_name LIKE ? OR o.catatan LIKE ?)";
            $params[] = "%$search%";
            $params[] = "%$search%";
        }

        if ($dateFrom) {
            $sql .= " AND o.order_date >= ?";
            $params[] = $dateFrom;
        }

        if ($dateTo) {
            $sql .= " AND o.order_date <= ?";
            $params[] = $dateTo;
        }

        $result = $db->fetch($sql, $params);
        return (int) ($result['total'] ?? 0);
    }

    public static function findById(int $id): ?array
    {
        $db = Database::getInstance();
        return $db->fetch("SELECT * FROM orders WHERE id = ?", [$id]);
    }

    public static function findWithItems(int $id): ?array
    {
        $db = Database::getInstance();
        $order = $db->fetch(
            "SELECT o.*, c.no_wa
             FROM orders o
             LEFT JOIN customers c ON o.customer_id = c.id
             WHERE o.id = ?",
            [$id]
        );

        if (!$order) return null;

        $order['items'] = $db->fetchAll(
            "SELECT oi.*, m.foto
             FROM order_items oi
             LEFT JOIN menus m ON oi.menu_id = m.id
             WHERE oi.order_id = ?
             ORDER BY oi.id ASC",
            [$id]
        );

        return $order;
    }

    public static function findByCustomer(int $customerId): array
    {
        $db = Database::getInstance();
        return $db->fetchAll(
            "SELECT * FROM orders WHERE customer_id = ? ORDER BY created_at DESC",
            [$customerId]
        );
    }

    public static function create(array $data): int
    {
        $db = Database::getInstance();
        return $db->insert('orders', [
            'user_id'        => $data['user_id'],
            'customer_id'    => $data['customer_id'] ?? null,
            'customer_name'  => $data['customer_name'],
            'total'          => $data['total'],
            'status'         => 'Baru',
            'catatan'        => $data['catatan'] ?? '',
            'payment_method' => $data['payment_method'] ?? null,
            'order_date'     => $data['order_date'] ?? date('Y-m-d'),
            'created_at'     => date('Y-m-d H:i:s'),
            'updated_at'     => date('Y-m-d H:i:s'),
        ]);
    }

    public static function updateStatus(int $id, string $status): int
    {
        $db = Database::getInstance();
        return $db->update('orders', [
            'status'     => $status,
            'updated_at' => date('Y-m-d H:i:s'),
        ], 'id = ?', [$id]);
    }

    public static function delete(int $id): int
    {
        $db = Database::getInstance();
        return $db->delete('orders', 'id = ?', [$id]);
    }

    public static function getStats(int $userId): array
    {
        $db = Database::getInstance();
        $today = date('Y-m-d');

        $stats = [
            'hari_ini'   => 0,
            'diproses'   => 0,
            'selesai'    => 0,
            'penjualan'  => 0,
        ];

        $result = $db->fetch(
            "SELECT COUNT(*) as count, COALESCE(SUM(total), 0) as revenue
             FROM orders WHERE user_id = ? AND order_date = ?",
            [$userId, $today]
        );
        if ($result) {
            $stats['hari_ini'] = (int) $result['count'];
            $stats['penjualan'] = (int) $result['revenue'];
        }

        $result = $db->fetch(
            "SELECT COUNT(*) as count FROM orders WHERE user_id = ? AND status = 'Diproses'",
            [$userId]
        );
        if ($result) {
            $stats['diproses'] = (int) $result['count'];
        }

        $result = $db->fetch(
            "SELECT COUNT(*) as count FROM orders WHERE user_id = ? AND status = 'Selesai' AND order_date = ?",
            [$userId, $today]
        );
        if ($result) {
            $stats['selesai'] = (int) $result['count'];
        }

        return $stats;
    }
}
