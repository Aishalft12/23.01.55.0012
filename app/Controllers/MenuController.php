<?php

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Paginator;
use App\Core\Session;
use App\Core\Validator;
use App\Core\View;
use App\Models\Menu;

class MenuController
{
    private const STATUS_LIST = ['Tersedia', 'Habis'];

    public function index(): void
    {
        $userId = Session::get('user_id');
        $kategori = $_GET['kategori'] ?? null;
        $search = $_GET['search'] ?? null;
        $page = (int) ($_GET['page'] ?? 1);
        $perPage = 10;

        $menus = Menu::findAllByUser($userId, $kategori, $search, $page, $perPage);
        $total = Menu::countByUser($userId, $kategori, $search);
        $paginator = new Paginator($total, $page, $perPage);

        View::render('menu', [
            'title'            => 'Menu',
            'breadcrumbs'      => [
                ['label' => 'Menu', 'url' => '/menu'],
                ['label' => 'Daftar Menu'],
            ],
            'menus'            => $menus,
            'kategoriList'     => Menu::getKategoriList($userId),
            'selectedKategori' => $kategori,
            'search'           => $search,
            'paginator'        => $paginator,
        ]);
    }

    public function create(): void
    {
        View::render('menu_create', [
            'title'       => 'Tambah Menu',
            'breadcrumbs' => [
                ['label' => 'Menu', 'url' => '/menu'],
                ['label' => 'Tambah Menu'],
            ],
            'kategoriList' => Menu::getKategoriList(Session::get('user_id')),
        ]);
    }

    public function store(): void
    {
        Csrf::verify();

        $kategoriList = Menu::getKategoriList(Session::get('user_id'));

        $validator = new Validator($_POST);
        $validator->required('nama', 'Nama Menu')
                  ->max('nama', 255, 'Nama Menu')
                  ->required('kategori', 'Kategori')
                  ->inArray('kategori', $kategoriList, 'Kategori')
                  ->required('harga', 'Harga')
                  ->numeric('harga', 'Harga')
                  ->min('harga', 0, 'Harga')
                  ->required('status', 'Status')
                  ->inArray('status', self::STATUS_LIST, 'Status');

        $uploadedFoto = $this->handleUpload();
        $allErrors = $validator->errors();

        if ($uploadedFoto === false) {
            $allErrors['foto'] = ['Foto gagal diupload. Pastikan file bertipe gambar (JPG, PNG, WebP) dan maksimal 2MB.'];
        }

        if (!empty($allErrors)) {
            if (is_string($uploadedFoto)) {
                $this->deleteFoto($uploadedFoto);
            }
            View::withErrors($allErrors);
            View::withInput();
            View::back();
        }

        Menu::create([
            'user_id'   => Session::get('user_id'),
            'nama'      => $_POST['nama'],
            'kategori'  => $_POST['kategori'],
            'harga'     => (int) $_POST['harga'],
            'deskripsi' => $_POST['deskripsi'] ?? '',
            'foto'      => $uploadedFoto,
            'status'    => $_POST['status'],
        ]);

        Session::setFlash('_success', 'Menu berhasil ditambahkan.');
        View::redirect('/menu');
    }

    public function edit(int $id): void
    {
        $menu = Menu::findById($id);

        if (!$menu || $menu['user_id'] != Session::get('user_id')) {
            View::redirect('/menu');
        }

        View::render('menu_edit', [
            'title'       => 'Edit Menu',
            'breadcrumbs' => [
                ['label' => 'Menu', 'url' => '/menu'],
                ['label' => 'Edit Menu'],
            ],
            'menu'         => $menu,
            'kategoriList' => Menu::getKategoriList(Session::get('user_id')),
        ]);
    }

    public function update(int $id): void
    {
        Csrf::verify();

        $menu = Menu::findById($id);

        if (!$menu || $menu['user_id'] != Session::get('user_id')) {
            View::redirect('/menu');
        }

        $kategoriList = Menu::getKategoriList(Session::get('user_id'));

        $validator = new Validator($_POST);
        $validator->required('nama', 'Nama Menu')
                  ->max('nama', 255, 'Nama Menu')
                  ->required('kategori', 'Kategori')
                  ->inArray('kategori', $kategoriList, 'Kategori')
                  ->required('harga', 'Harga')
                  ->numeric('harga', 'Harga')
                  ->min('harga', 0, 'Harga')
                  ->required('status', 'Status')
                  ->inArray('status', self::STATUS_LIST, 'Status');

        $uploadedFoto = $this->handleUpload();
        $allErrors = $validator->errors();

        if ($uploadedFoto === false) {
            $allErrors['foto'] = ['Foto gagal diupload. Pastikan file bertipe gambar (JPG, PNG, WebP) dan maksimal 2MB.'];
        }

        if (!empty($allErrors)) {
            if (is_string($uploadedFoto)) {
                $this->deleteFoto($uploadedFoto);
            }
            View::withErrors($allErrors);
            View::withInput();
            View::back();
        }

        $updateData = [
            'nama'      => $_POST['nama'],
            'kategori'  => $_POST['kategori'],
            'harga'     => (int) $_POST['harga'],
            'deskripsi' => $_POST['deskripsi'] ?? '',
            'status'    => $_POST['status'],
        ];

        if (is_string($uploadedFoto)) {
            $this->deleteFoto($menu['foto']);
            $updateData['foto'] = $uploadedFoto;
        }

        Menu::update($id, $updateData);

        Session::setFlash('_success', 'Menu berhasil diperbarui.');
        View::redirect('/menu');
    }

    public function destroy(int $id): void
    {
        Csrf::verify();

        $menu = Menu::findById($id);

        if (!$menu || $menu['user_id'] != Session::get('user_id')) {
            Session::setFlash('_error', 'Menu tidak ditemukan.');
            View::redirect('/menu');
        }

        $this->deleteFoto($menu['foto']);
        Menu::delete($id);

        Session::setFlash('_success', 'Menu berhasil dihapus.');
        View::redirect('/menu');
    }

    private function handleUpload(): string|null|false
    {
        if (!isset($_FILES['foto']) || $_FILES['foto']['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
            return false;
        }

        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
        $maxSize = 2 * 1024 * 1024;

        if (!in_array($_FILES['foto']['type'], $allowedTypes)) {
            return false;
        }

        if ($_FILES['foto']['size'] > $maxSize) {
            return false;
        }

        $ext = match ($_FILES['foto']['type']) {
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
            default      => 'webp',
        };

        $filename = 'menu_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $uploadDir = STORAGE_PATH . '/uploads/menus/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        if (!move_uploaded_file($_FILES['foto']['tmp_name'], $uploadDir . $filename)) {
            return false;
        }

        $publicDir = dirname(__DIR__, 2) . '/public/storage/menus/';
        if (!is_dir($publicDir)) {
            mkdir($publicDir, 0755, true);
        }

        copy($uploadDir . $filename, $publicDir . $filename);

        return $filename;
    }

    private function deleteFoto(?string $filename): void
    {
        if (empty($filename)) {
            return;
        }

        $paths = [
            STORAGE_PATH . '/uploads/menus/' . $filename,
            dirname(__DIR__, 2) . '/public/storage/menus/' . $filename,
        ];

        foreach ($paths as $path) {
            if (file_exists($path)) {
                @unlink($path);
            }
        }
    }
}
