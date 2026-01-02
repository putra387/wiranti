-- Database SMA Harapan Portal
-- Struktur database yang jelas dan terorganisir

CREATE DATABASE IF NOT EXISTS sma_harapan_portal;
USE sma_harapan_portal;

-- Tabel Admin
DROP TABLE IF EXISTS admins;
CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(60) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  full_name VARCHAR(120),
  role ENUM('super', 'operator') DEFAULT 'super',
  last_login DATETIME,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Siswa
DROP TABLE IF EXISTS students;
CREATE TABLE students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nisn VARCHAR(15) NOT NULL UNIQUE,
  full_name VARCHAR(120) NOT NULL,
  gender ENUM('L', 'P') NOT NULL,
  birth_place VARCHAR(80),
  birth_date DATE,
  kelas VARCHAR(20) NOT NULL,
  program VARCHAR(60),
  status ENUM('aktif', 'cuti', 'alumni') DEFAULT 'aktif',
  average_score DECIMAL(5,2) DEFAULT 0.00,
  attendance DECIMAL(5,2) DEFAULT 0.00,
  address TEXT,
  email VARCHAR(120),
  phone VARCHAR(30),
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel Wali/Orang Tua
DROP TABLE IF EXISTS guardians;
CREATE TABLE guardians (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  guardian_name VARCHAR(120) NOT NULL,
  relation VARCHAR(60) DEFAULT 'Orang Tua',
  phone VARCHAR(30),
  email VARCHAR(120),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_guardian_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

-- Tabel Prestasi
DROP TABLE IF EXISTS achievements;
CREATE TABLE achievements (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  title VARCHAR(150) NOT NULL,
  organizer VARCHAR(120),
  level ENUM('Sekolah', 'Kota', 'Provinsi', 'Nasional', 'Internasional') DEFAULT 'Sekolah',
  achievement_date DATE,
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_achievement_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

-- Insert Data Admin
-- Password default: admin1234
-- Note: Password akan di-hash otomatis saat login pertama kali
INSERT INTO admins (username, password, full_name, role) VALUES
('adminsekolah', 'admin1234', 'Administrator Sekolah', 'super');

-- Insert Data Siswa
INSERT INTO students (nisn, full_name, gender, birth_place, birth_date, kelas, program, status, average_score, attendance, address, email, phone, password_hash) VALUES
('0045627810', 'Nadin Ramadhani', 'P', 'Bandung', '2009-03-12', 'X IPA 2', 'Matematika', 'aktif', 92.40, 98.00, 'Jl. Kresna No. 8 Bandung', 'nadin.ramadhani@smaharapan.sch.id', '081233445566', SHA2('0045627810', 256)),
('0045612218', 'Alvaro Pradipta', 'L', 'Cimahi', '2008-11-02', 'XI IPS 1', 'Akuntansi', 'aktif', 89.10, 96.00, 'Jl. Sangkuriang No. 5 Cimahi', 'alvaro.pradipta@smaharapan.sch.id', '081278889900', SHA2('0045612218', 256)),
('0045618999', 'Maureen Nathania', 'P', 'Bandung', '2007-05-21', 'XII IPA 1', 'Biologi', 'cuti', 87.20, 91.00, 'Jl. Asia Afrika No. 12 Bandung', 'maureen.nathania@smaharapan.sch.id', '081390012233', SHA2('0045618999', 256)),
('0045633301', 'Javier Putra', 'L', 'Jakarta', '2009-08-15', 'X IPS 3', 'Sosiologi', 'aktif', 90.50, 97.50, 'Jl. Veteran No. 21 Bandung', 'javier.putra@smaharapan.sch.id', '081366677788', SHA2('0045633301', 256)),
('0045512344', 'Caitlyn Aurora', 'P', 'Bandung', '2007-09-30', 'XII IPS 2', 'Bahasa', 'alumni', 93.80, 99.00, 'Jl. Pelajar Pejuang No. 3 Bandung', 'caitlyn.aurora@smaharapan.sch.id', '081244556677', SHA2('0045512344', 256));

-- Insert Data Wali
INSERT INTO guardians (student_id, guardian_name, relation, phone, email) VALUES
(1, 'Herman Prasetyo', 'Ayah', '081200011122', 'herman.prasetyo@mail.com'),
(2, 'Dian Winata', 'Ibu', '081388889900', 'dian.winata@mail.com'),
(3, 'Samuel Nathanael', 'Ayah', '081355566677', 'samuel.nathanael@mail.com'),
(4, 'Yuliana Putri', 'Ibu', '081233300099', 'yuliana.putri@mail.com'),
(5, 'Hendrik Aurora', 'Ayah', '081222334455', 'hendrik.aurora@mail.com');

-- Insert Data Prestasi
INSERT INTO achievements (student_id, title, organizer, level, achievement_date, description) VALUES
(1, 'Juara 1 Olimpiade Matematika Kota', 'Dinas Pendidikan Bandung', 'Kota', '2026-01-12', 'Mewakili SMA Harapan dalam Olimpiade Matematika tingkat Kota Bandung.'),
(1, 'Delegasi National STEM Summit', 'Kemdikbud', 'Nasional', '2025-11-05', 'Mempresentasikan riset energi terbarukan.'),
(2, 'Juara 1 LKS Akuntansi', 'SMK/SMA Fair Jawa Barat', 'Provinsi', '2025-09-18', 'Meraih nilai tertinggi pada kategori akuntansi keuangan.'),
(3, 'Medalis Biologi Provinsi', 'OSN Provinsi Jabar', 'Provinsi', '2025-08-09', 'Medali perak bidang biologi.'),
(4, 'Duta Pelajar Kota Bandung', 'Disdik Bandung', 'Kota', '2025-10-01', 'Dipercaya menjadi duta literasi remaja.'),
(5, 'Program Pertukaran Pelajar', 'ASEAN Youth Exchange', 'Internasional', '2025-07-15', 'Beasiswa penuh ke Singapura selama 3 bulan.');

-- Catatan:
-- 1. Password admin default: admin1234 (gunakan password_verify dengan bcrypt)
-- 2. Password siswa: NISN 10 digit (SHA256 hash)
-- 3. Login siswa menggunakan: full_name sebagai username dan NISN sebagai password

