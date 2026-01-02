<?php
require_once '../config.php';

// Jika sudah login, redirect ke dashboard
if (isStudentLoggedIn()) {
    header('Location: index.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    if (empty($username) || empty($password)) {
        $error = 'Nama lengkap dan NISN harus diisi!';
    } else {
        // Validasi NISN harus 10 digit
        if (!preg_match('/^\d{10}$/', $password)) {
            $error = 'NISN harus 10 digit angka!';
        } else {
            $conn = getDBConnection();
            $username = escapeString($conn, $username);
            $password_hash = hash('sha256', $password);
            
            $stmt = $conn->prepare("SELECT id, nisn, full_name, kelas, program, status FROM students WHERE full_name = ? AND password_hash = ?");
            $stmt->bind_param("ss", $username, $password_hash);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows === 1) {
                $student = $result->fetch_assoc();
                
                $_SESSION['student_id'] = $student['id'];
                $_SESSION['student_nisn'] = $student['nisn'];
                $_SESSION['student_name'] = $student['full_name'];
                $_SESSION['student_kelas'] = $student['kelas'];
                $_SESSION['student_program'] = $student['program'];
                $_SESSION['student_status'] = $student['status'];
                
                header('Location: index.php');
                exit();
            } else {
                $error = 'Nama lengkap atau NISN tidak sesuai! Pastikan nama sesuai dengan data sekolah.';
            }
            
            $stmt->close();
            $conn->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login Siswa | SMA Harapan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/style.css" />
    <link rel="icon" type="image/x-icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🎓</text></svg>" />
  </head>
  <body class="user-login">
    <div class="login-student-card">
      <section class="login-student__visual">
        <div class="login-topbar">
          <span class="login-pill">Portal Resmi</span>
          <span style="opacity: 0.85">Tahun ajaran 2026/2027</span>
        </div>
        <div>
          <p class="nav__logo" style="color: #fff; margin-bottom: 12px">SMA Harapan</p>
          <h2>Dashboard belajar yang aktif memantau progresmu setiap hari</h2>
          <p>Terintegrasi dengan nilai rapor, presensi, dan agenda akademik terbaru.</p>
          <ul class="login-feature-list">
            <li>Notifikasi jadwal ujian & kegiatan sekolah</li>
            <li>Rekap nilai otomatis tiap semester</li>
            <li>Akses aman dengan enkripsi standar sekolah</li>
          </ul>
        </div>
        <div class="login-stats">
          <div class="login-stat">
            <strong>1.256</strong>
            <span>Siswa aktif tersinkron</span>
          </div>
          <div class="login-stat">
            <strong>24/7</strong>
            <span>Dukungan pusat data</span>
          </div>
        </div>
      </section>
      <section class="login-student__form">
        <div>
          <span class="login-pill login-pill--muted">Akses Siswa</span>
          <h1>Masuk ke Portal</h1>
          <p>Gunakan nama lengkap (username) dan NISN 10 digit (password) sesuai data sekolah.</p>
        </div>
        <?php if ($error): ?>
        <div class="alert alert-error">
          <span>⚠️</span>
          <span><?php echo htmlspecialchars($error); ?></span>
        </div>
        <?php endif; ?>
        <div class="login-cred-hint">
          <strong>Format kredensial:</strong>
          <p>Username = Nama lengkap (contoh: Nadin Ramadhani)</p>
          <p>Password = NISN (contoh: 0045627810)</p>
        </div>
        <form class="student-login-form" action="login.php" method="post">
          <div>
            <label for="studentName">Username (Nama Lengkap)</label>
            <input type="text" id="studentName" name="username" placeholder="Contoh: Nadin Ramadhani" required autofocus />
          </div>
          <div>
            <label for="studentNisn">Password (NISN)</label>
            <input type="password" id="studentNisn" name="password" placeholder="Masukkan NISN 10 digit" required />
          </div>
          <div class="student-login-meta">
            <span><a href="mailto:bk@smaharapan.sch.id">Hubungi BK</a> jika lupa NISN.</span>
            <span>Keamanan akun dijaga sekolah.</span>
          </div>
          <button type="submit">Masuk Portal Siswa</button>
        </form>
        <p class="login-footer">© 2026 SMA Harapan. Sistem terhubung langsung dengan database akademik.</p>
      </section>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>

