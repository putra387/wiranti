<?php
require_once '../config.php';
requireAdminLogin();

$conn = getDBConnection();

// Handle status update
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $student_id = intval($_POST['student_id'] ?? 0);
    $new_status = $_POST['new_status'] ?? '';
    
    if ($student_id > 0 && in_array($new_status, ['aktif', 'cuti', 'alumni'])) {
        $stmt = $conn->prepare("UPDATE students SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $student_id);
        
        if ($stmt->execute()) {
            // Build redirect URL with filters
            $params = [];
            if (!empty($_POST['search'])) $params[] = 'search=' . urlencode($_POST['search']);
            if (!empty($_POST['kelas'])) $params[] = 'kelas=' . urlencode($_POST['kelas']);
            if (!empty($_POST['status'])) $params[] = 'status=' . urlencode($_POST['status']);
            $redirect = 'data-siswa.php' . (!empty($params) ? '?' . implode('&', $params) . '&' : '?') . 'success=1';
            header('Location: ' . $redirect);
            exit();
        } else {
            $error = 'Gagal memperbarui status: ' . $conn->error;
        }
        $stmt->close();
    } else {
        $error = 'Data tidak valid!';
    }
}

// Check for success message
if (isset($_GET['success']) && $_GET['success'] == '1') {
    $success = 'Status siswa berhasil diperbarui!';
}

// Filter parameters
$search = $_GET['search'] ?? '';
$kelas_filter = $_GET['kelas'] ?? '';
$status_filter = $_GET['status'] ?? '';

// Build query
$where = [];
$params = [];
$types = '';

if (!empty($search)) {
    $where[] = "(full_name LIKE ? OR nisn LIKE ?)";
    $search_param = "%$search%";
    $params[] = $search_param;
    $params[] = $search_param;
    $types .= 'ss';
}

if (!empty($kelas_filter)) {
    $where[] = "kelas LIKE ?";
    $params[] = "$kelas_filter%";
    $types .= 's';
}

if (!empty($status_filter)) {
    $where[] = "status = ?";
    $params[] = $status_filter;
    $types .= 's';
}

$where_clause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

