# Chat Log — Citra Rasa Nusantara

## Fitur Baru Ditambahkan (1 Juli 2026)

1. **Cetak Struk / Invoice**
   - Tombol Cetak Struk di halaman detail pesanan
   - Tampilan invoice monospace, print-friendly
   - CSS `@media print` — navbar, sidebar, tombol otomatis ilang

2. **Export CSV Laporan**
   - Tombol "Export CSV" di halaman laporan
   - BOM UTF-8, delimiter `;`, kolom ID/Tanggal/Pelanggan/Total/Status

3. **Daftar Pelanggan**
   - Halaman `/pelanggan` (list, search, edit, hapus)
   - Link di sidebar & bottom navigation
   - Controller: `PelangganController`, View: `pelanggan.php`, `pelanggan_edit.php`

4. **Pagination**
   - Paginator class di `app/Core/Paginator.php`
   - Menu, Pesanan, Pelanggan — 10 item per halaman
   - Component: `app/Views/components/pagination.php`

5. **Grafik Dashboard**
   - Bar chart pendapatan 7 hari terakhir (Chart.js)
   - Section `scripts` di layout (`getSection('scripts')`)

6. **Manajemen Kategori**
   - Tabel `kategori` di database
   - Halaman `/kategori` — tambah/edit/hapus (modal edit)
   - Dropdown kategori di form menu ambil dari DB (bukan hardcoded)
   - Cegah hapus kategori yang masih dipakai menu

7. **Tampilan Lebih Rapi**
   - Gradient accent, shadow lebih premium
   - Card stat pake aksen garis kiri berwarna
   - Sidebar active item pake gradient hijau
   - Tombol pake gradient + shadow
   - Animasi float logo login
   - Modal overlay untuk edit
   - Semua inline handler (`onsubmit`, `onclick`) pindah ke `data-*` attribute + JS

## Perbaikan
- CSP: inline event handler (`onclick`, `onsubmit`) diganti `data-print` & `data-confirm`
- Print: pake class CSS, bukan inline `style="display:none"`

## Cara Jalanin
```bash
C:\xampp\php\php.exe -S localhost:8000 -t "D:\SEMESTER 6\PAK DBS\WEB_BISNIS\citra-rasa-native\public" public/router.php
```

Login: `admin` / `admin123`
