# Citra Rasa Nusantara

Aplikasi manajemen usaha kuliner UMKM berbasis web, dibangun menggunakan **PHP Native** (tanpa framework) untuk membantu pelaku UMKM di bidang kuliner mengelola menu, pesanan, pelanggan, dan laporan penjualan secara digital.

🔗 **Demo Online:** [https://citrarasa0012.rf.gd/](https://citrarasa0012.rf.gd/)

## Latar Belakang

Banyak pelaku UMKM kuliner masih mencatat pesanan, menu, dan laporan penjualan secara manual, sehingga rentan terjadi kesalahan pencatatan dan sulit memantau performa usaha. Citra Rasa Nusantara dibuat untuk menjawab masalah tersebut dengan menyediakan sistem pencatatan yang terstruktur dan mudah digunakan.

## Target Pengguna

Pelaku usaha mikro, kecil, dan menengah (UMKM) di sektor kuliner yang membutuhkan sistem sederhana untuk mengelola operasional harian usahanya tanpa perlu keahlian teknis khusus.

## Fitur Utama

- **Autentikasi** — Login & registrasi pengguna dengan proteksi CSRF dan pembatasan percobaan login
- **Dashboard** — Ringkasan performa usaha beserta grafik penjualan
- **Manajemen Menu** — Tambah, edit, hapus menu lengkap dengan foto produk
- **Manajemen Kategori** — Pengelompokan menu berdasarkan kategori
- **Manajemen Pesanan** — Pencatatan pesanan pelanggan beserta detail item
- **Manajemen Pelanggan** — Data pelanggan yang terintegrasi dengan riwayat pesanan
- **Laporan Penjualan** — Laporan dalam bentuk grafik, cetak PDF, dan ekspor CSV
- **Cetak Struk** — Cetak struk pesanan untuk pelanggan
- **Profil Usaha** — Pengaturan informasi profil UMKM

## Teknologi yang Digunakan

| Kebutuhan | Teknologi |
|---|---|
| Bahasa Pemrograman | PHP Native |
| Database | MySQL |
| Frontend | HTML, CSS, JavaScript |
| Grafik | Chart.js |
| Hosting | InfinityFree |

## Struktur Proyek

```
├── app/
│   ├── Controllers/    # Logika bisnis tiap fitur
│   ├── Core/           # Komponen inti (Router, Database, Session, dll)
│   ├── Middleware/      # Middleware autentikasi
│   ├── Models/          # Model data
│   └── Views/           # Tampilan halaman
├── config/              # Konfigurasi aplikasi & database
├── database/            # Skema database (init.sql)
├── public/              # Entry point aplikasi (index.php, aset CSS/JS)
└── storage/             # Penyimpanan file upload & log
```

## Cara Menjalankan di Lokal

1. Clone repository ini
2. Buat database MySQL baru dan import `database/init.sql`
3. Sesuaikan kredensial database pada `config/database.php`
4. Jalankan server PHP bawaan:
   ```bash
   php -S localhost:8000 -t public public/simple.php
   ```
5. Akses melalui `http://localhost:8000`

**Akun default:**
- Username: `admin`
- Password: `admin123`

## Dokumentasi Tambahan

- [`prd.md`](./prd.md) — Product Requirements Document
- [`perencanaan_aplikasi_citra_rasa_nusantara.md`](./perencanaan_aplikasi_citra_rasa_nusantara.md) — Dokumen perencanaan aplikasi

## Penulis

Aisha — Mahasiswa Universitas Stikubank (UNISBANK) Semarang, NIM 23.01.55.0012
