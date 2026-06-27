# Aplikasi Peminjaman Buku

Aplikasi PHP native untuk manajemen buku, anggota, peminjaman, pengembalian, dan laporan.

## Cara Menjalankan
1. Tempatkan folder `pinjam buku` di `htdocs` / `www` XAMPP.
2. Jalankan XAMPP dan aktifkan `Apache` dan `MySQL`.
3. Import database dari file `database/pinjam_buku.sql` menggunakan phpMyAdmin atau MySQL.
4. Buka URL:
   - `http://localhost/pinjam%20buku/`
   - `http://localhost/pinjam%20buku/admin/dashboard.php`

## Struktur Folder
- `index.php` - Halaman landing.
- `admin/` - Panel admin.
- `config/koneksi.php` - Koneksi database.
- `assets/css/style.css` - CSS utama.
- `assets/js/script.js` - Skrip JavaScript.
- `database/pinjam_buku.sql` - Skrip SQL.

## Data Default
- Terdapat data dummy buku, anggota, dan peminjaman di `database/pinjam_buku.sql`.

## Koneksi Database
- Host: `localhost`
- User: `root`
- Password: (kosong)
- Database: `pinjam_buku`
