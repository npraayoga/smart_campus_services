/*
 * Menggambar grafik dashboard Admin (batang per jenis layanan, garis tren 6 bulan) dengan Chart.js lokal.
 * Aktif pada #dashboard[data-admin="1"]; data awal dari #data-awal-grafik, pembaruan dari modul pembaruDashboard.js.
 */
(function () {
  const akar = document.getElementById('dashboard');
  const kanvasJenis = document.getElementById('grafik-jenis-layanan');
  const kanvasTren = document.getElementById('grafik-tren');
  if (!akar || !kanvasJenis || !kanvasTren || typeof window.Chart === 'undefined') {
    return;
  }

  const gaya = getComputedStyle(document.documentElement);
  const warnaPink = gaya.getPropertyValue('--warna-pink').trim() || '#BE4A68';
  const warnaPinkLembut = gaya.getPropertyValue('--warna-pink-lembut').trim() || '#FBE9EE';
  const warnaTeks = gaya.getPropertyValue('--warna-teks-redup').trim() || '#6B6368';
  const warnaGaris = gaya.getPropertyValue('--warna-garis').trim() || '#EBE3E0';

  window.Chart.defaults.font.family = gaya.getPropertyValue('--font-utama').trim() || 'system-ui, sans-serif';
  window.Chart.defaults.font.size = 14;
  window.Chart.defaults.color = warnaTeks;

  const sumbuBilanganBulat = {
    beginAtZero: true,
    ticks: { precision: 0 },
    grid: { color: warnaGaris },
    border: { display: false },
  };

  function singkat(teks) {
    return teks.length > 24 ? teks.slice(0, 23).trimEnd() + '…' : teks;
  }

  const grafikJenis = new window.Chart(kanvasJenis, {
    type: 'bar',
    data: { labels: [], datasets: [{ label: 'Jumlah pengajuan', data: [], backgroundColor: warnaPink, borderRadius: 6, maxBarThickness: 36 }] },
    options: {
      indexAxis: 'y',
      responsive: true,
      maintainAspectRatio: false,
      animation: { duration: 250 },
      plugins: { legend: { display: false } },
      scales: {
        x: sumbuBilanganBulat,
        y: {
          grid: { display: false },
          border: { display: false },
          // Nama panjang disingkat agar tidak terpotong; nama lengkap tetap tampil di tooltip dan keterangan teks.
          ticks: { callback: function (nilai) { return singkat(this.getLabelForValue(nilai)); } },
        },
      },
    },
  });

  const grafikTren = new window.Chart(kanvasTren, {
    type: 'line',
    data: { labels: [], datasets: [{ label: 'Jumlah pengajuan', data: [], borderColor: warnaPink, backgroundColor: warnaPinkLembut, fill: true, tension: 0.3, pointRadius: 4, pointBackgroundColor: warnaPink }] },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      animation: { duration: 250 },
      plugins: { legend: { display: false } },
      scales: { y: sumbuBilanganBulat, x: { grid: { display: false }, border: { display: false } } },
    },
  });

  function ringkas(daftar, ambilLabel) {
    return daftar.map(function (butir) { return ambilLabel(butir) + ': ' + butir.jumlah; }).join('; ');
  }

  function isiGrafik(grafik, kanvas, keterangan, daftar, ambilLabel, pesanKosong) {
    grafik.data.labels = daftar.map(ambilLabel);
    grafik.data.datasets[0].data = daftar.map(function (butir) { return butir.jumlah; });
    grafik.update();
    // Alternatif teks untuk pembaca layar dan pengguna yang kesulitan membaca grafik.
    const adaData = daftar.some(function (butir) { return butir.jumlah > 0; });
    keterangan.textContent = adaData ? ringkas(daftar, ambilLabel) : pesanKosong;
    kanvas.setAttribute('aria-label', kanvas.getAttribute('aria-label').split('. ')[0] + (adaData ? '. ' + ringkas(daftar, ambilLabel) : '. ' + pesanKosong));
  }

  function perbarui(data) {
    isiGrafik(grafikJenis, kanvasJenis, document.getElementById('keterangan-jenis-layanan'),
      data.perJenisLayanan, function (butir) { return butir.nama; }, 'Belum ada pengajuan.');
    isiGrafik(grafikTren, kanvasTren, document.getElementById('keterangan-tren'),
      data.tren, function (butir) { return butir.label; }, 'Belum ada pengajuan dalam 6 bulan terakhir.');
  }

  document.addEventListener('dashboard:diperbarui', function (kejadian) {
    if (kejadian.detail.perJenisLayanan && kejadian.detail.tren) {
      perbarui(kejadian.detail);
    }
  });

  const dataAwal = document.getElementById('data-awal-grafik');
  if (dataAwal) {
    perbarui(JSON.parse(dataAwal.textContent));
  }
})();
