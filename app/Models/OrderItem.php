<?php

namespace App\Models;

use App\Core\Database;

class OrderItem
{
    public static function findByOrder(int $orderId): array
    {
        $db = Database::getInstance();
        return $db->fetchAll(
            "SELECT oi.*, m.foto
             FROM order_items oi
             LEFT JOIN menus m ON oi.menu_id = m.id
             WHERE oi.order_id = ?
             ORDER BY oi.id ASC",
            [$orderId]
        );
    }

    public static function create(array $data): int
    {
        $db = Database::getInstance();
        return $db->insert('order_items', [
            'order_id'  => $data['order_id'],
            'menu_id'   => $data['menu_id'],
            'nama_menu' => $data['nama_menu'],
            'harga'     => $data['harga'],
            'jumlah'    => $data['jumlah'],
            'subtotal'  => $data['harga'] * $data['jumlah'],
        ]);
    }

    public static function deleteByOrder(int $orderId): int
    {
        $db = Database::getInstance();
        return $db->delete('order_items', 'order_id = ?', [$orderId]);
    }
}
