<?php

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Paginator;
use App\Core\Session;
use App\Core\Validator;
use App\Core\View;
use App\Models\Customer;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;

class PesananController
{
    public function index(): void
    {
        $userId = Session::get('user_id');
        $status = $_GET['status'] ?? null;
        $search = $_GET['search'] ?? null;
        $dateFrom = $_GET['dari'] ?? null;
        $dateTo = $_GET['sampai'] ?? null;
        $page = (int) ($_GET['page'] ?? 1);
        $perPage = 10;

        $pesanan = Order::findAllByUser($userId, $status, $search, $dateFrom, $dateTo, $page, $perPage);
        $total = Order::countByUser($userId, $status, $search, $dateFrom, $dateTo);
        $paginator = new Paginator($total, $page, $perPage);

        View::render('pesanan', [
            'title'       => 'Pesanan',
            'breadcrumbs' => [
                ['label' => 'Pesanan', 'url' => '/pesanan'],
                ['label' => 'Daftar Pesanan'],
            ],
            'pesanan'     => $pesanan,
            'filterStatus' => $status,
            'search'      => $search,
            'dateFrom'    => $dateFrom,
            'dateTo'      => $dateTo,
            'paginator'   => $paginator,
        ]);
    }

    public function create(): void
    {
        $userId = Session::get('user_id');
        $menus = Menu::findAllByUser($userId);
        $pelanggan = Customer::findAllByUser($userId);

        View::render('pesanan_create', [
            'title'       => 'Tambah Pesanan',
            'breadcrumbs' => [
                ['label' => 'Pesanan', 'url' => '/pesanan'],
                ['label' => 'Tambah Pesanan'],
            ],
            'menus'      => $menus,
            'pelanggan'  => $pelanggan,
        ]);
    }

    public function store(): void
    {
        Csrf::verify();

        $validator = new Validator($_POST);
        $validator->required('customer_name', 'Nama Pelanggan')
                  ->max('customer_name', 255, 'Nama Pelanggan')
                  ->required('items', 'Item Pesanan');

        $errors = $validator->errors();

        if (empty($errors) && empty($_POST['items'])) {
            $errors['items'] = ['Minimal satu menu harus dipilih.'];
        }

        if (!empty($errors)) {
            View::withErrors($errors);
            View::withInput();
            View::back();
        }

        $userId = Session::get('user_id');
        $items = $_POST['items'];
        $total = 0;

        foreach ($items as $item) {
            $menu = Menu::findById((int) $item['menu_id']);
            if (!$menu || $menu['user_id'] != $userId) {
                continue;
            }
            $jumlah = max(1, (int) ($item['jumlah'] ?? 1));
            $total += $menu['harga'] * $jumlah;
        }

        $customerId = null;
        $customerName = trim($_POST['customer_name']);

        if (!empty($_POST['customer_id'])) {
            $customer = Customer::findById((int) $_POST['customer_id']);
            if ($customer && $customer['user_id'] == $userId) {
                $customerId = $customer['id'];
                $customerName = $customer['nama'];
            }
        } elseif (!empty($customerName)) {
            $existing = Customer::findAllByUser($userId, $customerName);
            if (!empty($existing)) {
                $customerId = $existing[0]['id'];
            } else {
                $customerId = Customer::create([
                    'user_id' => $userId,
                    'nama'    => $customerName,
                    'no_wa'   => $_POST['no_wa'] ?? null,
                ]);
            }
        }

        $allowedPayment = ['Tunai', 'QRIS', 'Transfer'];
        $paymentMethod = $_POST['payment_method'] ?? '';
        if (!in_array($paymentMethod, $allowedPayment)) {
            $paymentMethod = null;
        }

        $orderId = Order::create([
            'user_id'        => $userId,
            'customer_id'    => $customerId,
            'customer_name'  => $customerName,
            'total'          => $total,
            'catatan'        => $_POST['catatan'] ?? '',
            'payment_method' => $paymentMethod,
            'order_date'     => $_POST['order_date'] ?? date('Y-m-d'),
        ]);

        foreach ($items as $item) {
            $menu = Menu::findById((int) $item['menu_id']);
            if (!$menu || $menu['user_id'] != $userId) {
                continue;
            }
            $jumlah = max(1, (int) ($item['jumlah'] ?? 1));
            OrderItem::create([
                'order_id'  => $orderId,
                'menu_id'   => $menu['id'],
                'nama_menu' => $menu['nama'],
                'harga'     => $menu['harga'],
                'jumlah'    => $jumlah,
            ]);
        }

        Session::setFlash('_success', 'Pesanan berhasil ditambahkan.');
        View::redirect('/pesanan/' . $orderId);
    }

    public function detail(int $id): void
    {
        $order = Order::findWithItems($id);

        if (!$order || $order['user_id'] != Session::get('user_id')) {
            Session::setFlash('_error', 'Pesanan tidak ditemukan.');
            View::redirect('/pesanan');
        }

        View::render('pesanan_detail', [
            'title'       => 'Detail Pesanan',
            'breadcrumbs' => [
                ['label' => 'Pesanan', 'url' => '/pesanan'],
                ['label' => '#' . $order['id']],
            ],
            'order' => $order,
        ]);
    }

    public function updateStatus(int $id): void
    {
        Csrf::verify();

        $order = Order::findById($id);
        if (!$order || $order['user_id'] != Session::get('user_id')) {
            View::redirect('/pesanan');
        }

        $status = $_POST['status'] ?? '';
        $allowed = ['Baru', 'Diproses', 'Selesai'];

        if (!in_array($status, $allowed)) {
            Session::setFlash('_error', 'Status tidak valid.');
            View::redirect('/pesanan/' . $id);
        }

        Order::updateStatus($id, $status);
        Session::setFlash('_success', 'Status pesanan berhasil diubah.');
        View::redirect('/pesanan/' . $id);
    }

    public function getMenuJson(int $id): void
    {
        $menu = Menu::findById($id);
        if (!$menu || $menu['user_id'] != Session::get('user_id')) {
            http_response_code(404);
            echo json_encode(['error' => 'Menu not found']);
            return;
        }

        header('Content-Type: application/json');
        echo json_encode([
            'id'    => $menu['id'],
            'nama'  => $menu['nama'],
            'harga' => (int) $menu['harga'],
        ]);
    }
}
