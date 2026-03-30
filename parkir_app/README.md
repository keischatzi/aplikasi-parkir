# Aplikasi Manajemen Parkir

Sistem informasi berbasis web untuk mengelola operasional parkir dengan peran Admin, Petugas Parkir, dan Owner.

## Fitur Utama

### 1. **Admin Panel**
- **Manajemen User**: CRUD data user dengan berbagai role
- **Manajemen Tarif**: Mengatur tarif per jam untuk setiap jenis kendaraan
- **Manajemen Area Parkir**: Update kapasitas dan monitoring area parkir
- **Log Aktivitas**: Monitoring semua aktivitas sistem dengan filter berdasarkan user dan tanggal

### 2. **Petugas Panel**
- **Operasional Parkir Masuk**: Input kendaraan masuk dengan data lengkap (plat, jenis, area)
- **Operasional Parkir Keluar**: Proses kendaraan keluar dengan perhitungan otomatis durasi dan biaya
- **Cek Stok Parkir**: Monitoring real-time kapasitas setiap area dengan fitur print

### 3. **Owner Panel**
- **Laporan & Monitoring**: 
  - Laporan harian, bulanan, atau 30 hari terakhir
  - Statistik pendapatan berdasarkan jenis kendaraan
  - Detail semua transaksi dengan informasi lengkap
  - Fitur print laporan

## Teknologi yang Digunakan

- **Backend**: PHP 7.0+
- **Database**: MySQL/MariaDB
- **Frontend**: Bootstrap 5.3
- **Icons**: Bootstrap Icons

## Instalasi

### 1. Persiapan Database
```sql
-- Import file SQL untuk membuat database dan tabel
mysql -u root < sql/parkir.sql
```

### 2. Konfigurasi Database
Edit file `config/config.php` sesuai konfigurasi MySQL Anda:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'parkir');
```

### 3. Akses Aplikasi
- URL: `http://localhost/parkir_app/`
- Masuk ke `login.php`

## Kredensial Login (Default)

| Role | Username | Password |
|------|----------|----------|
| Admin | admin | password |
| Petugas | petugas | password |
| Owner | owner | password |

## Struktur Folder

```
parkir_app/
├── config/
│   └── config.php              # Konfigurasi database
├── helpers/
│   └── session.php             # Helper session dan fungsi umum
├── pages/
│   ├── admin/
│   │   ├── user/               # Manajemen user (create, edit, index)
│   │   ├── tarif/              # Manajemen tarif (create, edit, index)
│   │   ├── area/               # Manajemen area (create, edit, index)
│   │   └── laporan/            # Log aktivitas (index)
│   ├── petugas/
│   │   ├── transaksi/
│   │   │   ├── index.php       # Dashboard operasional
│   │   │   ├── masuk.php       # Input kendaraan masuk
│   │   │   ├── keluar.php      # Proses kendaraan keluar
│   │   └── cek_stok.php        # Monitoring kapasitas area
│   └── owner/
│       └── laporan/
│           └── index.php       # Laporan dan monitoring
├── templates/
│   ├── header.php              # Template header dengan sidebar
│   └── footer.php              # Template footer
├── sql/
│   └── parkir.sql              # Database schema
├── index.php                   # Dashboard
├── login.php                   # Halaman login
└── logout.php                  # Logout

```

## Fitur Utama per Modul

### Admin - Log Aktivitas (`pages/admin/laporan/index.php`)
- Tampilkan semua log aktivitas sistem
- Filter berdasarkan user
- Filter berdasarkan rentang tanggal (dari-hingga)
- Menampilkan: waktu, user, dan aktivitas

### Petugas - Operasional Masuk (`pages/petugas/transaksi/masuk.php`)
- Input plat nomor kendaraan
- Pilih jenis kendaraan (motor, mobil, lainnya)
- Input data tambahan (warna, pemilik - opsional)
- Pilih area parkir dengan indikator kapasitas
- Auto-create kendaraan jika belum ada di database
- Update kapasitas area secara otomatis

