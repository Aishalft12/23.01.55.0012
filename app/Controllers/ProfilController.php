<?php

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Session;
use App\Core\Validator;
use App\Core\View;
use App\Models\UmkmProfile;

class ProfilController
{
    public function index(): void
    {
        $userId = Session::get('user_id');
        $profile = UmkmProfile::findByUser($userId);

        View::render('profil', [
            'title'       => 'Profil',
            'breadcrumbs' => [
                ['label' => 'Profil', 'url' => '/profil'],
                ['label' => 'Profil UMKM'],
            ],
            'profile' => $profile,
        ]);
    }

    public function edit(): void
    {
        $userId = Session::get('user_id');
        $profile = UmkmProfile::findByUser($userId);

        View::render('profil_edit', [
            'title'       => 'Edit Profil',
            'breadcrumbs' => [
                ['label' => 'Profil', 'url' => '/profil'],
                ['label' => 'Edit Profil'],
            ],
            'profile' => $profile,
        ]);
    }

    public function update(): void
    {
        Csrf::verify();

        $userId = Session::get('user_id');

        $validator = new Validator($_POST);
        $validator->required('nama_usaha', 'Nama Usaha');

        $foto = $this->handleUpload();

        if ($foto === false) {
            Session::setFlash('_error', 'Foto gagal diupload. Maksimal 2MB, format JPG/PNG/WebP.');
            View::withInput();
            View::back();
        }

        if (!$validator->passes()) {
            if (is_string($foto)) $this->deleteFotoFile($foto);
            View::withErrors($validator->errors());
            View::withInput();
            View::back();
        }

        $oldProfile = UmkmProfile::findByUser($userId);
        $oldFoto = $oldProfile['foto'] ?? null;

        UmkmProfile::update($userId, [
            'nama_usaha' => $_POST['nama_usaha'],
            'alamat'     => $_POST['alamat'] ?? '',
            'no_telepon' => $_POST['no_telepon'] ?? '',
            'deskripsi'  => $_POST['deskripsi'] ?? '',
        ]);

        if (is_string($foto)) {
            if ($oldFoto) $this->deleteFotoFile($oldFoto);
            UmkmProfile::updateFoto($userId, $foto);
        }

        Session::setFlash('_success', 'Profil berhasil diperbarui.');
        View::redirect('/profil');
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

        if (!in_array($_FILES['foto']['type'], $allowedTypes)) return false;
        if ($_FILES['foto']['size'] > $maxSize) return false;

        $ext = match ($_FILES['foto']['type']) {
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
            default      => 'webp',
        };

        $filename = 'profil_' . Session::get('user_id') . '_' . time() . '.' . $ext;
        $uploadDir = STORAGE_PATH . '/uploads/profil/';

        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        if (!move_uploaded_file($_FILES['foto']['tmp_name'], $uploadDir . $filename)) return false;

        $publicDir = dirname(__DIR__, 2) . '/public/storage/profil/';
        if (!is_dir($publicDir)) mkdir($publicDir, 0755, true);
        copy($uploadDir . $filename, $publicDir . $filename);

        return $filename;
    }

    private function deleteFotoFile(?string $filename): void
    {
        if (empty($filename)) return;
        foreach ([STORAGE_PATH . '/uploads/profil/' . $filename, dirname(__DIR__, 2) . '/public/storage/profil/' . $filename] as $p) {
            if (file_exists($p)) @unlink($p);
        }
    }
}
