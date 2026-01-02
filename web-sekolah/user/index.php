<?php
require_once '../config.php';
requireStudentLogin();

$conn = getDBConnection();

// Ambil statistik dari database
$stats = [];

// Total siswa aktif
$result = $conn->query("SELECT COUNT(*) as total FROM students WHERE status = 'aktif'");
$stats['total_siswa'] = $result->fetch_assoc()['total'];

// Prestasi nasional (simulasi)
$stats['prestasi'] = 112;

// Ekstrakurikuler
$stats['ekstrakurikuler'] = 18;

// Tingkat kelulusan
$result = $conn->query("SELECT AVG(average_score) as avg_score FROM students WHERE status IN ('aktif', 'alumni')");
$avg_score = $result->fetch_assoc()['avg_score'];
$stats['kelulusan'] = number_format($avg_score, 1);

// Ambil data siswa untuk tabel
$result = $conn->query("SELECT full_name, kelas, program, average_score, status FROM students ORDER BY average_score DESC LIMIT 5");
$students = [];
while ($row = $result->fetch_assoc()) {
    $students[] = $row;
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>SMA Harapan | Portal Publik</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/style.css" />
  </head>
  <body class="require-auth">
    <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Toggle Menu">☰</button>
    <aside class="sidebar" id="sidebar">
      <div class="sidebar__brand">SMA Harapan</div>
      <nav>
        <ul class="sidebar__nav">
          <li><a href="index.php" class="active"><span>Beranda</span></a></li>
          <li><a href="profil.php"><span>Profil</span></a></li>
          <li><a href="data-siswa.php"><span>Data Siswa</span></a></li>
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

    <header class="hero" style="background-image: url('https://1.bp.blogspot.com/-3-deGbpxr58/XvP67qoE-iI/AAAAAAAABKU/TwFwqe6nmTIH9fZIypR8QbAefNcV8CWpgCK4BGAsYHg/s720/FB_IMG_15930474825921655.jpg');">
      <div class="container">
        <div class="hero__content">
          <div>
            <h1 class="hero__title">Portal Data Siswa SMA Harapan</h1>
            <p class="hero__subtitle">
              Akses informasi akademik, prestasi, dan aktivitas siswa secara transparan dan real-time untuk orang tua
              maupun masyarakat.
            </p>
            <div class="hero__cta">
              <a class="btn btn-primary" href="data-siswa.php">Lihat Data Siswa</a>
              <a class="btn btn-outline" href="profil.php">Kenali Sekolah</a>
            </div>
          </div>
          <div class="card">
            <p class="section__subtitle" style="color: var(--muted)">
              "SMA Harapan berkomitmen menghadirkan pendidikan unggul dan karakter kuat melalui kolaborasi sekolah,
              siswa, dan orang tua."
            </p>
            <p style="margin-top: 16px; font-weight: 600">Drs. Surya Perdana</p>
            <small>Kepala Sekolah</small>
          </div>
        </div>
      </div>
    </header>

    <main class="layout-with-sidebar">
    <div style="padding: 32px 0;">
    <section class="stats container" style="margin-left: auto; margin-right: auto; width: min(1200px, 92%);">
      <div class="stats__item">
        <p class="stats__value"><?php echo number_format($stats['total_siswa']); ?></p>
        <p class="stats__label">Siswa Aktif</p>
      </div>
      <div class="stats__item">
        <p class="stats__value"><?php echo $stats['prestasi']; ?></p>
        <p class="stats__label">Prestasi Nasional</p>
      </div>
      <div class="stats__item">
        <p class="stats__value"><?php echo $stats['ekstrakurikuler']; ?></p>
        <p class="stats__label">Ekstrakurikuler</p>
      </div>
      <div class="stats__item">
        <p class="stats__value"><?php echo $stats['kelulusan']; ?>%</p>
        <p class="stats__label">Rata-rata Nilai</p>
      </div>
    </section>

    <section class="section container" style="margin-left: auto; margin-right: auto; width: min(1200px, 92%);">
      <div class="section__header">
        <h2 class="section__title">Mengapa SMA Harapan</h2>
        <p class="section__subtitle">Lingkungan belajar modern dengan dukungan teknologi dan pembelajaran berbasis proyek.</p>
      </div>
      <div class="grid grid-3">
        <article class="card">
          <div class="features__icon">🎓</div>
          <h3>Akademik Unggul</h3>
          <p>Kurikulum nasional dengan penguatan STEM dan literasi digital.</p>
        </article>
        <article class="card">
          <div class="features__icon">🤝</div>
          <h3>Kolaborasi Orang Tua</h3>
          <p>Portal digital untuk memantau perkembangan belajar anak.</p>
        </article>
        <article class="card">
          <div class="features__icon">🌱</div>
          <h3>Karakter & Bakat</h3>
          <p>Program mentorship, leadership camp, dan komunitas sosial.</p>
        </article>
      </div>
    </section>

    <section class="section container" style="margin-left: auto; margin-right: auto; width: min(1200px, 92%);">
      <div class="highlight">
        <div>
          <h2 class="section__title" style="text-align: left">Rapor Kinerja Siswa</h2>
          <p class="section__subtitle" style="text-align: left">
            Data siswa kami tampilkan secara ringkas agar masyarakat mengetahui budaya prestasi SMA Harapan.
          </p>
          <p style="margin-top: 16px">
            Dashboard publik menampilkan statistik kelulusan, rata-rata nilai, dan persebaran peminatan. Informasi
            diperbarui setiap semester untuk menjaga transparansi.
          </p>
          <a class="btn btn-primary" style="margin-top: 24px" href="data-siswa.php">Eksplor Data</a>
        </div>
        <div class="table-wrapper">
          <table>
            <thead>
              <tr>
                <th>Nama</th>
                <th>Kelas</th>
                <th>Program</th>
                <th>Nilai</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($students as $student): ?>
              <tr>
                <td><?php echo htmlspecialchars($student['full_name']); ?></td>
                <td><?php echo htmlspecialchars($student['kelas']); ?></td>
                <td><?php echo htmlspecialchars($student['program']); ?></td>
                <td><?php echo number_format($student['average_score'], 1); ?></td>
                <td><?php echo getStatusBadge($student['status']); ?></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </section>
    </div>
    </main>

    <footer>
      <div class="container">
        <p>© 2026 SMA Harapan. Seluruh hak cipta dilindungi.</p>
      </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
      // Mobile Menu Toggle
      const mobileMenuToggle = document.getElementById('mobileMenuToggle');
      const sidebar = document.getElementById('sidebar');
      
      if (mobileMenuToggle) {
        mobileMenuToggle.addEventListener('click', () => {
          sidebar.classList.toggle('active');
        });
        
        // Close sidebar when clicking outside
        document.addEventListener('click', (e) => {
          if (!sidebar.contains(e.target) && !mobileMenuToggle.contains(e.target)) {
            sidebar.classList.remove('active');
          }
        });
      }
    </script>
  </body>
</html>

