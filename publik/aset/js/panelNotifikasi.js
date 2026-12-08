/*
 * Panel notifikasi terbaru yang terbuka dari ikon lonceng.
 * Tanpa JavaScript, lonceng tetap berupa tautan ke halaman /notifikasi.
 */
(function () {
  const menu = document.getElementById('menu-notifikasi');
  const tombol = document.getElementById('tombol-lonceng');
  const panel = document.getElementById('panel-notifikasi');
  const isi = document.getElementById('isi-panel-notifikasi');
  if (!menu || !tombol || !panel || !isi || !window.klienApi) {
    return;
  }

  let terbuka = false;

  async function muatDaftar() {
    try {
      const data = await window.klienApi.ambil('/api/notifikasi/terbaru');
      // HTML berasal dari komponen PHP di server (sudah di-escape), bukan dari masukan mentah.
      isi.innerHTML = data.html;
      document.dispatchEvent(new CustomEvent('notifikasi:jumlah-berubah', { detail: { jumlah: data.belumDibaca } }));
    } catch (galat) {
      isi.textContent = 'Notifikasi belum dapat dimuat. Silakan coba lagi nanti.';
    }
  }

  function buka() {
    terbuka = true;
    panel.hidden = false;
    tombol.setAttribute('aria-expanded', 'true');
    isi.textContent = 'Memuat notifikasi...';
    muatDaftar();
  }

  function tutup(kembalikanFokus) {
    terbuka = false;
    panel.hidden = true;
    tombol.setAttribute('aria-expanded', 'false');
    if (kembalikanFokus) {
      tombol.focus();
    }
  }

  tombol.addEventListener('click', function (kejadian) {
    // Klik dengan tombol pengubah (buka di tab baru) tetap menuju halaman /notifikasi.
    if (kejadian.button !== 0 || kejadian.metaKey || kejadian.ctrlKey || kejadian.shiftKey || kejadian.altKey) {
      return;
    }
    kejadian.preventDefault();
    if (terbuka) {
      tutup(false);
    } else {
      buka();
    }
  });

  document.addEventListener('click', function (kejadian) {
    if (terbuka && !menu.contains(kejadian.target)) {
      tutup(false);
    }
  });

  document.addEventListener('keydown', function (kejadian) {
    if (kejadian.key === 'Escape' && terbuka) {
      tutup(true);
    }
  });

  // Fokus keyboard yang berpindah keluar dari menu menutup panel.
  menu.addEventListener('focusout', function (kejadian) {
    if (terbuka && kejadian.relatedTarget && !menu.contains(kejadian.relatedTarget)) {
      tutup(false);
    }
  });

  document.addEventListener('notifikasi:baru', function () {
    if (terbuka) {
      muatDaftar();
    }
  });
})();
