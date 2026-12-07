# Inventori & Gudang Multi Cabang
PHP native + MySQL + HTML/CSS + JavaScript (`app.js`: monitoring stok real-time & peringatan stok minimum).

## Instalasi
1. Jalankan Apache & MySQL (XAMPP), salin folder ke `htdocs`.
2. Sesuaikan host/user/password di `config.php` (di hosting: buat database kosong dari panel, ubah `dbname`, lalu hapus baris `CREATE DATABASE`/`USE` di `install.php`).
3. Buka `/install.php` sekali (membuat database `inventori`, tabel, dan data contoh), lalu **hapus** `install.php`.
4. Login: `admin@gudang.test` (Admin, bisa kelola master data) atau `staf@gudang.test` (Staf, transaksi & laporan). Sandi `password123` (segera ganti).

## Struktur
`config.php` koneksi & helper · `login/logout.php` · `index.php` + `api.php` + `app.js` monitoring real-time · `master.php` master data (barang, kategori, supplier, cabang) · `trx.php` barang masuk/keluar · `report.php` laporan per cabang & konsolidasi (+CSV) · `docs/analisis_erd.md` ERD dan penjelasan struktur database.