### Petugas - Operasional Keluar (`pages/petugas/transaksi/keluar.php`)
- Cari kendaraan berdasarkan plat nomor
- Tampilkan data transaksi masuk (jam masuk, area)
- Hitung durasi parkir otomatis
- Hitung biaya berdasarkan durasi × tarif/jam (pembulatan ke atas)
- Proses pembayaran dan keluar kendaraan
- Update kapasitas area secara otomatis

### Petugas - Cek Stok (`pages/petugas/cek_stok.php`)
- Dashboard kapasitas semua area
- Visual progress bar untuk setiap area
- Status area: Tersedia / Hampir Penuh / Penuh
- Fitur print laporan stok

### Owner - Laporan (`pages/owner/laporan/index.php`)
- Tiga jenis laporan: Harian, Bulanan, 30 Hari
- Statistik: Total Transaksi, Total Pendapatan, Rata-rata/Transaksi
- Breakdown pendapatan per jenis kendaraan
- Tabel detail semua transaksi dengan nama petugas
- Fitur print laporan

## Database Schema

### Tabel tb_user
- id_user (PK)
- nama_lengkap
- username (UNIQUE)
- password (hashed)
- role (admin/petugas/owner)
- status_aktif

### Tabel tb_area_parkir
- id_area (PK)
- nama_area
- kapasitas
- terisi (current)

### Tabel tb_kendaraan
- id_kendaraan (PK)
- plat_nomor (UNIQUE)
- jenis_kendaraan
- warna
- pemilik
- id_user (FK)

### Tabel tb_tarif
- id_tarif (PK)
- jenis_kendaraan (ENUM: motor/mobil/lainnya)
- tarif_per_jam

### Tabel tb_transaksi
- id_parkir (PK)
- id_kendaraan (FK)
- waktu_masuk
- waktu_keluar
- id_tarif (FK)
- durasi_jam
- biaya_total
- status (ENUM: masuk/keluar)
- id_user (FK) - Petugas yang proses
- id_area (FK)

### Tabel tb_log_aktivitas
- id_log (PK)
- id_user (FK)
- aktivitas
- waktu_aktivitas (AUTO CURRENT_TIMESTAMP)

## Fitur Keamanan

- Password hashing dengan bcrypt
- Session management
- Role-based access control
- Input validation dan sanitization
- SQL injection prevention dengan escape_string()

## Notes Penting

1. **Pembulatan Durasi**: Sistem membulatkan durasi parkir ke atas ke jam terdekat
   - Jika durasi 0 menit, dihitung 1 jam
   - Contoh: 2 jam 15 menit = 3 jam

2. **Kapasitas Area**: 
   - Otomatis bertambah saat kendaraan masuk
   - Otomatis berkurang saat kendaraan keluar
   - Tidak bisa input masuk jika area sudah penuh

3. **Log Aktivitas**: 
   - Otomatis tercatat setiap login, logout
   - Tercatat untuk setiap CRUD operation

## Troubleshooting

### Halaman tidak ditemukan (404)
- Pastikan folder struktur sudah sesuai
- Cek path navigasi di `templates/header.php`

### Database connection error
- Verifikasi konfigurasi di `config/config.php`
- Pastikan MySQL server berjalan
- Pastikan database `parkir` sudah dibuat

### Login gagal
- Pastikan password sudah di-hash dengan bcrypt
- Default password: `password` (sudah di-hash di SQL)

## Pengembangan Lebih Lanjut

Fitur yang bisa ditambahkan:
- Laporan export ke Excel/PDF
- Chart/grafik untuk visualisasi data
- SMS notification untuk info parkir
- QR code untuk plat nomor
- Sistem membership/loyalitas
- Dashboard mobile-responsive

## Author
Tim Ujikom Parkir App

## License
MIT License
