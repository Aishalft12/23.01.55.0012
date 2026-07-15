<?php

namespace App\Controllers;

use App\Core\Database;
use App\Core\Session;
use App\Core\View;
use App\Models\Customer;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Laporan;

class DashboardController
{
    public function index(): void
    {
        $userId = Session::get('user_id');
        $db = Database::getInstance();

        $stats = Order::getStats($userId);
        $transaksiTerbaru = Laporan::getTransaksiTerbaru($userId, 5);
        $menuTerlaris = Laporan::getMenuTerlaris($userId, 5);
        $pendapatanBulan = Laporan::getPendapatanHarian($userId, date('Y-m-01'), date('Y-m-d'));

        $tujuhHari = [];
        for ($i = 6; $i >= 0; $i--) {
            $tgl = date('Y-m-d', strtotime("-$i days"));
            $tujuhHari[$tgl] = 0;
        }
        foreach ($pendapatanBulan as $p) {
            if (isset($tujuhHari[$p['tanggal']])) {
                $tujuhHari[$p['tanggal']] = (int) $p['pendapatan'];
            }
        }

        // Additional stats
        $totalMenu = count(Menu::findAllByUser($userId));
        $totalPelanggan = count(Customer::findAllByUser($userId));

        $totalAll = $db->fetch(
            "SELECT COUNT(*) as total FROM orders WHERE user_id = ?",
            [$userId]
        );
        $totalPesanan = (int) ($totalAll['total'] ?? 0);

        $totalRevenue = $db->fetch(
            "SELECT COALESCE(SUM(total), 0) as total FROM orders WHERE user_id = ? AND status = 'Selesai'",
            [$userId]
        );
        $totalRevenueAll = (int) ($totalRevenue['total'] ?? 0);

        // Weekly comparison
        $mingguIni = $db->fetch(
            "SELECT COUNT(*) as count, COALESCE(SUM(total), 0) as revenue FROM orders WHERE user_id = ? AND order_date >= ? AND order_date <= ?",
            [$userId, date('Y-m-d', strtotime('monday this week')), date('Y-m-d')]
        );

        $mingguLalu = $db->fetch(
            "SELECT COUNT(*) as count, COALESCE(SUM(total), 0) as revenue FROM orders WHERE user_id = ? AND order_date >= ? AND order_date <= ?",
            [$userId, date('Y-m-d', strtotime('monday last week')), date('Y-m-d', strtotime('sunday last week'))]
        );

        // Top customers
        $topPelanggan = $db->fetchAll(
            "SELECT customer_name, COUNT(*) as total_order, SUM(total) as total_spent
             FROM orders WHERE user_id = ? AND status = 'Selesai'
             GROUP BY customer_name
             ORDER BY total_spent DESC
             LIMIT 3",
            [$userId]
        );

        View::render('dashboard', [
            'title'            => 'Dashboard',
            'breadcrumbs'      => [
                ['label' => 'Beranda', 'url' => '/dashboard'],
                ['label' => 'Dashboard'],
            ],
            'stats'            => $stats,
            'transaksiTerbaru' => $transaksiTerbaru,
            'menuTerlaris'     => $menuTerlaris,
            'pendapatanBulan'  => $pendapatanBulan,
            'grafikLabel'      => array_keys($tujuhHari),
            'grafikData'       => array_values($tujuhHari),
            'totalMenu'        => $totalMenu,
            'totalPelanggan'   => $totalPelanggan,
            'totalPesanan'     => $totalPesanan,
            'totalRevenueAll'  => $totalRevenueAll,
            'mingguIni'        => (int) ($mingguIni['count'] ?? 0),
            'mingguIniRevenue' => (int) ($mingguIni['revenue'] ?? 0),
            'mingguLalu'       => (int) ($mingguLalu['count'] ?? 0),
            'mingguLaluRevenue'=> (int) ($mingguLalu['revenue'] ?? 0),
            'topPelanggan'     => $topPelanggan,
        ]);
    }
}
