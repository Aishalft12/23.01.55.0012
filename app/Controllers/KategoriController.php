<?php

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Session;
use App\Core\Validator;
use App\Core\View;
use App\Models\Kategori;

class KategoriController
{
    public function index(): void
    {
        $userId = Session::get('user_id');
        $kategoriList = Kategori::findAllByUser($userId);

        View::render('kategori', [
            'title'       => 'Kategori',
            'kategoriList' => $kategoriList,
            'breadcrumbs' => [
                ['label' => 'Beranda', 'url' => '/dashboard'],
                ['label' => 'Kategori', 'url' => '/kategori'],
            ],
        ]);
    }

    public function store(): void
    {
        Csrf::verify();

        $validator = new Validator($_POST);
        $validator->required('nama', 'Nama Kategori')
                  ->max('nama', 100, 'Nama Kategori');

        if (!$validator->passes()) {
            View::withErrors($validator->errors());
            View::withInput();
            View::back();
        }

        Kategori::create(Session::get('user_id'), $_POST['nama']);

        Session::setFlash('_success', 'Kategori berhasil ditambahkan.');
        View::redirect('/kategori');
    }

    public function update(int $id): void
    {
        Csrf::verify();

        $kategori = Kategori::findById($id);
        if (!$kategori || $kategori['user_id'] != Session::get('user_id')) {
            Session::setFlash('_error', 'Kategori tidak ditemukan.');
            View::redirect('/kategori');
        }

        $validator = new Validator($_POST);
        $validator->required('nama', 'Nama Kategori')
                  ->max('nama', 100, 'Nama Kategori');

        if (!$validator->passes()) {
            View::withErrors($validator->errors());
            View::withInput();
            View::back();
        }

        Kategori::update($id, $_POST['nama']);

        Session::setFlash('_success', 'Kategori berhasil diperbarui.');
        View::redirect('/kategori');
    }

    public function destroy(int $id): void
    {
        Csrf::verify();

        $kategori = Kategori::findById($id);
        if (!$kategori || $kategori['user_id'] != Session::get('user_id')) {
            Session::setFlash('_error', 'Kategori tidak ditemukan.');
            View::redirect('/kategori');
        }

        $count = Kategori::countMenus($id);
        if ($count > 0) {
            Session::setFlash('_error', "Kategori tidak bisa dihapus karena masih digunakan oleh {$count} menu.");
            View::redirect('/kategori');
        }

        Kategori::delete($id);

        Session::setFlash('_success', 'Kategori berhasil dihapus.');
        View::redirect('/kategori');
    }
}
