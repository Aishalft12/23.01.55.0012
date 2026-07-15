<?php

namespace App\Models;

use App\Core\Database;

class Laporan
{
    public static function getRingkasan(int $userId): array
    {
        $db = Database::getInstance();

        $totalPesanan = $db->fetch(
            "SELECT COUNT(*) as total FROM orders WHERE user_id = ?",
            [$userId]
        );

        $totalPendapatan = $db->fetch(
            "SELECT COALESCE(SUM(total), 0) as total FROM orders WHERE user_id = ? AND status = 'Selesai'",
            [$userId]
        );

        $totalMenu = $db->fetch(
            "SELECT COUNT(*) as total FROM menus WHERE user_id = ?",
            [$userId]
        );

        $totalPelanggan = $db->fetch(
            "SELECT COUNT(*) as total FROM customers WHERE user_id = ?",
            [$userId]
        );

        $menuTerlaris = $db->fetch(
            "SELECT oi.nama_menu, SUM(oi.jumlah) as total_terjual
             FROM order_items oi
             JOIN orders o ON oi.order_id = o.id
             WHERE o.user_id = ?
             GROUP BY oi.menu_id, oi.nama_menu
             ORDER BY total_terjual DESC
             LIMIT 1",
            [$userId]
        );

        return [
            'total_pesanan'     => (int) ($totalPesanan['total'] ?? 0),
            'total_pendapatan'  => (int) ($totalPendapatan['total'] ?? 0),
            'total_menu'        => (int) ($totalMenu['total'] ?? 0),
            'total_pelanggan'   => (int) ($totalPelanggan['total'] ?? 0),
            'menu_terlaris'     => $menuTerlaris['nama_menu'] ?? '-',
            'terjual'           => (int) ($menuTerlaris['total_terjual'] ?? 0),
        ];
    }

    public static function getTransaksiTerbaru(int $userId, int $limit = 10): array
    {
        $db = Database::getInstance();
        return $db->fetchAll(
            "SELECT o.id, o.customer_name as pelanggan, o.total, o.status, o.payment_method, o.order_date as tanggal
             FROM orders o
             WHERE o.user_id = ?
             ORDER BY o.created_at DESC
             LIMIT ?",
            [$userId, $limit]
        );
    }

    public static function getPendapatanHarian(int $userId, string $dari, string $sampai): array
    {
        $db = Database::getInstance();
        return $db->fetchAll(
            "SELECT o.order_date as tanggal, COUNT(*) as jumlah_pesanan, COALESCE(SUM(o.total), 0) as pendapatan
             FROM orders o
             WHERE o.user_id = ? AND o.order_date >= ? AND o.order_date <= ?
             GROUP BY o.order_date
             ORDER BY o.order_date ASC",
            [$userId, $dari, $sampai]
        );
    }

    public static function getMenuTerlaris(int $userId, int $limit = 5): array
    {
        $db = Database::getInstance();
        return $db->fetchAll(
            "SELECT oi.nama_menu, oi.menu_id, SUM(oi.jumlah) as total_terjual, SUM(oi.subtotal) as total_pendapatan
             FROM order_items oi
             JOIN orders o ON oi.order_id = o.id
             WHERE o.user_id = ? AND o.status = 'Selesai'
             GROUP BY oi.menu_id, oi.nama_menu
             ORDER BY total_terjual DESC
             LIMIT ?",
            [$userId, $limit]
        );
    }
}
