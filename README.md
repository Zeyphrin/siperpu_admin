# SiPerpu - Sistem Perpustakaan Digital

SiPerpu adalah sistem informasi perpustakaan berbasis web yang dikembangkan untuk mengelola manajemen koleksi buku, data anggota, serta proses transaksi peminjaman dan pengembalian buku secara efisien. Sistem ini terdiri dari dua sisi: **Client-side** (untuk anggota) dan **Admin-side** (untuk pustakawan).

## 🚀 Fitur Utama

### Client-Side (Anggota)
- **Katalog Buku**: Menelusuri koleksi buku dengan fitur pencarian dan filter kategori.
- **Reservasi Online**: Melakukan reservasi buku secara mandiri untuk disiapkan oleh pustakawan.
- **Dashboard Anggota**: Memantau status peminjaman, batas kembali, dan riwayat denda.
- **Profil**: Mengelola informasi data diri anggota.

### Admin-Side (Pustakawan)
- **Manajemen Data**: Pengelolaan data buku, kategori, dan anggota.
- **Transaksi**: Pencatatan peminjaman dan proses pengembalian buku yang terintegrasi.
- **Pelaporan Denda**: Perhitungan otomatis denda keterlambatan dan kerusakan/kehilangan buku.
- **Dashboard Statistik**: Monitoring jumlah buku, anggota aktif, dan buku yang sedang dipinjam.

## 🛠 Teknologi yang Digunakan
- **Backend**: PHP 8.2 (Native)
- **Database**: MySQL
- **Frontend**: 
    - Bootstrap 5.3
    - Bootstrap Icons
    - DataTables (untuk sisi Admin)
- **Server**: Apache (Support PHP/MySQL)

## 📂 Struktur Project
```text
/
├── siperpu_client/      # Interface untuk Anggota
│   ├── assets/          # CSS dan file statis
│   ├── auth/            # Halaman Login & Register
│   ├── config/          # Konfigurasi koneksi database
│   ├── includes/        # Komponen reusable (header, navbar, footer)
│   └── pages/           # Halaman Katalog, Profil, & Riwayat
├── siperpu_admin/       # Panel untuk Pustakawan
│   ├── auth/            # Halaman Login Admin
│   ├── config/          # Konfigurasi koneksi database
│   ├── includes/        # Komponen layout admin
│   └── pages/           # Modul Buku, Anggota, Peminjaman, & Pengembalian
└── database.sql         # Skema dan data awal database
