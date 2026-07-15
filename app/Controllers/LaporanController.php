<?php

namespace App\Controllers;

use App\Core\Session;
use App\Core\View;
use App\Models\Laporan;
use App\Models\Order;

class LaporanController
{
    public function index(): void
    {
        $userId = Session::get('user_id');

        $filter = $_GET['filter'] ?? 'bulan';
        $dari = $_GET['dari'] ?? date('Y-m-01');
        $sampai = $_GET['sampai'] ?? date('Y-m-d');

        if ($filter === 'hari') {
            $dari = date('Y-m-d');
            $sampai = date('Y-m-d');
        } elseif ($filter === 'minggu') {
            $dari = date('Y-m-d', strtotime('monday this week'));
            $sampai = date('Y-m-d', strtotime('sunday this week'));
        } elseif ($filter === 'bulan') {
            $dari = date('Y-m-01');
            $sampai = date('Y-m-t');
        } elseif ($filter === 'custom' && (!$_GET['dari'] || !$_GET['sampai'])) {
            $dari = date('Y-m-01');
            $sampai = date('Y-m-d');
        }

        $ringkasan = Laporan::getRingkasan($userId);
        $transaksi = Laporan::getTransaksiTerbaru($userId);
        $menuTerlaris = Laporan::getMenuTerlaris($userId);
        $grafik = Laporan::getPendapatanHarian($userId, $dari, $sampai);
        $totalPesananPeriode = Order::findAllByUser($userId, null, null, $dari, $sampai);

        View::render('laporan', [
            'title'       => 'Laporan',
            'breadcrumbs' => [
                ['label' => 'Laporan', 'url' => '/laporan'],
                ['label' => 'Ringkasan'],
            ],
            'ringkasan'         => $ringkasan,
            'transaksi'         => $transaksi,
            'menuTerlaris'      => $menuTerlaris,
            'grafik'            => $grafik,
            'filter'            => $filter,
            'dari'              => $dari,
            'sampai'            => $sampai,
            'totalPesananPeriode' => count($totalPesananPeriode),
        ]);
    }

    public function exportCsv(): void
    {
        $userId = Session::get('user_id');
        $dari = $_GET['dari'] ?? date('Y-m-01');
        $sampai = $_GET['sampai'] ?? date('Y-m-d');
        $status = $_GET['status'] ?? null;

        $orders = \App\Models\Order::findAllByUser($userId, $status, null, $dari, $sampai);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="laporan_' . date('Ymd') . '.csv"');

        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

        fputcsv($output, ['ID', 'Tanggal', 'Pelanggan', 'Total', 'Status'], ';');

        foreach ($orders as $o) {
            fputcsv($output, [
                '#' . $o['id'],
                $o['order_date'],
                $o['customer_name'],
                $o['total'],
                $o['status'],
            ], ';');
        }

        fclose($output);
        exit;
    }

    public function pdf(): void
    {
        $userId = Session::get('user_id');

        $filter = $_GET['filter'] ?? 'bulan';
        $dari = $_GET['dari'] ?? date('Y-m-01');
        $sampai = $_GET['sampai'] ?? date('Y-m-d');

        if ($filter === 'hari') {
            $dari = date('Y-m-d');
            $sampai = date('Y-m-d');
        } elseif ($filter === 'minggu') {
            $dari = date('Y-m-d', strtotime('monday this week'));
            $sampai = date('Y-m-d', strtotime('sunday this week'));
        } elseif ($filter === 'bulan') {
            $dari = date('Y-m-01');
            $sampai = date('Y-m-t');
        }

        $ringkasan = Laporan::getRingkasan($userId);
        $transaksi = Laporan::getTransaksiTerbaru($userId);
        $menuTerlaris = Laporan::getMenuTerlaris($userId);

        $profil = \App\Models\UmkmProfile::findByUser($userId);

        $periodLabel = $filter === 'hari' ? date('d F Y') : ($filter === 'minggu' ? date('d M', strtotime($dari)) . ' - ' . date('d M Y', strtotime($sampai)) : date('F Y'));

        View::setLayout('print');
        View::render('laporan_pdf', [
            'title'       => 'Laporan PDF',
            'ringkasan'   => $ringkasan,
            'transaksi'   => $transaksi,
            'menuTerlaris'=> $menuTerlaris,
            'dari'        => $dari,
            'sampai'      => $sampai,
            'periodLabel' => $periodLabel,
            'profil'      => $profil,
            'user'        => $_SESSION['user_name'] ?? 'Admin',
        ]);
    }

    public function grafikJson(): void
    {
        $userId = Session::get('user_id');
        $dari = $_GET['dari'] ?? date('Y-m-01');
        $sampai = $_GET['sampai'] ?? date('Y-m-d');

        $data = Laporan::getPendapatanHarian($userId, $dari, $sampai);

        header('Content-Type: application/json');
        echo json_encode($data);
    }
}
