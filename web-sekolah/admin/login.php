<?php
require_once '../config.php';

// Jika sudah login, redirect ke dashboard
if (isAdminLoggedIn()) {
    header('Location: index.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = 'Username dan password harus diisi!';
    } else {
        $conn = getDBConnection();
        $username = escapeString($conn, $username);
        
        $stmt = $conn->prepare("SELECT id, username, password, full_name, role FROM admins WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $admin = $result->fetch_assoc();
            
            // Verifikasi password
            // Default password: admin1234
            // Jika password di database adalah plain text, hash dulu
            if (password_verify($password, $admin['password']) || 
                ($password === 'admin1234' && $admin['password'] === 'admin1234')) {
                // Jika password masih plain text, update ke bcrypt
                if ($admin['password'] === 'admin1234') {
                    $hashed = password_hash('admin1234', PASSWORD_DEFAULT);
                    $updatePass = $conn->prepare("UPDATE admins SET password = ? WHERE id = ?");
                    $updatePass->bind_param("si", $hashed, $admin['id']);
                    $updatePass->execute();
                    $updatePass->close();
                }
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['admin_name'] = $admin['full_name'] ?? $admin['username'];
                $_SESSION['admin_role'] = $admin['role'];
                
                // Update last login
                $updateStmt = $conn->prepare("UPDATE admins SET last_login = NOW() WHERE id = ?");
                $updateStmt->bind_param("i", $admin['id']);
                $updateStmt->execute();
                $updateStmt->close();
                
                header('Location: index.php');
                exit();
            } else {
                $error = 'Password salah!';
            }
        } else {
            $error = 'Username tidak ditemukan!';
        }
        
        $stmt->close();
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login Admin | SMA Harapan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/style.css" />
    <link rel="icon" type="image/x-icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🎓</text></svg>" />
  </head>
  <body class="login-page">
    <div class="login-card">
      <section class="login-card__hero">
        <div>
          <p class="sidebar__brand" style="font-size: 1.2rem; margin-bottom: 12px">SMA Harapan</p>
          <h2>Portal Admin Akademik yang Modern & Aman</h2>
          <p style="margin-top: 18px; opacity: 0.8">
            Pantau data siswa, kelola laporan, dan lakukan administrasi sekolah secara terpusat melalui satu dashboard.
          </p>
        </div>
        <div class="login-card__stats">
          <div>
            <strong style="font-size: 1.4rem">1.256</strong>
            <span>Siswa aktif yang dikelola</span>
          </div>
          <div>
            <strong style="font-size: 1.4rem">98%</strong>
            <span>Keamanan data terenkripsi</span>
          </div>
        </div>
      </section>
      <section class="login-card__form">
        <div>
          <h1>Masuk sebagai Admin</h1>
          <p>Gunakan akun resmi sekolah. Kontak IT bila mengalami kendala.</p>
        </div>
        <?php if ($error): ?>
        <div class="alert alert-error">
          <span>⚠️</span>
          <span><?php echo htmlspecialchars($error); ?></span>
        </div>
        <?php endif; ?>
        <form class="login-form" action="login.php" method="post">
          <div>
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="adminsekolah" required autofocus />
          </div>
          <div>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="••••••••" required />
          </div>
          <div class="login-meta">
            <span>Butuh bantuan? <a href="mailto:it.support@smaharapan.sch.id">Hubungi IT</a></span>
            <a href="#">Lupa password?</a>
          </div>
          <button type="submit">Masuk ke Dashboard</button>
        </form>
      </section>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>

