/*
 * Memperbarui kartu angka, daftar pengajuan terbaru, dan grafik dashboard tanpa memuat ulang halaman.
 * Data diambil dari /api/dashboard/statistik setiap 30 detik; dijeda saat tab tersembunyi.
 * Grafik diperbarui modul grafikDashboard.js lewat kejadian 'dashboard:diperbarui'.
 */
(function () {
  const akar = document.getElementById('dashboard');
  if (!akar || !window.klienApi) {
    return;
  }

  const ALAMAT = akar.dataset.urlStatistik;
  const INTERVAL_DASAR = 30000;
  const INTERVAL_MAKSIMAL = 120000;

  let interval = INTERVAL_DASAR;
  let penunda = null;
  let berhenti = false;
  let sedangMeminta = false;

  function formatAngka(nilai) {
    return nilai === null || nilai === undefined ? '-' : String(nilai).replace('.', ',');
  }

  function isiAngka(kunci, nilai) {
    const elemen = akar.querySelector('[data-statistik="' + kunci + '"]');
    if (elemen) {
      elemen.textContent = formatAngka(nilai);
    }
  }

  function terapkan(data) {
    isiAngka('total', data.total);
    isiAngka('menungguPersetujuan', data.menungguPersetujuan);
    isiAngka('rataRataHari', data.rataRataHari);
    Object.keys(data.perStatus).forEach(function (status) {
      isiAngka('status-' + status, data.perStatus[status]);
    });
    const terbaru = document.getElementById('pengajuan-terbaru');
    if (terbaru && typeof data.htmlTerbaru === 'string') {
      // HTML berasal dari komponen PHP di server (sudah di-escape), bukan dari masukan mentah.
      terbaru.innerHTML = data.htmlTerbaru;
    }
    document.dispatchEvent(new CustomEvent('dashboard:diperbarui', { detail: data }));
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
      terapkan(await window.klienApi.ambil(ALAMAT));
      interval = INTERVAL_DASAR;
    } catch (galat) {
      if (galat.status === 401 || galat.status === 403) {
        berhenti = true;
        return;
      }
      interval = Math.min(interval * 2, INTERVAL_MAKSIMAL);
    } finally {
      sedangMeminta = false;
    }
    jadwalkan();
  }

  document.addEventListener('visibilitychange', function () {
    clearTimeout(penunda);
    penunda = null;
    if (!berhenti && !document.hidden) {
      periksa();
    }
  });

  jadwalkan();
})();
