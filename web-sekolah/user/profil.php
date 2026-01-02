<?php
require_once '../config.php';
requireStudentLogin();
?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Profil Sekolah | SMA Harapan</title>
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
          <li><a href="profil.php" class="active"><span>Profil</span></a></li>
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

    <header class="hero" style="background-image: url('https://1.bp.blogspot.com/-3-deGbpxr58/XvP67qoE-iI/AAAAAAAABKU/TwFwqe6nmTIH9fZIypR8QbAefNcV8CWpgCK4BGAsYHg/s720/FB_IMG_15930474825921655.jpg'); padding-bottom: 48px">
      <div class="container">

    <main class="layout-with-sidebar">
    <section class="section container">
      <div class="section__header">
        <h2 class="section__title">Profil SMA Harapan</h2>
        <p class="section__subtitle">Visi, misi, dan sejarah sekolah kami.</p>
      </div>
      
      <div class="card" style="margin-bottom: 32px; padding: 0; overflow: hidden; border-radius: 18px;">
        <img src="https://1.bp.blogspot.com/-3-deGbpxr58/XvP67qoE-iI/AAAAAAAABKU/TwFwqe6nmTIH9fZIypR8QbAefNcV8CWpgCK4BGAsYHg/s720/FB_IMG_15930474825921655.jpg" 
             alt="Foto SMA Harapan" 
             style="width: 100%; height: 400px; object-fit: cover; display: block;" />
      </div>
      
      <div class="grid grid-3">
        <article class="card">
          <h3>Visi</h3>
          <p style="margin-top: 12px">Menjadi sekolah unggul yang menghasilkan lulusan berkarakter, berprestasi, dan siap menghadapi tantangan global.</p>
        </article>
        <article class="card">
          <h3>Misi</h3>
          <p style="margin-top: 12px">Menyelenggarakan pendidikan berkualitas dengan pendekatan modern, mengembangkan potensi siswa secara holistik, dan membangun karakter yang kuat.</p>
        </article>
        <article class="card">
          <h3>Sejarah</h3>
          <p style="margin-top: 12px">Didirikan pada tahun 1995, SMA Harapan telah menjadi salah satu sekolah terbaik di wilayah dengan berbagai prestasi nasional.</p>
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

