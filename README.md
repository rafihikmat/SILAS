# 🚀 SILAS - PERANCANGAN SISTEM INFORMASI KEANGGOTAAN SEKOLAH ILMU LINGKUNGAN ARCHERY & SHOOTING BERBASIS WEB (Hasil Skripsi)

![PHP Version](https://img.shields.io/badge/PHP-7.4%20%7C%208.0%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![CodeIgniter](https://img.shields.io/badge/CodeIgniter-3.1.x-EF4223?style=for-the-badge&logo=codeigniter&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-5.7%20%7C%208.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-4.6-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![Dompdf](https://img.shields.io/badge/PDF_Engine-Dompdf-FF6F00?style=for-the-badge&logo=adobeacrobatreader&logoColor=white)
![WhatsApp API](https://img.shields.io/badge/Integration-WhatsApp_Gateway-25D366?style=for-the-badge&logo=whatsapp&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green.svg?style=for-the-badge)

---

## 📌 Tentang Proyek

**SILAS (SEKOLAH ILMU LINGKUNGAN ARCHERY & SHOOTING)** adalah aplikasi web
terintegrasi yang dirancang dan dikembangkan sebagai bagian dari tugas akhir /
skripsi program sarjana Informatika/Teknik Informatika.

Aplikasi ini bertujuan untuk mentransformasi sistem administrasi keanggotaan
konvensional menjadi digital, mencakup seluruh siklus keanggotaan mulai dari
**pendaftaran mandiri secara online, verifikasi berkas oleh administrator,
pencetakan Kartu Tanda Anggota (KTA) digital dalam format PDF, proses
perpanjangan masa aktif keanggotaan, hingga pelaporan dan notifikasi otomatis
berbasis WhatsApp**.

---

## ✨ Fitur Utama (Key Features)

### 🛡️ 1. Panel Administrator (Admin Dashboard)

- **Dashboard Analitik & Statistik:** Menampilkan jumlah anggota aktif,
  pendaftar baru, verifikasi tertunda, dan ringkasan perpanjangan.
- **Verifikasi & Validasi Berkas:** Modul verifikasi pendaftaran baru dan
  perpanjangan keanggotaan dengan alur persetujuan (_approve/reject_).
- **Penomoran Anggota Otomatis:** Generasi nomor KTA secara terstruktur dan
  otomatis bagi pendaftar yang tervalidasi.
- **Manajemen Anggota:** Pengelolaan data master anggota (tambah, edit, hapus,
  dan reset password).
- **Cetak Rekap Laporan & PDF:** Rekapitulasi bulanan data anggota, pendaftaran,
  dan perpanjangan keanggotaan yang siap diunduh/dicetak ke PDF.
- **Content Management System (CMS) Public Landing Page:** Pengelolaan konten
  web utama mencakup Beranda, Agenda Kegiatan, Galeri Foto, Pengumuman, dan
  Struktur Organisasi.

### 👤 2. Panel Pengguna / Anggota (User Portal)

- **Registrasi & Auth Mandiri:** Registrasi anggota baru lengkap dengan formulir
  biodata dan upload dokumen/foto diri.
- **Profil Anggota (My Profile):** Manajemen data pribadi, ubah profil, dan ubah
  kata sandi.
- **Cetak KTA Digital (PDF):** Unduh Kartu Tanda Anggota (KTA) resmi berformat
  PDF yang dilengkapi pasfoto dan QR Code/Nomor Anggota.
- **Pengajuan Perpanjangan Masa Aktif:** Pengajuan perpanjangan keanggotaan
  secara online beserta riwayat transaksi.
- **Riwayat Aktivitas & Status Verifikasi:** Pemantauan status persetujuan
  pendaftaran secara real-time.

### 🌐 3. Public Landing Page

- **Informasi Profil & Beranda:** Halaman utama interaktif berbasis Bootstrap SB
  Admin 2 & UI kustom.
- **Agenda & Pengumuman:** Informasi kegiatan mendatang dan pengumuman resmi
  organisasi.
- **Galeri Kegiatan & Struktur Organisasi:** Visualisasi kegiatan dan susunan
  kepengurusan.

### 📲 4. Integrasi WhatsApp Notification Gateway

- **Automated Redirect & Notification:** Notifikasi konfirmasi dan rincian alur
  persetujuan pendaftaran/perpanjangan secara otomatis terintegrasi dengan
  WhatsApp API / Helper.

---

## 🛠️ Teknologi & Arsitektur Sistem

Aplikasi ini dibangun menggunakan arsitektur **Model-View-Controller (MVC)**
yang diperkaya dengan pendekatan **Modular Traits Architecture** pada
CodeIgniter 3 untuk mengorganisir logika bisnis berskala besar agar bersih
(_clean code_) dan mudah dirawat (_maintainable_).

- **Language & Core Framework:** PHP 7.4 / 8.x, CodeIgniter 3.1.x
- **Architecture Enhancement:** PHP Traits (`AdminDashboardTrait`,
  `AdminLaporanTrait`, `AdminPenggunaTrait`, `AdminVerifikasiTrait`,
  `AdminManagementTrait`, `AdminPembayaranTrait`, `AdminPendaftarTrait`,
  `AdminPerpanjanganTrait`).
- **Frontend Template:** SB Admin 2 (Bootstrap 4), HTML5, CSS3, JavaScript,
  jQuery, DataTables, FontAwesome.
- **Database Management System:** MySQL / MariaDB.
- **PDF Generation Engine:** Dompdf / Custom PDF Helper (`pdf_helper.php`).
- **WhatsApp Integration:** Custom Helper Redirect & API Gateway
  (`wa_helper.php`).

---

## 📂 Struktur Direktori Proyek

```text
SILAS/
├── application/
│   ├── config/             # Konfigurasi aplikasi, database, routes, autoload
│   ├── controllers/        # Control Logic (Admin, Auth, Home, Pengguna)
│   │   └── traits/         # Trait modul Controller (Dashboard, Laporan, Pengguna, Verifikasi)
│   ├── core/               # Core CI Overrides
│   ├── helpers/            # Helper Kustom (auth_helper, pdf_helper, wa_helper)
│   ├── models/             # Business Logic & DB Handler (Admin, Agenda, Galeri, Pengguna, dll.)
│   │   └── traits/         # Trait modul Model (Management, Pembayaran, Pendaftar, Perpanjangan)
│   └── views/              # Interface / Tampilan System (Admin, Auth, Home, Pengguna, Template)
├── assets/                 # Asset Statis (CSS, JS, Vendor SB Admin 2, Images)
├── .uploads/               # Directory Berkas Upload (Foto Diri, Dokumen Anggota)
├── .htaccess               # URL Rewriting (Remove index.php)
└── README.md               # Dokumentasi Proyek SILAS
```

---

## 🚀 Panduan Instalasi & Setup

### 📋 Prasyarat Sistem

- Web Server (Apache / Nginx) — _Direkomendasikan XAMPP / Laragon / WAMP Server_
- PHP versi 7.4.x atau 8.0.x
- MySQL / MariaDB Database Server
- Extension PHP aktif: `mysqli`, `gd`, `mbstring`, `curl`, `dom`, `json`

### 💻 Langkah-Langkah Instalasi

1. **Clone Repository**
   ```bash
   git clone https://github.com/rafihikmat/SILAS.git
   ```

2. **Impor Database**
   - Buka phpMyAdmin (`http://localhost/phpmyadmin`).
   - Buat database baru dengan nama `db_silas` (atau nama lain yang Anda
     inginkan).
   - Impor berkas database `.sql` yang disediakan ke dalam database tersebut.

3. **Konfigurasi Base URL (`config.php`)** Buka file
   `application/config/config.php` dan sesuaikan `$config['base_url']`:
   ```php
   $config['base_url'] = 'http://localhost/SILAS/';
   ```

4. **Konfigurasi Database (`database.php`)** Buka file
   `application/config/database.php` dan sesuaikan kredensial database Anda:
   ```php
   'hostname' => 'localhost',
   'username' => 'root',
   'password' => '',
   'database' => 'db_silas',
   'dbdriver' => 'mysqli',
   ```

5. **Pengaturan Izin Akses Folder Upload** Pastikan folder `.uploads/` dan
   sub-foldernya (`.uploads/foto_diri/`) memiliki izin akses menulis (_write
   permission_ / `chmod 777` di Linux/macOS).

6. **Jalankan Aplikasi** Buka peramban (browser) dan akses:
   ```text
   http://localhost/SILAS/
   ```

---

## 🔐 Matriks Hak Akses (User Roles)

| Modul / Fitur                         | Public / Visitor | Anggota (Pengguna) | Administrator |
| :------------------------------------ | :--------------: | :----------------: | :-----------: |
| Lihat Landing Page, Agenda & Galeri   |        ✅        |         ✅         |      ✅       |
| Registrasi Akun Mandiri               |        ✅        |         ❌         |      ❌       |
| Login System                          |        ✅        |         ✅         |      ✅       |
| Manajemen Profil Saya                 |        ❌        |         ✅         |      ✅       |
| Pengajuan Perpanjangan KTA            |        ❌        |         ✅         |      ❌       |
| Unduh KTA Digital (PDF)               |        ❌        |         ✅         |      ❌       |
| Verifikasi Pendaftaran & Perpanjangan |        ❌        |         ❌         |      ✅       |
| Penomoran Anggota Otomatis            |        ❌        |         ❌         |      ✅       |
| Rekap Laporan Bulanan (PDF)           |        ❌        |         ❌         |      ✅       |
| Pengelolaan CMS Landing Page          |        ❌        |         ❌         |      ✅       |

---

## 📸 Tampilan Antarmuka (Preview)

> _Catatan: Gambar pratinjau antarmuka tersimpan dalam folder `assets/img/`._

|            Halaman Utama (Landing Page)             |                   Panel Admin Dashboard                    |
| :-------------------------------------------------: | :--------------------------------------------------------: |
| ![Public Home](assets/img/preview/landing-page.png) | ![Admin Dashboard](assets/img/preview/admin-dashboard.png) |

|          Cetak KTA Digital (PDF)           |                  Rekapitulasi Laporan                  |
| :----------------------------------------: | :----------------------------------------------------: |
| ![KTA PDF](assets/img/preview/kta-pdf.png) | ![Rekap Laporan](assets/img/preview/rekap-laporan.png) |

---

## 🎓 Sitasi Akademik (Academic Citation)

Jika proyek ini digunakan sebagai rujukan riset atau pengembangan akademis
selanjutnya, Anda dapat mencantumkan sitasi berikut:

```bibtex
@thesis{silas2026,
  author       = {M. Syauqi Rafi Hikmat},
  title        = {PERANCANGAN SISTEM INFORMASI KEANGGOTAAN SEKOLAH ILMU LINGKUNGAN ARCHERY & 
SHOOTING BERBASIS WEB},
  school       = {Program Studi Teknik Informatika / Teknologi Informasi},
  year         = {2025},
  type         = {Skripsi / Undergraduate Thesis},
  note         = {Aplikasi SILAS (System of Information, Services & Administration)}
}
```

---

## 📝 Lisensi

Proyek ini terlisensi di bawah [MIT License](LICENSE). Anda diperbolehkan
menggunakan, memodifikasi, dan mengembangkan kode ini untuk kepentingan edukasi,
penelitian, maupun pengembangan profesional dengan tetap mencantumkan pengembang
asli.

---

## 👨‍💻 Pengembang & Kontak

- **Pengembang Utama:** M.Syauqi Rafi Hikmat
- **Repository:** [GitHub - SILAS](https://github.com/rafihikmat/SILAS)
- **Email:** [rafihikmat0802@gmail.com]

---

<p align="center">
  <i>Dikembangkan dengan ❤️ sebagai Artefak Skripsi S-1 Informatika.</i>
</p>
