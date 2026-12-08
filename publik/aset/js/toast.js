/* Menampilkan pemberitahuan singkat (toast) di pojok kanan bawah. */
(function () {
  const DURASI_BAWAAN = 5000;

  function buatTombolTutup(toast) {
    const tombol = document.createElement('button');
    tombol.type = 'button';
    tombol.className = 'tutup';
    tombol.setAttribute('aria-label', 'Tutup pemberitahuan');
    tombol.textContent = '×';
    tombol.addEventListener('click', function () {
      hilangkanToast(toast);
    });
    return tombol;
  }

  function hilangkanToast(toast) {
    toast.classList.add('keluar');
    setTimeout(function () {
      toast.remove();
    }, 200);
  }

  /**
   * @param {string} pesan
   * @param {'info'|'sukses'|'bahaya'|'peringatan'} jenis
   * @param {number} durasi milidetik sebelum hilang otomatis
   */
  window.tampilkanToast = function (pesan, jenis, durasi) {
    const wadah = document.getElementById('wadah-toast');
    if (!wadah) {
      return;
    }
    const toast = document.createElement('div');
    toast.className = 'toast toast-' + (jenis || 'info');

    const isi = document.createElement('div');
    isi.className = 'isi';
    isi.textContent = pesan;

    toast.append(isi, buatTombolTutup(toast));
    wadah.append(toast);
    setTimeout(function () {
      hilangkanToast(toast);
    }, durasi || DURASI_BAWAAN);
  };

  // Tombol demo: <button data-toast="Pesan" data-jenis="sukses">
  document.addEventListener('click', function (kejadian) {
    const pemicu = kejadian.target.closest('[data-toast]');
    if (pemicu) {
      window.tampilkanToast(pemicu.dataset.toast, pemicu.dataset.jenis);
    }
  });
})();
