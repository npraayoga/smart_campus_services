/*
 * Melacak status pengajuan secara berkala (polling setiap 5 detik) tanpa memuat ulang halaman.
 * Aktif pada elemen [data-polling-status] dengan atribut data-url-status, data-versi, dan data-final.
 * Polling berhenti saat status sudah final dan dijeda saat tab tersembunyi.
 */
(function () {
  const akar = document.querySelector('[data-polling-status]');
  if (!akar || akar.dataset.final === '1') {
    return;
  }

  const ALAMAT = akar.dataset.urlStatus;
  const INTERVAL_DASAR = 5000;
  const INTERVAL_MAKSIMAL = 30000;

  let versi = Number(akar.dataset.versi) || 0;
  let interval = INTERVAL_DASAR;
  let penunda = null;
  let berhenti = false;
  let sedangMeminta = false;

  function gantiIsi(idElemen, html) {
    const elemen = document.getElementById(idElemen);
    if (elemen && typeof html === 'string') {
      // HTML berasal dari server (komponen PHP yang sudah di-escape), bukan dari masukan pengguna mentah.
      elemen.innerHTML = html;
    }
  }

  function perbaruiTindakan(aksiBaru) {
    const area = document.getElementById('area-tindakan');
    if (!area) {
      return;
    }
    const sekarang = aksiBaru.join(',');
    if ((area.dataset.aksi || '') === sekarang) {
      return;
    }
    // Tombol dan formulir lama sudah tidak sesuai dengan status baru, jadi dilepas.
    area.dataset.aksi = sekarang;
    area.replaceChildren();
    if (aksiBaru.length === 0) {
      return;
    }

    const info = document.createElement('div');
    info.className = 'pemberitahuan pemberitahuan-info';
    info.setAttribute('role', 'status');
    const isi = document.createElement('div');
    const judul = document.createElement('strong');
    judul.textContent = 'Ada tindakan baru untuk Anda.';
    const tautan = document.createElement('a');
    tautan.href = window.location.href;
    tautan.textContent = 'Muat ulang halaman';
    isi.append(judul, 'Status pengajuan berubah. ', tautan, ' untuk melihat tindakan terbaru.');
    info.append(isi);
    area.append(info);
  }

  function terapkan(data) {
    gantiIsi('badge-status-pengajuan', data.html.badge);
    gantiIsi('rincian-pengajuan', data.html.rincian);
    gantiIsi('catatan-pengajuan', data.html.catatan);
    gantiIsi('stepper-pengajuan', data.html.stepper);
    gantiIsi('riwayat-pengajuan', data.html.riwayat);
    perbaruiTindakan(data.aksiTersedia || []);
    versi = data.versi;

    if (typeof window.tampilkanToast === 'function') {
      window.tampilkanToast('Status diperbarui: ' + data.labelStatus + '.', 'info');
    }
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
      const respons = await fetch(ALAMAT + '?versi=' + versi, {
        headers: { Accept: 'application/json' },
        cache: 'no-store',
      });
      if (respons.status === 401) {
        hentikan();
        if (typeof window.tampilkanToast === 'function') {
          window.tampilkanToast('Sesi Anda berakhir. Muat ulang halaman lalu masuk kembali.', 'peringatan', 10000);
        }
        return;
      }
      if (respons.status === 403 || respons.status === 404) {
        hentikan();
        return;
      }
      const hasil = await respons.json();
      if (!hasil.berhasil) {
        throw new Error(hasil.pesan || 'Gagal memuat status.');
      }
      interval = INTERVAL_DASAR;
      if (hasil.data.berubah) {
        terapkan(hasil.data);
      }
      if (hasil.data.final) {
        hentikan();
        return;
      }
    } catch (galat) {
      // Gangguan jaringan atau server: perlambat percobaan berikutnya agar tidak membebani server.
      interval = Math.min(interval * 2, INTERVAL_MAKSIMAL);
    } finally {
      sedangMeminta = false;
    }
    jadwalkan();
  }

  document.addEventListener('visibilitychange', function () {
    if (berhenti) {
      return;
    }
    if (document.hidden) {
      clearTimeout(penunda);
      penunda = null;
    } else {
      // Tab dibuka kembali: segera periksa untuk mengejar perubahan selama tab tersembunyi.
      clearTimeout(penunda);
      penunda = null;
      periksa();
    }
  });

  jadwalkan();
})();
