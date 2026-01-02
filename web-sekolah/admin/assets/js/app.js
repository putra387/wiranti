document.addEventListener('DOMContentLoaded', () => {
  const filterSearch = document.querySelector('#filterSearch');
  const tableRows = document.querySelectorAll('tbody tr');
  const kelasSelect = document.querySelector('#filterKelas');
  const statusSelect = document.querySelector('#filterStatus');

  const applyFilters = () => {
    const keyword = filterSearch ? filterSearch.value.toLowerCase() : '';
    const kelas = kelasSelect ? kelasSelect.value : '';
    const status = statusSelect ? statusSelect.value : '';

    tableRows.forEach((row) => {
      const nama = row.dataset.nama || '';
      const kelasRow = row.dataset.kelas || '';
      const statusRow = row.dataset.status || '';

      const matchKeyword = nama.includes(keyword) || kelasRow.includes(keyword);
      const matchKelas = !kelas || kelasRow === kelas;
      const matchStatus = !status || statusRow === status;

      row.style.display = matchKeyword && matchKelas && matchStatus ? '' : 'none';
    });
  };

  if (filterSearch) {
    filterSearch.addEventListener('input', applyFilters);
  }
  if (kelasSelect) {
    kelasSelect.addEventListener('change', applyFilters);
  }
  if (statusSelect) {
    statusSelect.addEventListener('change', applyFilters);
  }
});

