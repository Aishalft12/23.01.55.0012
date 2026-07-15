# AGENTS.md — Citra Rasa Nusantara

## Project
Aplikasi UMKM PHP Native (bukan Laravel). Login pake username.

## Server
```bash
C:\xampp\php\php.exe -S localhost:8000 -t "D:\SEMESTER 6\PAK DBS\WEB_BISNIS\citra-rasa-native\public" public/simple.php
```

Login: `admin` / `admin123`
Database: MySQL `citra_rasa_nusantara` di 127.0.0.1:3306

## Status
- Sprint 1-6 selesai (auth, dashboard, menu, pesanan, laporan, profil, error handling, .htaccess)
- Fitur tambahan: cetak struk, export CSV, daftar pelanggan, pagination, manajemen kategori, grafik dashboard
- Tampilan sudah dirapihin (gradient, shadow, modal, animasi)

## Konteks Kritis
- Semua POST butuh CSRF token
- CSP strict — pake `data-*` attribute + JS, jangan inline `onclick`/`onsubmit`
- Upload foto: disimpan di `storage/uploads/`, di-copy ke `public/storage/`
- Layout: sidebar (desktop) + bottom nav (mobile)
- View system: section-based (`section('content')`, `section('scripts')`)
- Chart.js dari CDN (udah di CSP whitelist)
- Restart server setiap ganti file PHP (kecuali view & static assets)
