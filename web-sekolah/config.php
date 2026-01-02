<?php
/**
 * Konfigurasi Database SMA Harapan Portal
 * File ini berisi koneksi database dan fungsi-fungsi helper
 */

// Konfigurasi Database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'sma_harapan_portal');

// Mulai session jika belum dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Koneksi ke Database
 */
function getDBConnection() {
    try {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        if ($conn->connect_error) {
            die("Koneksi gagal: " . $conn->connect_error);
        }
        
        $conn->set_charset("utf8mb4");
        return $conn;
    } catch (Exception $e) {
        die("Error koneksi database: " . $e->getMessage());
    }
}

/**
 * Cek apakah admin sudah login
 */
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']) && isset($_SESSION['admin_username']);
}

/**
 * Cek apakah siswa sudah login
 */
function isStudentLoggedIn() {
    return isset($_SESSION['student_id']) && isset($_SESSION['student_name']);
}

/**
 * Redirect jika admin belum login
 */
function requireAdminLogin() {
    if (!isAdminLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

/**
 * Redirect jika siswa belum login
 */
function requireStudentLogin() {
    if (!isStudentLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

/**
 * Escape string untuk mencegah SQL Injection
 */
function escapeString($conn, $string) {
    return $conn->real_escape_string($string);
}

/**
 * Format tanggal Indonesia
 */
function formatTanggalIndonesia($date) {
    if (empty($date)) return '-';
    
    $bulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];
    
    $timestamp = strtotime($date);
    $tanggal = date('d', $timestamp);
    $bulan_nama = $bulan[(int)date('m', $timestamp)];
    $tahun = date('Y', $timestamp);
    
    return "$tanggal $bulan_nama $tahun";
}

/**
 * Format status badge
 */
function getStatusBadge($status) {
    $badges = [
        'aktif' => '<span class="badge badge-success">Aktif</span>',
        'cuti' => '<span class="badge badge-warning">Cuti</span>',
        'alumni' => '<span class="badge badge-info">Alumni</span>'
    ];
    
    return $badges[$status] ?? '<span class="badge">' . ucfirst($status) . '</span>';
}

?>

