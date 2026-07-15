<?php

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Paginator;
use App\Core\Session;
use App\Core\View;
use App\Core\Validator;
use App\Models\Customer;

class PelangganController
{
    public function index(): void
    {
        $userId = Session::get('user_id');
        $search = $_GET['search'] ?? null;
        $page = (int) ($_GET['page'] ?? 1);
        $perPage = 10;

        $pelanggan = Customer::findAllByUser($userId, $search, $page, $perPage);
        $total = Customer::countByUser($userId, $search);
        $paginator = new Paginator($total, $page, $perPage);

        View::render('pelanggan', [
            'title'   => 'Pelanggan',
            'pelanggan'  => $pelanggan,
            'search'     => $search,
            'paginator'  => $paginator,
            'breadcrumbs' => [
                ['label' => 'Beranda', 'url' => '/dashboard'],
                ['label' => 'Pelanggan', 'url' => '/pelanggan'],
            ],
        ]);
    }

    public function edit(int $id): void
    {
        $userId = Session::get('user_id');
        $customer = Customer::findById($id);

        if (!$customer || $customer['user_id'] !== $userId) {
            Session::setFlash('_error', 'Pelanggan tidak ditemukan.');
            View::redirect('/pelanggan');
        }

        View::render('pelanggan_edit', [
            'title'   => 'Edit Pelanggan',
            'customer' => $customer,
            'breadcrumbs' => [
                ['label' => 'Beranda', 'url' => '/dashboard'],
                ['label' => 'Pelanggan', 'url' => '/pelanggan'],
                ['label' => 'Edit', 'url' => '/pelanggan/' . $id . '/edit'],
            ],
        ]);
    }

    public function update(int $id): void
    {
        Csrf::verify();
        $userId = Session::get('user_id');
        $customer = Customer::findById($id);

        if (!$customer || $customer['user_id'] !== $userId) {
            Session::setFlash('_error', 'Pelanggan tidak ditemukan.');
            View::redirect('/pelanggan');
        }

        $validator = new Validator($_POST);
        $validator->required('nama', 'Nama Pelanggan')
                  ->max('nama', 100, 'Nama Pelanggan')
                  ->max('no_wa', 20, 'No. WhatsApp');

        if (!$validator->passes()) {
            Session::setFlash('_error', 'Validasi gagal. Periksa kembali input Anda.');
            Session::set('_old', $_POST);
            View::redirect('/pelanggan/' . $id . '/edit');
        }

        Customer::update($id, [
            'nama'  => $_POST['nama'],
            'no_wa' => $_POST['no_wa'] ?? null,
        ]);

        Session::setFlash('_success', 'Pelanggan berhasil diperbarui.');
        View::redirect('/pelanggan');
    }

    public function destroy(int $id): void
    {
        Csrf::verify();
        $userId = Session::get('user_id');
        $customer = Customer::findById($id);

        if (!$customer || $customer['user_id'] !== $userId) {
            Session::setFlash('_error', 'Pelanggan tidak ditemukan.');
            View::redirect('/pelanggan');
        }

        $db = \App\Core\Database::getInstance();
        $db->delete('customers', 'id = ? AND user_id = ?', [$id, $userId]);

        Session::setFlash('_success', 'Pelanggan berhasil dihapus.');
        View::redirect('/pelanggan');
    }
}
