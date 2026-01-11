# HMJTKINFO - Website Himpunan Mahasiswa Jurusan Teknik Informatika

Website resmi untuk Himpunan Mahasiswa Jurusan Teknik Informatika dengan fitur manajemen anggota, kegiatan, dan absensi.

## 🚀 Fitur

### Landing Page
- ✅ Beranda dengan hero section dan statistik
- ✅ Tentang Kami (Visi, Misi, Nilai)
- ✅ Struktur Organisasi
- ✅ Daftar Kegiatan
- ✅ Galeri Foto
- ✅ Halaman Kontak

### Autentikasi
- ✅ Login dengan email dan password
- ✅ Register untuk anggota baru
- ✅ Logout dengan session destroy
- ✅ CSRF Protection

### Dashboard Admin
- ✅ Dashboard dengan statistik dan quick actions
- ✅ CRUD Anggota dengan foto profil
- ✅ CRUD Kegiatan/Event
- ✅ Sistem Absensi per kegiatan
- ✅ CRUD Pengumuman dengan fitur pin
- ✅ Manajemen Galeri
- ✅ Manajemen Pengguna
- ✅ Profil pengguna dengan ubah password

### Middleware & Security
- ✅ Role-based access (Admin/User)
- ✅ CSRF Token Protection
- ✅ Password Hashing dengan bcrypt
- ✅ Input Sanitization
- ✅ Session Management

## 📋 Requirements

- PHP 7.4 atau lebih tinggi
- MySQL 5.7 atau lebih tinggi
- Apache dengan mod_rewrite
- XAMPP (recommended)

## 🛠️ Instalasi

### 1. Clone/Download Project
Letakkan folder project di `c:\xampp\htdocs\pbl`

### 2. Buat Database
1. Buka phpMyAdmin: http://localhost/phpmyadmin
2. Buat database baru dengan nama `hmjtkinfo_db`
3. Import file `database/schema.sql`

Atau jalankan query berikut di phpMyAdmin:
```sql
CREATE DATABASE hmjtkinfo_db;
USE hmjtkinfo_db;
-- kemudian import schema.sql
```

### 3. Konfigurasi Database
Edit file `config/database.php` jika diperlukan:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'hmjtkinfo_db');
```

### 4. Akses Website
- Landing Page: http://localhost/pbl
- Login: http://localhost/pbl/auth/login.php
- Dashboard: http://localhost/pbl/dashboard

## 👤 Akun Default

### Admin
- Email: `admin@hmjtkinfo.com`
- Password: `password`

## 📁 Struktur Project

```
pbl/
├── assets/
│   └── css/
│       └── style.css          # Main stylesheet
├── auth/
│   ├── login.php              # Login page
│   ├── register.php           # Register page
│   └── logout.php             # Logout handler
├── config/
│   ├── config.php             # Main configuration
│   └── database.php           # Database connection
├── dashboard/
│   ├── index.php              # Dashboard home
│   ├── profile.php            # User profile
│   ├── members/               # Members CRUD
│   ├── events/                # Events CRUD
│   ├── attendance/            # Attendance management
│   ├── announcements/         # Announcements CRUD
│   ├── gallery/               # Gallery management
│   └── users/                 # Users management
├── database/
│   └── schema.sql             # Database schema
├── helpers/
│   └── functions.php          # Helper functions
├── layouts/
│   ├── header.php             # Public header
│   ├── footer.php             # Public footer
│   ├── dashboard_header.php   # Dashboard header
│   └── dashboard_footer.php   # Dashboard footer
├── middleware/
│   └── Auth.php               # Authentication middleware
├── models/
│   ├── User.php               # User model
│   ├── Member.php             # Member model
│   ├── Event.php              # Event model
│   ├── Attendance.php         # Attendance model
│   ├── Announcement.php       # Announcement model
│   └── Gallery.php            # Gallery model
├── pages/
│   ├── about.php              # About page
│   ├── structure.php          # Organization structure
│   ├── events.php             # Events list
│   ├── gallery.php            # Gallery page
│   ├── contact.php            # Contact page
│   └── 404.php                # 404 error page
├── uploads/
│   ├── members/               # Member photos
│   ├── events/                # Event images
│   ├── gallery/               # Gallery images
│   └── avatars/               # User avatars
├── .htaccess                  # Apache configuration
├── index.php                  # Landing page
└── README.md                  # Documentation
```

## 🎨 Tema Warna

Website menggunakan tema **Putih dan Orange**:

- Primary: `#F97316` (Orange)
- Primary Light: `#FB923C`
- Primary Dark: `#EA580C`
- Secondary: `#1E293B` (Dark slate)
- Background: `#F8FAFC` (Light gray)
- White: `#FFFFFF`

## 🔧 Teknologi

- **Backend**: PHP Native (MVC Pattern)
- **Database**: MySQL
- **Frontend**: Bootstrap 5.3
- **Icons**: Bootstrap Icons
- **Font**: Inter (Google Fonts)

## 📝 Fitur Tambahan yang Diimplementasikan

1. **Activity Logging** - Mencatat semua aktivitas pengguna
2. **Flash Messages** - Notifikasi feedback untuk user
3. **Pagination** - Untuk list data yang banyak
4. **Search & Filter** - Pencarian dan filter data
5. **File Upload** - Upload foto dengan validasi
6. **Responsive Design** - Mobile-friendly
7. **Dark Sidebar** - Dashboard dengan sidebar modern
8. **Statistics Cards** - Visualisasi data dashboard
9. **Time Ago** - Format waktu relatif (misal: "5 menit yang lalu")
10. **Status Badges** - Badge berwarna untuk status

## 🔒 Security Features

- Password hashing dengan `password_hash()` dan `password_verify()`
- CSRF Token pada semua form
- SQL Injection prevention dengan prepared statements
- XSS prevention dengan `htmlspecialchars()`
- Input sanitization
- Session-based authentication
- Role-based access control

## 📱 Responsive Breakpoints

- Desktop: > 992px
- Tablet: 768px - 991px
- Mobile: < 768px

## 🤝 Kontribusi

Silakan fork repository ini dan buat pull request untuk kontribusi.

## 📄 License

MIT License - Free to use for any purpose.

---

Dibuat dengan ❤️ untuk HMJTKINFO
