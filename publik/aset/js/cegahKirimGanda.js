/* Menonaktifkan tombol kirim sementara formulir diproses agar tidak terkirim ganda. */
(function () {
  function aktifkanKembali(formulir) {
    formulir.querySelectorAll('[type="submit"][aria-busy]').forEach(function (tombol) {
      tombol.disabled = false;
      tombol.removeAttribute('aria-busy');
      if (tombol.dataset.teksAsli) {
        tombol.textContent = tombol.dataset.teksAsli;
      }
    });
  }

  document.addEventListener('submit', function (kejadian) {
    const formulir = kejadian.target;
    if (kejadian.defaultPrevented || !(formulir instanceof HTMLFormElement) || formulir.method === 'dialog') {
      return;
    }
    // Ditunda agar nilai tombol tetap ikut terkirim bersama formulir.
    setTimeout(function () {
      formulir.querySelectorAll('[type="submit"]').forEach(function (tombol) {
        tombol.dataset.teksAsli = tombol.textContent;
        tombol.disabled = true;
        tombol.setAttribute('aria-busy', 'true');
        tombol.textContent = 'Memproses...';
      });
    }, 0);
  });

  // Saat pengguna kembali lewat riwayat browser, tombol harus bisa dipakai lagi.
  window.addEventListener('pageshow', function (kejadian) {
    if (kejadian.persisted) {
      document.querySelectorAll('form').forEach(aktifkanKembali);
    }
  });
})();
