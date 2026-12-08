/*
 * Memeriksa notifikasi baru setiap 10 detik (polling), memperbarui angka pada lonceng,
 * dan menampilkan toast untuk notifikasi yang baru masuk.
 *
 * Komunikasi dengan modul lain lewat kejadian dokumen:
 *   'notifikasi:jumlah-berubah'  detail { jumlah }       -> mengubah angka lonceng
 *   'notifikasi:baru'            detail { notifikasi }   -> dikirim saat ada notifikasi baru
 */
(function () {
  const menu = document.getElementById('menu-notifikasi');
  const penghitung = document.getElementById('penghitung-notifikasi');
  const tombol = document.getElementById('tombol-lonceng');
  if (!menu || !penghitung || !tombol || !window.klienApi) {
    return;
  }

  const INTERVAL_DASAR = 10000;
  const INTERVAL_MAKSIMAL = 60000;
  const MAKSIMAL_TOAST_TERPISAH = 3;

  let idTerakhir = Number(menu.dataset.idTerakhir) || 0;
  let interval = INTERVAL_DASAR;
  let penunda = null;
  let berhenti = false;
  let sedangMeminta = false;

  function aturJumlah(jumlah) {
    penghitung.textContent = jumlah > 99 ? '99+' : String(jumlah);
    penghitung.hidden = jumlah <= 0;
    tombol.setAttribute('aria-label', 'Notifikasi, ' + jumlah + ' belum dibaca');
  }

  function tampilkanToast(notifikasi) {
    if (typeof window.tampilkanToast !== 'function') {
      return;
    }
    if (notifikasi.length > MAKSIMAL_TOAST_TERPISAH) {
      window.tampilkanToast(notifikasi.length + ' notifikasi baru masuk.', 'info');
      return;
    }
    notifikasi.forEach(function (butir) {
      window.tampilkanToast(butir.judul + ': ' + butir.pesan, 'info');
    });
  }

  function hentikan() {
    berhenti = true;
    clearTimeout(penunda);
    penunda = null;
  }

  function jadwalkan() {
    if (!berhenti && !document.hidden && penunda === null) {
      penunda = setTimeout(periksa, interval);
    }
  }

  async function periksa() {
    penunda = null;
    if (berhenti || document.hidden || sedangMeminta) {
      return;
    }
    sedangMeminta = true;
    try {
      const data = await window.klienApi.ambil('/api/notifikasi?setelah=' + idTerakhir);
      interval = INTERVAL_DASAR;
      idTerakhir = data.idTerakhir;
      aturJumlah(data.belumDibaca);
      if (data.notifikasi.length > 0) {
        tampilkanToast(data.notifikasi);
        document.dispatchEvent(new CustomEvent('notifikasi:baru', { detail: { notifikasi: data.notifikasi } }));
      }
    } catch (galat) {
      if (galat.status === 401) {
        hentikan();
        return;
      }
      // Gangguan sementara: perlambat percobaan berikutnya agar tidak membebani server.
      interval = Math.min(interval * 2, INTERVAL_MAKSIMAL);
    } finally {
      sedangMeminta = false;
    }
    jadwalkan();
  }

  document.addEventListener('notifikasi:jumlah-berubah', function (kejadian) {
    aturJumlah(kejadian.detail.jumlah);
  });

  document.addEventListener('visibilitychange', function () {
    if (berhenti) {
      return;
    }
    clearTimeout(penunda);
    penunda = null;
    if (!document.hidden) {
      // Tab dibuka kembali: segera menyusul notifikasi yang masuk selama tersembunyi.
      periksa();
    }
  });

  jadwalkan();
})();
