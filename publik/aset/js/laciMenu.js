/* Membuka dan menutup sidebar (laci) di layar tablet dan HP. */
(function () {
  const sidebar = document.getElementById('sidebar');
  const latar = document.getElementById('sidebar-latar');
  const tombolBuka = document.querySelector('[data-buka-menu]');
  if (!sidebar || !tombolBuka) {
    return;
  }

  function bukaLaci() {
    sidebar.classList.add('terbuka');
    latar.hidden = false;
    tombolBuka.setAttribute('aria-expanded', 'true');
    const tautanPertama = sidebar.querySelector('a');
    if (tautanPertama) {
      tautanPertama.focus();
    }
  }

  function tutupLaci() {
    sidebar.classList.remove('terbuka');
    latar.hidden = true;
    tombolBuka.setAttribute('aria-expanded', 'false');
  }

  tombolBuka.addEventListener('click', function () {
    if (sidebar.classList.contains('terbuka')) {
      tutupLaci();
    } else {
      bukaLaci();
    }
  });
  latar.addEventListener('click', tutupLaci);
  document.addEventListener('keydown', function (kejadian) {
    if (kejadian.key === 'Escape' && sidebar.classList.contains('terbuka')) {
      tutupLaci();
      tombolBuka.focus();
    }
  });
})();
