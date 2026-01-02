# Panduan Instalasi Cepat

## Langkah 1: Setup Database

1. Buka **phpMyAdmin**: `http://localhost/phpmyadmin`
2. Klik tab **Import**
3. Pilih file: `data/database.sql`
4. Klik **Go** untuk import

**ATAU** copy-paste isi file `data/database.sql` ke tab **SQL** di phpMyAdmin dan klik **Go**

## Langkah 2: Verifikasi Konfigurasi

Pastikan file `config.php` sudah benar (default XAMPP):
- Host: `localhost`
- User: `root`
- Password: (kosong)
- Database: `sma_harapan_portal`

## Langkah 3: Test Login

### Login Admin
- URL: `http://localhost/web-sekolah/admin/login.php`
- Username: `adminsekolah`
- Password: `admin1234`

### Login Siswa
- URL: `http://localhost/web-sekolah/user/login.php`
- Username: `Nadin Ramadhani` (nama lengkap)
- Password: `0045627810` (NISN 10 digit)

## Data Siswa untuk Testing

| Nama Lengkap | NISN | Kelas |
|--------------|------|-------|
| Nadin Ramadhani | 0045627810 | X IPA 2 |
| Alvaro Pradipta | 0045612218 | XI IPS 1 |
| Maureen Nathania | 0045618999 | XII IPA 1 |
| Javier Putra | 0045633301 | X IPS 3 |
| Caitlyn Aurora | 0045512344 | XII IPS 2 |

## Troubleshooting

### Error: "Koneksi gagal"
- Pastikan MySQL di XAMPP sudah running
- Cek konfigurasi di `config.php`

### Error: "Table doesn't exist"
- Pastikan database sudah di-import
- Cek nama database: `sma_harapan_portal`

### Password admin tidak bekerja
- Pastikan menggunakan: `admin1234`
- Password akan di-hash otomatis saat login pertama

### Session tidak bekerja
- Pastikan folder `C:\xampp\tmp` ada dan writable
- Cek `php.ini` untuk setting session

## Catatan Penting

⚠️ **Ubah password admin setelah instalasi pertama!**
⚠️ **Jangan gunakan di production tanpa konfigurasi keamanan tambahan!**