// Get students
$query = "SELECT id, nisn, full_name, kelas, program, status, average_score FROM students $where_clause ORDER BY full_name ASC";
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
$classes_result = $conn->query("SELECT DISTINCT kelas FROM students ORDER BY kelas");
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
    <title>Data Siswa | Admin SMA Harapan</title>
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
          <li><a href="data-siswa.php" class="active"><span>Data Siswa</span></a></li>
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
          <p class="page-title">Data Akademik Siswa</p>
          <p class="text-muted">Kelola data siswa aktif, alumni, dan registrasi baru.</p>
        </div>
        <div class="page-actions">
          <a class="btn btn-outline" href="data-siswa.php">Reset Filter</a>
          <a class="btn btn-primary" href="tambah-siswa.php">Tambah Siswa</a>
        </div>
      </header>

      <section class="card">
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
        
        <form method="GET" action="data-siswa.php" class="filter-group">
          <input type="search" name="search" id="filterSearch" placeholder="Cari nama atau NISN" value="<?php echo htmlspecialchars($search); ?>" />
          <select name="kelas" id="filterKelas">
            <option value="">Semua Kelas</option>
            <?php foreach ($classes as $class): ?>
            <option value="<?php echo htmlspecialchars($class); ?>" <?php echo $kelas_filter === $class ? 'selected' : ''; ?>>
              <?php echo htmlspecialchars($class); ?>
            </option>
            <?php endforeach; ?>
          </select>
          <select name="status" id="filterStatus">
            <option value="">Semua Status</option>
            <option value="aktif" <?php echo $status_filter === 'aktif' ? 'selected' : ''; ?>>Aktif</option>
            <option value="cuti" <?php echo $status_filter === 'cuti' ? 'selected' : ''; ?>>Cuti</option>
            <option value="alumni" <?php echo $status_filter === 'alumni' ? 'selected' : ''; ?>>Alumni</option>
          </select>
          <button type="submit" class="btn btn-primary">Cari</button>
        </form>

        <div class="table-wrapper" style="margin-top: 24px">
          <?php if (empty($students)): ?>
          <div class="empty-state">
            <div class="empty-state__icon">📋</div>
            <p>Tidak ada data siswa ditemukan.</p>
          </div>
          <?php else: ?>
          <table>
            <thead>
              <tr>
                <th>NISN</th>
                <th>Nama Lengkap</th>
                <th>Kelas</th>
                <th>Program</th>
                <th>Status</th>
                <th>Rata-rata Nilai</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($students as $student): ?>
              <tr>
                <td><?php echo htmlspecialchars($student['nisn']); ?></td>
                <td><strong><?php echo htmlspecialchars($student['full_name']); ?></strong></td>
                <td><?php echo htmlspecialchars($student['kelas']); ?></td>
                <td><?php echo htmlspecialchars($student['program']); ?></td>
                <td id="status-<?php echo $student['id']; ?>"><?php echo getStatusBadge($student['status']); ?></td>
                <td><strong><?php echo number_format($student['average_score'], 1); ?></strong></td>
                <td>
                  <button class="btn-edit-status" onclick="openEditModal(<?php echo $student['id']; ?>, '<?php echo htmlspecialchars($student['full_name']); ?>', '<?php echo $student['status']; ?>')" style="padding: 6px 12px; font-size: 0.85rem; background: var(--primary); color: #fff; border: none; border-radius: 6px; cursor: pointer;">
                    Edit Status
                  </button>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
          <?php endif; ?>
        </div>
      </section>
    </main>
    <!-- Modal Edit Status -->
    <div id="editStatusModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 2000; align-items: center; justify-content: center;">
      <div style="background: white; padding: 32px; border-radius: 16px; max-width: 500px; width: 90%; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
        <h3 style="margin-bottom: 20px;">Edit Status Siswa</h3>
        <p id="modalStudentName" style="margin-bottom: 24px; color: var(--muted);"></p>
        <form method="POST" action="data-siswa.php" id="editStatusForm">
          <input type="hidden" name="student_id" id="modalStudentId" />
          <input type="hidden" name="update_status" value="1" />
          <input type="hidden" name="search" value="<?php echo htmlspecialchars($search); ?>" />
          <input type="hidden" name="kelas" value="<?php echo htmlspecialchars($kelas_filter); ?>" />
          <input type="hidden" name="status" value="<?php echo htmlspecialchars($status_filter); ?>" />
          <div class="form-control">
            <label for="modalNewStatus">Status Baru</label>
            <select name="new_status" id="modalNewStatus" required style="width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 8px; font-size: 1rem;">
              <option value="aktif">Aktif</option>
              <option value="cuti">Cuti</option>
              <option value="alumni">Alumni</option>
            </select>
          </div>
          <div style="display: flex; gap: 12px; margin-top: 24px;">
            <button type="button" onclick="closeEditModal()" class="btn btn-outline" style="flex: 1;">Batal</button>
            <button type="submit" class="btn btn-primary" style="flex: 1;">Simpan</button>
          </div>
        </form>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
      const mobileMenuToggle = document.getElementById('mobileMenuToggle');
      const sidebar = document.getElementById('sidebar');
      
      if (mobileMenuToggle) {
        mobileMenuToggle.addEventListener('click', () => {
          sidebar.classList.toggle('active');
        });
        
        document.addEventListener('click', (e) => {
          if (!sidebar.contains(e.target) && !mobileMenuToggle.contains(e.target)) {
            sidebar.classList.remove('active');
          }
        });
      }

      function openEditModal(studentId, studentName, currentStatus) {
        const modal = document.getElementById('editStatusModal');
        document.getElementById('modalStudentId').value = studentId;
        document.getElementById('modalStudentName').textContent = 'Siswa: ' + studentName;
        document.getElementById('modalNewStatus').value = currentStatus;
        modal.style.display = 'flex';
      }

      function closeEditModal() {
        document.getElementById('editStatusModal').style.display = 'none';
      }

      // Close modal when clicking outside
      document.getElementById('editStatusModal').addEventListener('click', function(e) {
        if (e.target === this) {
          closeEditModal();
        }
      });
    </script>
  </body>
</html>

