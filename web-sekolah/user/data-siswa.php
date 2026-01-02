<?php
require_once '../config.php';
requireStudentLogin();

$conn = getDBConnection();

// Filter parameters
$search = $_GET['search'] ?? '';
$kelas_filter = $_GET['kelas'] ?? '';

// Build query - hanya siswa dengan prestasi
$where = ["id IN (SELECT DISTINCT student_id FROM achievements)"];
$params = [];
$types = '';

if (!empty($search)) {
    $where[] = "(full_name LIKE ?)";
    $search_param = "%$search%";
    $params[] = $search_param;
    $types .= 's';
}

if (!empty($kelas_filter)) {
    $where[] = "kelas LIKE ?";
    $params[] = "$kelas_filter%";
    $types .= 's';
}

$where_clause = 'WHERE ' . implode(' AND ', $where);

// Get students with achievements
$query = "SELECT s.id, s.full_name, s.kelas, s.program, s.average_score, 
          (SELECT title FROM achievements WHERE student_id = s.id ORDER BY achievement_date DESC LIMIT 1) as achievement_title
          FROM students s 
          $where_clause 
          ORDER BY s.average_score DESC";
          
$stmt = $conn->prepare($query);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
$students = [];
while ($row = $result->fetch_assoc()) {
    $students[] = $row;
}

// Get unique classes for filter
$classes_result = $conn->query("SELECT DISTINCT kelas FROM students WHERE id IN (SELECT DISTINCT student_id FROM achievements) ORDER BY kelas");
$classes = [];
while ($row = $classes_result->fetch_assoc()) {
    $classes[] = $row['kelas'];
}

$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Data Siswa Publik | SMA Harapan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/style.css" />
  </head>
  <body class="require-auth">
    <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Toggle Menu">☰</button>
    <aside class="sidebar" id="sidebar">
      <div class="sidebar__brand">SMA Harapan</div>
      <nav>
        <ul class="sidebar__nav">
          <li><a href="index.php"><span>Beranda</span></a></li>
          <li><a href="profil.php"><span>Profil</span></a></li>
          <li><a href="data-siswa.php" class="active"><span>Data Siswa</span></a></li>
          <li><a href="kontak.php"><span>Kontak</span></a></li>
        </ul>
      </nav>
      <div class="sidebar__footer">
        <div class="sidebar__user">
          <div class="sidebar__user-avatar"><?php echo strtoupper(substr($_SESSION['student_name'], 0, 1)); ?></div>
          <div class="sidebar__user-info">
            <div class="sidebar__user-name"><?php echo htmlspecialchars($_SESSION['student_name']); ?></div>
            <div class="sidebar__user-role">Siswa - <?php echo htmlspecialchars($_SESSION['student_kelas'] ?? 'N/A'); ?></div>
          </div>
        </div>
        <a href="logout.php" class="sidebar__logout">
          <span>Keluar</span>
        </a>
      </div>
    </aside>

    <main class="layout-with-sidebar">
    <section class="section container">
      <div class="section__header">
        <h2 class="section__title">Daftar Siswa Berprestasi</h2>
        <p class="section__subtitle">
          Gunakan pencarian untuk menemukan siswa berdasarkan nama atau tingkat kelas.
        </p>
      </div>

      <div class="card">
        <form method="GET" action="data-siswa.php" class="filter-group">
          <input type="search" name="search" id="searchStudent" placeholder="Cari nama siswa" value="<?php echo htmlspecialchars($search); ?>" />
          <select name="kelas" id="kelasFilter">
            <option value="">Semua Kelas</option>
            <?php foreach ($classes as $class): ?>
            <option value="<?php echo htmlspecialchars($class); ?>" <?php echo $kelas_filter === $class ? 'selected' : ''; ?>>
              <?php echo htmlspecialchars($class); ?>
            </option>
            <?php endforeach; ?>
          </select>
          <button type="submit" class="btn btn-primary">Cari</button>
        </form>
        
        <div class="table-wrapper" style="margin-top: 24px">
          <?php if (empty($students)): ?>
          <div class="empty-state" style="padding: 48px 24px; text-align: center; color: var(--muted);">
            <div style="font-size: 3rem; margin-bottom: 16px;">📋</div>
            <p>Tidak ada data siswa ditemukan.</p>
          </div>
          <?php else: ?>
          <table>
            <thead>
              <tr>
                <th>Nama</th>
                <th>Kelas</th>
                <th>Program</th>
                <th>Prestasi</th>
                <th>Nilai</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($students as $student): ?>
              <tr>
                <td><strong><?php echo htmlspecialchars($student['full_name']); ?></strong></td>
                <td><?php echo htmlspecialchars($student['kelas']); ?></td>
                <td><?php echo htmlspecialchars($student['program']); ?></td>
                <td><?php echo htmlspecialchars($student['achievement_title'] ?? '-'); ?></td>
                <td><strong><?php echo number_format($student['average_score'], 1); ?></strong></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <section class="section container">
      <div class="section__header">
        <h2 class="section__title">Metodologi Publikasi Data</h2>
        <p class="section__subtitle">Data yang ditampilkan telah melalui proses anonimisasi informasi sensitif.</p>
      </div>
      <div class="grid grid-3">
        <article class="card">
          <h3>Filter Prestasi</h3>
          <p style="margin-top: 8px">Hanya siswa dengan prestasi tingkat kota hingga nasional ditampilkan.</p>
        </article>
        <article class="card">
          <h3>Update Semester</h3>
          <p style="margin-top: 8px">Data diperbarui setiap akhir semester oleh tim akademik.</p>
        </article>
        <article class="card">
          <h3>Perlindungan Data</h3>
          <p style="margin-top: 8px">Kontak dan alamat siswa tidak dipublikasikan.</p>
        </article>
      </div>
    </section>

    </main>

    <footer>
      <div class="container">
        <p>© 2026 SMA Harapan. Seluruh hak cipta dilindungi.</p>
      </div>
    </footer>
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

