# Web Sekolah SMA Harapan

Portal web modern untuk manajemen data siswa dengan sistem login terpisah untuk Admin dan Siswa.

## Fitur

- ✅ **Login Admin** - Sistem autentikasi untuk administrator
- ✅ **Login Siswa** - Sistem autentikasi untuk siswa menggunakan NISN
- ✅ **Dashboard Admin** - Statistik dan ringkasan data siswa
- ✅ **Dashboard Siswa** - Portal publik untuk siswa
- ✅ **Database Terstruktur** - Database MySQL yang jelas dan terorganisir
- ✅ **Desain Modern** - UI/UX yang modern dan responsif

## Instalasi

### 1. Persyaratan

- XAMPP (PHP 7.4+ dan MySQL)
- Web browser modern

### 2. Setup Database

1. Buka phpMyAdmin di browser: `http://localhost/phpmyadmin`
2. Import file database: `data/database.sql`
3. Atau jalankan SQL secara manual melalui phpMyAdmin

### 3. Konfigurasi Database

Edit file `config.php` jika diperlukan (default sudah sesuai untuk XAMPP):

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'sma_harapan_portal');
```

### 4. Akses Website

- **Admin Login**: `http://localhost/web-sekolah/admin/login.php`
  - Username: `adminsekolah`
  - Password: `admin1234`

- **Siswa Login**: `http://localhost/web-sekolah/user/login.php`
  - Username: Nama lengkap (contoh: `Nadin Ramadhani`)
  - Password: NISN 10 digit (contoh: `0045627810`)

## Struktur Database

### Tabel Utama

1. **admins** - Data administrator
2. **students** - Data siswa lengkap
3. **guardians** - Data wali/orang tua siswa
4. **achievements** - Data prestasi siswa

### Data Siswa Contoh

| Nama | NISN | Kelas | Program |
|------|------|-------|---------|
| Nadin Ramadhani | 0045627810 | X IPA 2 | Matematika |
| Alvaro Pradipta | 0045612218 | XI IPS 1 | Akuntansi |
| Maureen Nathania | 0045618999 | XII IPA 1 | Biologi |
| Javier Putra | 0045633301 | X IPS 3 | Sosiologi |
| Caitlyn Aurora | 0045512344 | XII IPS 2 | Bahasa |

## Struktur File

```
web-sekolah/
├── admin/
│   ├── login.php          # Login admin
│   ├── index.php           # Dashboard admin
│   ├── logout.php          # Logout admin
│   └── assets/
├── user/
│   ├── login.php           # Login siswa
│   ├── index.php           # Dashboard siswa
│   ├── logout.php          # Logout siswa
│   └── assets/
├── data/
│   └── database.sql        # File SQL database
├── config.php              # Konfigurasi database
└── README.md               # Dokumentasi
```

## Keamanan

- ✅ Password admin di-hash menggunakan bcrypt
- ✅ Password siswa di-hash menggunakan SHA256
- ✅ Prepared statements untuk mencegah SQL Injection
- ✅ Session management untuk autentikasi
- ✅ Input validation dan sanitization

## Teknologi

- **Backend**: PHP 7.4+
- **Database**: MySQL
- **Frontend**: HTML5, CSS3, Bootstrap 5.3
- **JavaScript**: Vanilla JS

## Catatan

- Pastikan session PHP berfungsi dengan baik
- File `config.php` harus dapat diakses dari folder admin dan user
- Database harus di-import sebelum menggunakan aplikasi
- Default password admin: `admin1234` (ubah setelah instalasi)

## Support

Untuk bantuan atau pertanyaan, hubungi:
- Email: it.support@smaharapan.sch.id
- BK: bk@smaharapan.sch.id

---

© 2026 SMA Harapan. All rights reserved.

