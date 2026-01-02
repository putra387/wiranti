<?php
require_once '../config.php';
requireAdminLogin();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nisn = trim($_POST['nisn'] ?? '');
    $full_name = trim($_POST['full_name'] ?? '');
    $kelas = trim($_POST['kelas'] ?? '');
    $program = trim($_POST['program'] ?? '');
    $status = $_POST['status'] ?? 'aktif';
    
    if (empty($nisn) || empty($full_name) || empty($kelas)) {
        $error = 'NISN, Nama Lengkap, dan Kelas wajib diisi!';
    } else {
        $conn = getDBConnection();
        $nisn = escapeString($conn, $nisn);
        $full_name = escapeString($conn, $full_name);
        $kelas = escapeString($conn, $kelas);
        $program = escapeString($conn, $program);
        $password_hash = hash('sha256', $nisn);
        
        // Check if NISN already exists
        $check = $conn->prepare("SELECT id FROM students WHERE nisn = ?");
        $check->bind_param("s", $nisn);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            $error = 'NISN sudah terdaftar!';
        } else {
            $stmt = $conn->prepare("INSERT INTO students (nisn, full_name, kelas, program, status, password_hash) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $nisn, $full_name, $kelas, $program, $status, $password_hash);
            
            if ($stmt->execute()) {
                $success = 'Data siswa berhasil ditambahkan!';
            } else {
                $error = 'Gagal menambahkan data: ' . $conn->error;
            }
            $stmt->close();
        }
        $check->close();
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Tambah Siswa | Admin SMA Harapan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/style.css" />
  </head>
  <body>
    <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Toggle Menu">☰</button>
    <aside class="sidebar" id="sidebar">
      <div class="sidebar__brand">SMA Harapan</div>
      <nav>
        <ul class="sidebar__nav">
          <li><a href="index.php"><span>Dashboard</span></a></li>
          <li><a href="data-siswa.php"><span>Data Siswa</span></a></li>
          <li><a href="tambah-siswa.php" class="active"><span>Tambah Siswa</span></a></li>
        </ul>
      </nav>
      <div class="sidebar__footer">
        <div class="sidebar__user">
          <div class="sidebar__user-avatar"><?php echo strtoupper(substr($_SESSION['admin_name'], 0, 1)); ?></div>
          <div class="sidebar__user-info">
            <div class="sidebar__user-name"><?php echo htmlspecialchars($_SESSION['admin_name']); ?></div>
            <div class="sidebar__user-role">Administrator</div>
          </div>
        </div>
        <a href="logout.php" class="sidebar__logout">
          <span>Keluar</span>
        </a>
      </div>
    </aside>

    <main class="layout container-fluid">
      <header class="page-header">
        <div>
          <p class="page-title">Tambah Data Siswa Baru</p>
          <p class="text-muted">Masukkan data siswa baru ke dalam sistem.</p>
        </div>
        <div class="page-actions">
          <a class="btn btn-outline" href="data-siswa.php">Kembali</a>
        </div>
      </header>

      <section class="card" style="max-width: 800px;">
        <?php if ($success): ?>
        <div class="alert alert-success">
          <span>✅</span>
          <span><?php echo htmlspecialchars($success); ?></span>
        </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
        <div class="alert alert-error">
          <span>⚠️</span>
          <span><?php echo htmlspecialchars($error); ?></span>
        </div>
        <?php endif; ?>

        <form method="POST" action="tambah-siswa.php" class="form">
          <div class="form-control">
            <label for="nisn">NISN *</label>
            <input type="text" id="nisn" name="nisn" placeholder="0045627810" required maxlength="15" />
          </div>
          
          <div class="form-control">
            <label for="full_name">Nama Lengkap *</label>
            <input type="text" id="full_name" name="full_name" placeholder="Nama Lengkap Siswa" required />
          </div>
          
          <div class="form-control">
            <label for="kelas">Kelas *</label>
            <input type="text" id="kelas" name="kelas" placeholder="X IPA 2" required />
          </div>
          
          <div class="form-control">
            <label for="program">Program</label>
            <input type="text" id="program" name="program" placeholder="Matematika" />
          </div>
          
          <div class="form-control">
            <label for="status">Status</label>
            <select id="status" name="status">
              <option value="aktif">Aktif</option>
              <option value="cuti">Cuti</option>
              <option value="alumni">Alumni</option>
            </select>
          </div>
          
          <div class="form-actions">
            <button type="reset" class="btn btn-outline">Reset</button>
            <button type="submit" class="btn btn-primary">Simpan Data</button>
          </div>
        </form>
      </section>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
      const mobileMenuToggle = document.getElementById('mobileMenuToggle');
      const sidebar = document.getElementById('sidebar');
      if (mobileMenuToggle) {
        mobileMenuToggle.addEventListener('click', () => sidebar.classList.toggle('active'));
        document.addEventListener('click', (e) => {
          if (!sidebar.contains(e.target) && !mobileMenuToggle.contains(e.target)) {
            sidebar.classList.remove('active');
          }
        });
      }
    </script>
  </body>
</html>

