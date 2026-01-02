document.addEventListener('DOMContentLoaded', () => {
  const searchInput = document.querySelector('#searchStudent');
  const kelasSelect = document.querySelector('#kelasFilter');
  const tableRows = document.querySelectorAll('tbody tr[data-nama]');
  const loginForm = document.querySelector('#studentLoginForm');
  const requiresAuth = document.body.classList.contains('require-auth');
  const logoutBtn = document.querySelector('#logoutBtn');
  const studentNameDisplay = document.querySelector('#studentNameDisplay');

  const getAuthData = () => {
    try {
      return JSON.parse(localStorage.getItem('studentAuth')) || null;
    } catch (error) {
      return null;
    }
  };

  const authData = getAuthData();

  if (requiresAuth && (!authData || !authData.username || !authData.nisn)) {
    window.location.href = 'login.html';
    return;
  }

  if (authData && studentNameDisplay) {
    studentNameDisplay.textContent = authData.username;
  }

  if (logoutBtn) {
    logoutBtn.addEventListener('click', () => {
      localStorage.removeItem('studentAuth');
      window.location.href = 'login.html';
    });
  }

  if (loginForm) {
    loginForm.addEventListener('submit', (event) => {
      event.preventDefault();
      const username = document.querySelector('#studentName').value.trim();
      const nisn = document.querySelector('#studentNisn').value.trim();
      const nisnPattern = /^\d{10}$/;

      if (!username) {
        alert('Nama lengkap wajib diisi.');
        return;
      }
      if (!nisnPattern.test(nisn)) {
        alert('NISN harus 10 digit angka.');
        return;
      }

      localStorage.setItem('studentAuth', JSON.stringify({ username, nisn }));
      window.location.href = 'index.html';
    });
  }

  const filterRows = () => {
    const keyword = searchInput ? searchInput.value.toLowerCase() : '';
    const kelas = kelasSelect ? kelasSelect.value : '';

    tableRows.forEach((row) => {
      const nama = row.dataset.nama || '';
      const kelasRow = row.dataset.kelas || '';

      const matchKeyword = nama.includes(keyword);
      const matchKelas = !kelas || kelas === kelasRow;

      row.style.display = matchKeyword && matchKelas ? '' : 'none';
    });
  };

  if (searchInput) {
    searchInput.addEventListener('input', filterRows);
  }
  if (kelasSelect) {
    kelasSelect.addEventListener('change', filterRows);
  }
});

