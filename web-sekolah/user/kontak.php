<?php
require_once '../config.php';
requireStudentLogin();
?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Kontak | SMA Harapan</title>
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
          <li><a href="data-siswa.php"><span>Data Siswa</span></a></li>
          <li><a href="kontak.php" class="active"><span>Kontak</span></a></li>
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
        <h2 class="section__title">Hubungi Kami</h2>
        <p class="section__subtitle">Kami siap membantu Anda dengan pertanyaan atau kebutuhan informasi.</p>
      </div>
      <div class="contact-card">
        <div>
          <h3>Informasi Kontak</h3>
          <address style="margin-top: 16px; line-height: 1.8">
            <strong>SMA Harapan</strong><br>
            Jl. Pendidikan No. 123<br>
            Bandung, Jawa Barat 40123<br><br>
            <strong>Telepon:</strong> (022) 1234567<br>
            <strong>Email:</strong> info@smaharapan.sch.id<br>
            <strong>Website:</strong> www.smaharapan.sch.id
          </address>
        </div>
        <div>
          <h3>Kirim Pesan</h3>
          <form style="margin-top: 16px">
            <input type="text" placeholder="Nama Anda" required style="width: 100%; margin-bottom: 12px; padding: 12px; border-radius: 8px; border: 1px solid var(--border);" />
            <input type="email" placeholder="Email Anda" required style="width: 100%; margin-bottom: 12px; padding: 12px; border-radius: 8px; border: 1px solid var(--border);" />
            <textarea placeholder="Pesan Anda" rows="5" required style="width: 100%; margin-bottom: 12px; padding: 12px; border-radius: 8px; border: 1px solid var(--border); resize: vertical;"></textarea>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Kirim Pesan</button>
          </form>
        </div>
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

