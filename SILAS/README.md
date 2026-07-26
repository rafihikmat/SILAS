# SILAS

## Deskripsi Singkat

SILAS adalah sistem aplikasi web berbasis CodeIgniter 3 untuk manajemen keanggotaan, pendaftaran anggota, verifikasi pembayaran, perpanjangan KTA, dan pelaporan administratif. Aplikasi ini menyediakan antarmuka publik untuk informasi organisasi serta dashboard khusus untuk admin dan pengguna terdaftar.

## Fitur Utama

- Halaman depan publik dengan konten, tentang, struktur organisasi, agenda, dan galeri.
- Pencarian status pendaftaran berdasarkan NIM atau email.
- Otentikasi pengguna: login, registrasi, dan manajemen sesi.
- Registrasi pengguna dengan unggah foto diri dan bukti pembayaran.
- Fitur perpanjangan KTA dan verifikasi pembayaran oleh admin.
- Dashboard admin untuk melihat statistik anggota, verifikasi pembayaran, laporan, dan rekap bulanan.
- Dashboard pengguna untuk melihat profil, riwayat pembayaran, unduh KTA, serta laporan keanggotaan.
- Ekspor laporan ke PDF menggunakan DOMPDF.

## Tech Stack

- PHP 5.3.7 atau lebih baru
- CodeIgniter 3
- MySQL / MariaDB
- Bootstrap / SB Admin 2 (front-end template)
- DOMPDF untuk pembuatan PDF

## Cara Menjalankan Project

### 1. Persiapan Database

1. Pastikan MySQL / MariaDB telah terpasang dan berjalan.
2. Buka phpMyAdmin melalui `http://localhost/phpmyadmin` atau jalur yang sesuai.
3. Buat database baru dengan nama:
   - `silas`
4. Atur karakter set menjadi `utf8` dan collation `utf8_general_ci` jika diperlukan.
5. Impor struktur dan data tabel dari file SQL jika tersedia. Jika tidak tersedia, buat tabel sesuai kebutuhan aplikasi berdasarkan model di direktori `application/models`.

### 2. Konfigurasi Database

1. Buka file konfigurasi database:
   - `application/config/database.php`
2. Sesuaikan nilai koneksi database:
   - `hostname` = `localhost`
   - `username` = `root`
   - `password` = `` (sesuaikan jika menggunakan password)
   - `database` = `silas`
3. Jika Anda menggunakan pengaturan berbeda, ubah sesuai lingkungan MySQL Anda.

### 3. Konfigurasi Aplikasi

1. Buka file konfigurasi utama CodeIgniter:
   - `application/config/config.php`
2. Sesuaikan `base_url` dengan lokasi instalasi proyek Anda, misalnya:
   - `$config['base_url'] = 'http://localhost/SILAS/';`
3. Pastikan `index_page` dikosongkan apabila menggunakan mod_rewrite:
   - `$config['index_page'] = '';`

### 4. File `.env`

- Proyek ini tidak menggunakan file `.env` bawaan.
- Semua konfigurasi utama berada di file:
  - `application/config/database.php`
  - `application/config/config.php`
- Jika Anda ingin menggunakan `.env`, Anda dapat membuatnya sendiri dan menyesuaikan loader konfigurasi dengan modul tambahan, namun secara default aplikasi ini masih mengandalkan konfigurasi CodeIgniter standar.

### 5. Menjalankan Server

1. Tempatkan folder proyek pada direktori server lokal Anda, misalnya:
   - `htdocs/SILAS` (XAMPP)
   - `www/SILAS` (WAMP)
2. Jalankan server lokal Apache dan MySQL.
3. Akses aplikasi melalui browser:
   - `http://localhost/SILAS/`

## Catatan Tambahan

- Pastikan direktori `uploads/` memiliki izin tulis agar file unggahan dapat disimpan.
- Jika menggunakan lingkungan produksi, aktifkan `ENVIRONMENT = 'production'` di `index.php` dan pastikan `display_errors` dimatikan.
- Periksa direktori `application/logs/` untuk log error apabila terjadi masalah.
