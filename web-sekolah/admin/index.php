<?php
require_once '../config.php';
requireAdminLogin();

$conn = getDBConnection();

// Ambil statistik dari database
$stats = [];

// Total siswa aktif
$result = $conn->query("SELECT COUNT(*) as total FROM students WHERE status = 'aktif'");
$stats['total_siswa'] = $result->fetch_assoc()['total'];

// Rata-rata tingkat kelulusan (simulasi dari rata-rata nilai)
$result = $conn->query("SELECT AVG(average_score) as avg_score FROM students WHERE status = 'aktif'");
$avg_score = $result->fetch_assoc()['avg_score'];
$stats['kelulusan'] = number_format($avg_score, 1);

// Rata-rata kehadiran
$result = $conn->query("SELECT AVG(attendance) as avg_attendance FROM students WHERE status = 'aktif'");
$avg_attendance = $result->fetch_assoc()['avg_attendance'];
$stats['kehadiran'] = number_format($avg_attendance, 1);

// Siswa berprestasi (dengan prestasi)
$result = $conn->query("SELECT COUNT(DISTINCT student_id) as total FROM achievements");
$stats['berprestasi'] = $result->fetch_assoc()['total'];

// Program beasiswa (simulasi)
$stats['beasiswa'] = 87;

// Ekstrakurikuler aktif (simulasi)
$stats['ekstrakurikuler'] = 18;

$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard Admin | SMA Harapan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/style.css" />
  </head>
  <body>
    <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Toggle Menu">☰</button>
    <aside class="sidebar" id="sidebar">
      <div class="sidebar__brand">SMA Harapan</div>
      <nav>
        <ul class="sidebar__nav">
          <li><a href="index.php" class="active"><span>Dashboard</span></a></li>
          <li><a href="data-siswa.php"><span>Data Siswa</span></a></li>
          <li><a href="tambah-siswa.php"><span>Tambah Siswa</span></a></li>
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
          <p class="page-title">Dashboard Akademik</p>
          <p class="text-muted">Ringkasan data siswa SMA Harapan | Selamat datang, <?php echo htmlspecialchars($_SESSION['admin_name']); ?></p>
        </div>
        <div class="page-actions">
          <button class="btn btn-outline">Unduh Laporan</button>
          <a class="btn btn-primary" href="tambah-siswa.php">Tambah Siswa</a>
        </div>
      </header>

      <section class="card" style="margin-bottom: 32px; padding: 0; overflow: hidden; border-radius: 16px;">
        <img src="https://1.bp.blogspot.com/-3-deGbpxr58/XvP67qoE-iI/AAAAAAAABKU/TwFwqe6nmTIH9fZIypR8QbAefNcV8CWpgCK4BGAsYHg/s720/FB_IMG_15930474825921655.jpg" 
             alt="Foto SMA Harapan" 
             style="width: 100%; height: 300px; object-fit: cover; display: block;" />
      </section>

      <section class="grid grid-3">
        <article class="card metric">
          <span class="metric__label">Total Siswa Aktif</span>
          <span class="metric__value"><?php echo number_format($stats['total_siswa']); ?></span>
          <div class="progress">
            <div class="progress-bar" style="width: 82%"></div>
          </div>
          <small class="metric__label">Naik 3,1% vs tahun lalu</small>
        </article>

        <article class="card metric">
          <span class="metric__label">Rata-rata Nilai</span>
          <span class="metric__value"><?php echo $stats['kelulusan']; ?>%</span>
          <div class="progress">
            <div class="progress-bar" style="width: <?php echo $stats['kelulusan']; ?>%"></div>
          </div>
          <small class="metric__label">Stabil dalam 3 tahun terakhir</small>
        </article>

        <article class="card metric">
          <span class="metric__label">Rasio Kehadiran</span>
          <span class="metric__value"><?php echo $stats['kehadiran']; ?>%</span>
          <div class="progress">
            <div class="progress-bar" style="width: <?php echo $stats['kehadiran']; ?>%"></div>
          </div>
          <small class="metric__label">Target minimal 94%</small>
        </article>
      </section>

      <section class="grid" style="margin-top: 32px">
        <article class="card">
          <header class="page-header" style="margin-bottom: 16px">
            <div>
              <p class="page-title" style="font-size: 1.2rem">Highlight Akademik</p>
              <p class="text-muted">Pantau performa terbaru</p>
            </div>
            <button class="btn btn-outline">Lihat Semua</button>
          </header>
          <div class="grid grid-3">
            <div>
              <p class="metric__label">Siswa Berprestasi</p>
              <p class="metric__value"><?php echo $stats['berprestasi']; ?></p>
              <p class="metric__label">Meningkat 14 siswa</p>
            </div>
            <div>
              <p class="metric__label">Program Beasiswa</p>
              <p class="metric__value"><?php echo $stats['beasiswa']; ?></p>
              <p class="metric__label">30% target terpenuhi</p>
            </div>
            <div>
              <p class="metric__label">Ekstrakurikuler Aktif</p>
              <p class="metric__value"><?php echo $stats['ekstrakurikuler']; ?></p>
              <p class="metric__label">4 kategori baru</p>
            </div>
          </div>
        </article>

        <article class="card">
          <header class="page-header" style="margin-bottom: 12px">
            <div>
              <p class="page-title" style="font-size: 1.2rem">Agenda Penting</p>
              <p class="text-muted">Jadwal akademik 30 hari ke depan</p>
            </div>
          </header>
          <div class="timeline">
            <div class="timeline__item">
              <p class="timeline__title">Penilaian Tengah Semester</p>
              <p class="timeline__date">5 - 9 Februari 2026</p>
              <p>Pastikan seluruh guru telah mengunggah kisi-kisi penilaian.</p>
            </div>
            <div class="timeline__item">
              <p class="timeline__title">Rapat Orang Tua & Wali</p>
              <p class="timeline__date">22 Februari 2026</p>
              <p>Fokus pembahasan evaluasi semester dan portfolio siswa.</p>
            </div>
            <div class="timeline__item">
              <p class="timeline__title">Seleksi Olimpiade Sains</p>
              <p class="timeline__date">1 Maret 2026</p>
              <p>Rekrutmen delegasi untuk tingkat provinsi.</p>
            </div>
          </div>
        </article>
      </section>
    </main>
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

