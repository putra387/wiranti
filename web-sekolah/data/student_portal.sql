CREATE DATABASE IF NOT EXISTS sma_harapan_portal;
USE sma_harapan_portal;

DROP TABLE IF EXISTS student_accounts;

CREATE TABLE student_accounts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_name VARCHAR(120) NOT NULL,
  nisn VARCHAR(15) NOT NULL UNIQUE,
  kelas VARCHAR(20),
  program VARCHAR(60),
  status ENUM('aktif', 'cuti', 'alumni') DEFAULT 'aktif',
  email VARCHAR(120),
  password_hash CHAR(64) NOT NULL,
  password_hint VARCHAR(160),
  last_login DATETIME,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO student_accounts (student_name, nisn, kelas, program, status, email, password_hash, password_hint)
VALUES
('Nadin Ramadhani', '0045627810', 'X IPA 2', 'Matematika', 'aktif', 'nadin.ramadhani@smaharapan.sch.id', SHA2('0045627810', 256), 'Gunakan NISN 10 digit sebagai password'),
('Alvaro Pradipta', '0045612218', 'XI IPS 1', 'Akuntansi', 'aktif', 'alvaro.pradipta@smaharapan.sch.id', SHA2('0045612218', 256), 'Password mengikuti NISN'),
('Maureen Nathania', '0045618999', 'XII IPA 1', 'Biologi', 'cuti', 'maureen.nathania@smaharapan.sch.id', SHA2('0045618999', 256), 'Password = NISN'),
('Javier Putra', '0045633301', 'X IPS 3', 'Sosiologi', 'aktif', 'javier.putra@smaharapan.sch.id', SHA2('0045633301', 256), 'Gunakan NISN sesuai kartu pelajar'),
('Caitlyn Aurora', '0045512344', 'XII IPS 2', 'Bahasa', 'alumni', 'caitlyn.aurora@smaharapan.sch.id', SHA2('0045512344', 256), 'Default password berupa NISN');

-- Catatan:
-- - Simpan hash password ini saat melakukan autentikasi backend.
-- - Validasi login siswa cukup dengan mencocokkan nama + NISN (hash).
-- - Hubungkan tabel ini dengan tabel akademik lain menggunakan NISN.

