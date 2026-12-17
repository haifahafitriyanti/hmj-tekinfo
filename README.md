<div align="center">

![Logo HMJTKINFO](./assets/img/logo.png)

# Sistem Informasi HMJTEKINFO

**Portal Digital & Manajemen Organisasi Himpunan Mahasiswa Jurusan Teknologi Informasi - Politeknik Negeri Padang**

*Loyalitas Tanpa Batas*

<p>
  <img src="https://img.shields.io/badge/PHP-7.4%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP" />
  <img src="https://img.shields.io/badge/MySQL-5.7%2B-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL" />
  <img src="https://img.shields.io/badge/Bootstrap-5.3.2-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white" alt="Bootstrap 5" />
  <img src="https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white" alt="HTML5" />
  <img src="https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white" alt="CSS3" />
  <img src="https://img.shields.io/badge/Apache-XAMPP-D22128?style=for-the-badge&logo=apache&logoColor=white" alt="Apache" />
</p>

[Tentang Project](#-tentang-project) •
[Preview Aplikasi](#-application-preview) •
[Fitur Utama](#-fitur-utama) •
[Arsitektur](#-arsitektur-sistem) •
[Getting Started](#-getting-started)

</div>

---

## 📖 Tentang Project

**Sistem Informasi HMJTEKINFO (Project PBL)** adalah aplikasi web terintegrasi yang dikembangkan untuk mendukung publikasi informasi dan tata kelola operasional **Himpunan Mahasiswa Jurusan Teknologi Informasi (HMJ-TEKINFO) Politeknik Negeri Padang**.

Aplikasi ini menghubungkan dua sisi utama dalam satu platform:
1. **Portal Publik**, sebagai pusat informasi resmi bagi mahasiswa dan masyarakat kampus (profil organisasi, sejarah, struktur pengurus, agenda kegiatan, galeri dokumentasi, *Wish Wall*, kontak, serta pendaftaran anggota baru).
2. **Dashboard Manajemen**, sebagai sistem administrasi internal untuk mengelola data anggota, kegiatan, absensi, pengumuman, galeri, pesan masuk, rekrutmen, dan hak akses pengguna.

---

## 🎯 Tujuan Pengembangan

- **Sentralisasi Informasi Organisasi** — Menyediakan sumber informasi resmi yang mudah diakses mengenai profil, struktur kepengurusan, dan program kerja HMJ-TEKINFO.
- **Digitalisasi Administrasi Internal** — Menggantikan pencatatan manual pada pengelolaan data anggota, kegiatan, absensi, dan rekrutmen pengurus.
- **Interaksi & Transparansi** — Membuka ruang aspirasi mahasiswa melalui fitur *Wish Wall* dan formulir pesan kontak yang terhubung langsung ke dashboard admin.
- **Keamanan & Akses Terkontrol** — Menerapkan autentikasi berbasis sesi, *Role-Based Access Control* (RBAC), *CSRF protection*, dan *prepared statements*.

---

## 📸 Application Preview

### 🏠 Halaman Utama (Landing Page)

![Halaman Utama HMJTKINFO](./assets/tampilan/hero.png)

> **Beranda (Hero Section)** — Menampilkan identitas HMJ-TEKINFO Politeknik Negeri Padang dengan slogan *Loyalitas Tanpa Batas*, foto kebersamaan pengurus, indikator statistik organisasi, serta akses cepat menuju Visi & Misi, Struktur Pengurus, dan Wish Wall.

---

### 🌐 Portal Publik & Informasi Organisasi

| Tentang HMJTEKINFO | Struktur Organisasi |
| :---: | :---: |
| ![Halaman Tentang HMJTEKINFO](./assets/tampilan/about.png) | ![Halaman Struktur Organisasi](./assets/tampilan/struktur.png) |
| Menampilkan profil dan linimasa sejarah pendirian organisasi Jurusan Teknologi Informasi Politeknik Negeri Padang. | Menampilkan jajaran pengurus aktif (Ketua Umum, Wakil Ketua Umum, dan bidang strategis) beserta foto dan angkatan. |

| Daftar & Arsip Kegiatan | Galeri Dokumentasi |
| :---: | :---: |
| ![Halaman Daftar Kegiatan](./assets/tampilan/kegiatan.png) | ![Halaman Galeri Dokumentasi](./assets/tampilan/galery.png) |
| Menampilkan riwayat dan jadwal kegiatan lengkap dengan kategori, tanggal pelaksanaan, lokasi, dan status kegiatan. | Menampilkan koleksi dokumentasi foto dari berbagai kegiatan dan momen penting HMJ-TEKINFO. |

---

### 💬 Interaksi Mahasiswa, Autentikasi & Dashboard Admin

| Wish Wall (Ruang Aspirasi & Doa) | Halaman Masuk (Login) |
| :---: | :---: |
| ![Halaman Wish Wall](./assets/tampilan/wish.png) | ![Halaman Login](./assets/tampilan/login.png) |
| Papan catatan interaktif bagi mahasiswa untuk menyematkan pesan, doa, dan harapan positif untuk kemajuan jurusan. | Gerbang autentikasi pengguna dengan proteksi CSRF, opsi ingat sesi, serta tautan menuju pendaftaran akun baru. |

#### Dashboard Administrator

![Dashboard Admin HMJTKINFO](./assets/tampilan/dashboard.png)

> **Dashboard Administrator** — Panel kontrol terpusat dengan ringkasan statistik (Total Pengguna, Anggota Aktif, Total Kegiatan, Tingkat Kehadiran), jadwal kegiatan mendatang, dan menu Aksi Cepat.

---

## ✨ Fitur Utama

### Portal Publik
- **Beranda & Profil Organisasi** — Hero section, statistik organisasi, sejarah, visi, dan misi.
- **Struktur Kepengurusan** — Tampilan hierarki pengurus aktif berdasarkan jabatan dan bidang.
- **Informasi Kegiatan** — Daftar kegiatan mendatang dan arsip kegiatan terlaksana.
- **Galeri Dokumentasi** — Galeri foto kegiatan organisasi.
- **Wish Wall** — Ruang aspirasi dan harapan mahasiswa dalam tampilan kartu interaktif.
- **Pendaftaran Anggota (Open Recruitment)** — Formulir pendaftaran online lengkap dengan unggah berkas PDF.
- **Kontak & Pesan** — Formulir pengiriman pesan dari pengunjung yang tersimpan ke database.

### Dashboard & Administrasi
- **Ringkasan Statistik & Aksi Cepat** — Monitoring total pengguna, anggota aktif, total kegiatan, dan tingkat kehadiran.
- **Manajemen Anggota (CRUD)** — Pengelolaan data anggota, jabatan, divisi, angkatan, status, dan foto profil.
- **Manajemen Kegiatan (CRUD)** — Pembuatan, pembaruan, dan penghapusan agenda kegiatan beserta poster/gambar.
- **Sistem Absensi Kegiatan** — Pencatatan kehadiran anggota (`hadir`, `tidak_hadir`, `izin`) per kegiatan.
- **Manajemen Pengumuman (CRUD)** — Publikasi pengumuman dengan status *draft/published* dan fitur *pin*.
- **Manajemen Galeri** — Unggah dan hapus dokumentasi foto kegiatan.
- **Manajemen Rekrutmen & Pesan Masuk** — Peninjauan berkas pendaftar anggota baru dan pesan dari halaman kontak.
- **Manajemen Pengguna & Profil** — Pengelolaan akun pengguna, peran (*role*), pembaruan profil, dan ubah kata sandi.

### Keamanan & Utilitas
- **CSRF Protection** pada seluruh form `POST`.
- **Password Hashing** menggunakan `password_hash()` (bcrypt) dan `password_verify()`.
- **Prepared Statements (MySQLi)** untuk mencegah *SQL Injection*.
- **XSS Prevention** dengan sanitasi input dan `htmlspecialchars()`.
- **Activity Logging** untuk mencatat riwayat aktivitas pengguna di sistem.

---

## 👥 Role dan Hak Akses

Sistem menerapkan *Role-Based Access Control* (RBAC) melalui middleware `Auth` (`middleware/Auth.php`):

| Role | Hak Akses & Kemampuan |
| :--- | :--- |
| **Pengunjung (Guest)** | Mengakses seluruh halaman publik (Beranda, Tentang, Struktur, Kegiatan, Galeri, Wish Wall, Kontak), mengirim pesan/aspirasi, mendaftar *Open Recruitment*, serta melakukan Login/Registrasi akun. |
| **Pengguna Terdaftar (`user`)** | Mengakses halaman dashboard dasar, melihat status keanggotaan/pendaftaran (`dashboard/user/status.php`), dan mengelola profil akun pribadi (`dashboard/profile.php`). |
| **Administrator (`admin`)** | Memiliki akses penuh terhadap seluruh modul manajemen di dashboard: CRUD Anggota, Kegiatan, Absensi, Pengumuman, Galeri, Rekrutmen, Pesan Masuk, dan Manajemen Pengguna. |

---

## 🛠️ Technology Stack

| Kategori | Teknologi |
| :--- | :--- |
| **Backend** | PHP 7.4+ (Native PHP, Modular / MVC-style Architecture) |
| **Database** | MySQL 5.7+ / MariaDB (`mysqli` extension dengan Prepared Statements) |
| **Frontend** | HTML5, CSS3 (Custom Styling), Bootstrap 5.3.2 |
| **Ikon & Tipografi** | Bootstrap Icons 1.11.1, Google Fonts (`Outfit` & `Plus Jakarta Sans`) |
| **Web Server** | Apache (XAMPP) dengan `mod_rewrite` (`.htaccess`) atau PHP Built-in Server |

---

## 🏗️ Arsitektur Sistem

Aplikasi dibangun dengan pendekatan modular berbasis PHP Native yang memisahkan konfigurasi, middleware autentikasi, lapisan model (akses data), serta halaman antarmuka (publik dan dashboard).

```mermaid
flowchart TB
    Client["Browser Pengguna\n(Guest / User / Admin)"]

    subgraph WebApp["Aplikasi Web HMJTEKINFO (PHP Native)"]
        Router["Entry Point & Pages\n(index.php, pages/, auth/)"]
        Dashboard["Modul Dashboard\n(dashboard/*)"]
        Middleware["Auth Middleware\n(middleware/Auth.php)\nSession, RBAC, CSRF, Activity Log"]
        Helpers["Config & Helpers\n(config/config.php, helpers/functions.php)"]
        Models["Data Models\n(User, Member, Event, Attendance,\nAnnouncement, Gallery, Wish,\nMessage, Recruitment)"]
        DBLayer["Database Singleton\n(config/database.php - MySQLi)"]
    end

    subgraph Storage["Penyimpanan"]
        MySQL[("MySQL Database\nhmjtkinfo_db")]
        Uploads["File Storage\n(uploads/members, events,\ngallery, avatars, recruitment)"]
    end

    Client -->|HTTP Request| Router
    Client -->|HTTP Request| Dashboard
    Router --> Helpers
    Dashboard --> Middleware
    Middleware --> Helpers
    Router --> Models
    Dashboard --> Models
    Models --> DBLayer
    DBLayer <--> MySQL
    Dashboard <--> Uploads
    Router --> Uploads
```

---

## 🔄 Alur Penggunaan

```mermaid
sequenceDiagram
    actor Pengunjung
    actor Admin
    participant Portal as Portal Publik
    participant Auth as Auth & Middleware
    participant Dash as Dashboard Admin
    participant DB as MySQL (hmjtkinfo_db)

    Pengunjung->>Portal: Akses Beranda, Struktur, Kegiatan, Galeri
    Portal->>DB: Ambil data publik
    DB-->>Portal: Data organisasi & kegiatan
    Pengunjung->>Portal: Kirim Wish Wall / Pesan / Daftar Rekrutmen
    Portal->>DB: Simpan data & berkas

    Admin->>Auth: Login (Email & Password + CSRF)
    Auth->>DB: Verifikasi akun & role = admin
    DB-->>Auth: Valid (Session dibuat)
    Auth-->>Dash: Arahkan ke Dashboard
    Admin->>Dash: Kelola Anggota, Kegiatan, Absensi, Rekrutmen
    Dash->>DB: Eksekusi CRUD & catat Activity Log
    DB-->>Dash: Konfirmasi perubahan
```

---

## 📁 Struktur Project

```text
pbl/
├── assets/
│   ├── css/                  # Stylesheet utama (style.css, structure.css)
│   ├── img/                  # Aset gambar (logo.png, hero_tech.jpg)
│   └── tampilan/             # Screenshot tampilan aplikasi
├── auth/                     # Autentikasi (login.php, register.php, logout.php)
├── config/
│   ├── config.php            # Konfigurasi aplikasi, BASE_URL, autoloader
│   └── database.php          # Koneksi database MySQLi (Singleton)
├── dashboard/
│   ├── announcements/        # CRUD Pengumuman
│   ├── attendance/           # Manajemen Absensi per kegiatan
│   ├── events/               # CRUD Kegiatan
│   ├── gallery/              # Manajemen Galeri
│   ├── members/              # CRUD Anggota
│   ├── messages/             # Manajemen Pesan Masuk
│   ├── recruitment/          # Peninjauan Pendaftaran Anggota Baru
│   ├── user/                 # Status pengguna terdaftar
│   ├── users/                # Manajemen Pengguna
│   ├── index.php             # Beranda Dashboard
│   └── profile.php           # Pengaturan Profil & Ubah Password
├── database/
│   ├── hmjtkinfo_db.sql      # Dump database lengkap
│   └── schema.sql            # Skema struktur tabel dasar
├── helpers/
│   └── functions.php         # Fungsi utilitas (flash, CSRF, sanitasi, upload)
├── layouts/                  # Template header & footer (publik & dashboard)
├── middleware/
│   └── Auth.php              # Proteksi login, role admin, CSRF, activity log
├── models/                   # Model data (User, Member, Event, Attendance, dll.)
├── pages/
│   ├── recruitment/          # Halaman informasi & form pendaftaran anggota
│   ├── about.php             # Halaman Tentang Kami
│   ├── contact.php           # Halaman Kontak
│   ├── events.php            # Halaman Daftar Kegiatan
│   ├── gallery.php           # Halaman Galeri
│   ├── structure.php         # Halaman Struktur Organisasi
│   ├── wish.php              # Halaman Wish Wall
│   └── 404.php               # Halaman Error 404
├── uploads/                  # Direktori penyimpanan file unggahan
├── .htaccess                 # Konfigurasi Apache
├── index.php                 # Halaman Utama (Landing Page)
└── README.md                 # Dokumentasi Project
```

---

## 🚀 Getting Started

### Prasyarat
- **PHP** versi 7.4 atau lebih baru (disarankan PHP 8.x)
- **MySQL** 5.7+ / MariaDB
- **Apache** dengan `mod_rewrite` (disarankan menggunakan **XAMPP**)

### Langkah Instalasi

1. **Clone atau salin repository** ke direktori web server Anda:
   ```bash
   git clone <url-repository> pbl
   ```
   Letakkan folder `pbl` di dalam `htdocs/` (misalnya `C:\xampp\htdocs\pbl` atau `D:\xampp\htdocs\pbl`).

2. **Jalankan layanan Apache & MySQL** melalui XAMPP Control Panel.

3. **Buat dan import database**:
   - Buka phpMyAdmin di `http://localhost/phpmyadmin`.
   - Buat database baru dengan nama `hmjtkinfo_db`.
   - Import file `database/hmjtkinfo_db.sql` (untuk data lengkap) atau `database/schema.sql` (untuk skema awal).

4. **Sesuaikan konfigurasi database** (jika berbeda dari default) pada file `config/database.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'hmjtkinfo_db');
   ```
   > *Catatan:* `BASE_URL` di `config/config.php` sudah dikonfigurasi untuk mendeteksi secara otomatis baik saat dijalankan melalui subfolder `/pbl` di Apache XAMPP maupun melalui PHP Built-in Server.

5. **Akses aplikasi di browser**:
   - **Landing Page**: `http://localhost/pbl`
   - **Halaman Login**: `http://localhost/pbl/auth/login.php`
   - **Dashboard Admin**: `http://localhost/pbl/dashboard`

   *Alternatif menggunakan PHP Built-in Server (pastikan MySQL tetap aktif):*
   ```bash
   php -S localhost:8000
   ```
   Lalu buka `http://localhost:8000`.

### Akun Default (Seed Database)
- **Email**: `admin@hmjtkinfo.com`
- **Password**: `password` *(pada `schema.sql` default hash Laravel `password` / atau sesuaikan melalui `create_admin.php` jika diperlukan)*

---

## 🧪 Testing & Quality Assurance

Saat ini project belum dilengkapi *automated test suite* (seperti PHPUnit atau Pest). Verifikasi kualitas dilakukan melalui:
- **Pengujian Fungsional Manual** pada seluruh alur utama (autentikasi, proteksi role admin/user, CRUD setiap modul dashboard, unggah berkas, serta tampilan responsif desktop & mobile).
- **Script Pengecekan Data Dasar** yang tersedia pada root project (`check_members.php` dan `list_members.php`) untuk memverifikasi keterhubungan database dan ketersediaan data anggota.

---

## 👨‍💻 Contributors

Terima kasih kepada kontributor yang terlibat dalam pengembangan project ini:

- **Haifa Hafitriyanti**
- **a00984726-blip**

---

## 🎓 Academic Project

Project ini dikembangkan sebagai bagian dari **Project Based Learning (PBL)** — Semester 3, Jurusan Teknologi Informasi, **Politeknik Negeri Padang**.

---

<div align="center">
  <sub>Dibuat untuk <b>HMJ-TEKINFO Politeknik Negeri Padang</b> • Loyalitas Tanpa Batas</sub>
</div>
