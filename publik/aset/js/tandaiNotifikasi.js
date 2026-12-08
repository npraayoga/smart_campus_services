/*
 * Aksi "Tandai dibaca" (satu notifikasi) dan "Tandai semua dibaca" lewat API,
 * pada halaman Notifikasi maupun panel lonceng.
 *   <button data-baca-notifikasi="ID">   <button data-baca-semua>
 */
(function () {
  if (!window.klienApi) {
    return;
  }

  function umumkanJumlah(jumlah) {
    document.dispatchEvent(new CustomEvent('notifikasi:jumlah-berubah', { detail: { jumlah: jumlah } }));
  }

  function tandaiTampilanSudahDibaca(butir) {
    butir.classList.remove('belum-dibaca');
    const penanda = butir.querySelector('.penanda-baru');
    if (penanda) {
      penanda.remove();
    }
    const tombolBaca = butir.querySelector('[data-baca-notifikasi]');
    if (tombolBaca) {
      tombolBaca.remove();
    }
  }

  function tampilkanToast(pesan, jenis) {
    if (typeof window.tampilkanToast === 'function') {
      window.tampilkanToast(pesan, jenis);
    }
  }

  async function bacaSatu(tombol) {
    tombol.disabled = true;
    try {
      const data = await window.klienApi.kirim('/api/notifikasi/' + encodeURIComponent(tombol.dataset.bacaNotifikasi) + '/baca');
      const butir = tombol.closest('.butir-notifikasi');
      if (butir) {
        tandaiTampilanSudahDibaca(butir);
      }
      umumkanJumlah(data.belumDibaca);
    } catch (galat) {
      tombol.disabled = false;
      tampilkanToast(galat.message, 'bahaya');
    }
  }

  async function bacaSemua(tombol) {
    tombol.disabled = true;
    try {
      await window.klienApi.kirim('/api/notifikasi/baca-semua');
      document.querySelectorAll('.butir-notifikasi.belum-dibaca').forEach(tandaiTampilanSudahDibaca);
      umumkanJumlah(0);
      tampilkanToast('Semua notifikasi sudah ditandai dibaca.', 'sukses');
    } catch (galat) {
      tampilkanToast(galat.message, 'bahaya');
    } finally {
      tombol.disabled = false;
    }
  }

  document.addEventListener('click', function (kejadian) {
    const tombolSemua = kejadian.target.closest('[data-baca-semua]');
    if (tombolSemua) {
      kejadian.preventDefault();
      bacaSemua(tombolSemua);
      return;
    }
    const tombolSatu = kejadian.target.closest('[data-baca-notifikasi]');
    if (tombolSatu) {
      kejadian.preventDefault();
      bacaSatu(tombolSatu);
    }
  });
})();
