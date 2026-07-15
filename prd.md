# Perencanaan Aplikasi Web: Citra Rasa Nusantara

## Informasi Umum
Aplikasi berbasis web untuk membantu pelaku UMKM kuliner tradisional mengelola menu, mencatat pesanan, menyimpan data pelanggan, memantau penjualan, dan melihat laporan usaha sederhana.

## Navigasi Utama
- **Beranda** - Dashboard ringkasan usaha
- **Menu** - Pengelolaan menu makanan tradisional
- **Pesanan** - Pencatatan dan tracking pesanan pelanggan
- **Laporan** - Laporan penjualan dan performa usaha
- **Profil** - Data akun dan pengaturan UMKM

## Dashboard (Beranda)

### Informasi yang Ditampilkan:
1. **Jumlah pesanan hari ini** - Ringkasan pesanan masuk hari ini
2. **Pesanan yang sedang diproses** - Status pesanan "Diproses"
3. **Pesanan yang telah selesai** - Status pesanan "Selesai"
4. **Total penjualan hari ini** - Omzet hari ini dalam rupiah
5. **Pendapatan bulan berjalan** - Total pendapatan bulan ini
6. **Menu terlaris** - Menu yang paling banyak dipesan

### Tombol Utama:
- **Tambah Pesanan** (tombol besar, mudah dijangkau)

## Status Pesanan
- **Pesanan Baru** - Pesanan baru masuk belum diproses
- **Diproses** - Sedang disiapkan/oleh penjual
- **Selesai** - Pesanan selesai dan sudah diambil/diantar

## Data Pelanggan
- **Nama pelanggan** - Nama lengkap pelanggan
- **Nomor WhatsApp** - No. WA untuk kontak dan notifikasi
- **Riwayat pesanan** - Daftar pesanan sebelumnya

## Data Menu Makanan
- **Nama menu** - Nama makanan tradisional
- **Kategori makanan** - Makanan utama, minuman, camilan, dll
- **Harga** - Harga jual menu
- **Deskripsi singkat** - Penjelasan singkat menu (opsional)

## Laporan Usaha
- **Total transaksi** - Jumlah semua transaksi
- **Total pendapatan** - Total uang masuk dari penjualan
- **Jumlah pesanan** - Total order yang tercatat
- **Menu paling banyak dipesan** - Ranking menu terlaris

## Desain & User Interface

### Mobile-Friendly:
- Layout responsif untuk semua ukuran layar
- Tombol besar dan mudah disentuh
- Navigasi di bagian bawah (bottom navigation)
- Font ukuran cukup besar untuk pembacaan mudah
- Minimal input yang diperlukan

### Optimasi Performance:
- Desain sederhana, tidak berat
- Kompresi gambar WebP
- Minimal JavaScript
- Caching untuk loading cepat
- Kompatibel jaringan 3G/slow network

### Palet Warna:
- **Hijau sage** - Aksen utama (tombol, link)
- **Putih** - Latar belakang utama
- **Krem** - Elemen sekunder, kartu, sidebar

## Konsep SaaS (Software as a Service)
- **Multi-tenant** - Satu aplikasi untuk banyak UMKM
- **Akun terpisah** - Setiap UMKM memiliki data terisolasi
- **Akses via browser** - Tidak perlu instalasi
- **Subscription** - Model berlangganan bulanan/tahunan
- **Update otomatis** - Fitur baru tersedia otomatis
- **Data di cloud** - Aman dan bisa diakses dari mana saja

## Fokus Fitur
Aplikasi difokuskan pada kebutuhan utama UMKM kuliner:
- Pencatatan pesanan
- Pengelolaan menu
- Promosi sederhana (share ke WhatsApp) 
- Pelaporan usaha

## Penyempurnaan Tidak Disertakan
- Payment gateway
- Manajemen stok bahan baku
- Pelacakan lokasi
- Integrasi pihak ketiga
- Fitur kompleks lainnya