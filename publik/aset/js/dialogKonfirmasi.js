/*
 * Dialog konfirmasi untuk aksi penting.
 * Pakai atribut pada tombol atau tautan:
 *   data-konfirmasi="Pesan"  data-judul-konfirmasi="Judul"  data-label-konfirmasi="Ya, batalkan"
 */
(function () {
  let dialog = null;

  function pastikanDialog() {
    if (dialog) {
      return dialog;
    }
    dialog = document.createElement('dialog');
    dialog.className = 'dialog-konfirmasi';
    dialog.setAttribute('aria-labelledby', 'judul-dialog-konfirmasi');
    dialog.innerHTML =
      '<form method="dialog">' +
      '<h2 id="judul-dialog-konfirmasi"></h2>' +
      '<p class="pesan"></p>' +
      '<div class="aksi">' +
      '<button type="submit" value="batal" class="tombol tombol-sekunder">Batal</button>' +
      '<button type="submit" value="ya" class="tombol tombol-bahaya"></button>' +
      '</div></form>';
    document.body.append(dialog);
    return dialog;
  }

  function tanya(pemicu, sesudahYa) {
    const kotak = pastikanDialog();
    kotak.querySelector('h2').textContent = pemicu.dataset.judulKonfirmasi || 'Apakah Anda yakin?';
    kotak.querySelector('.pesan').textContent = pemicu.dataset.konfirmasi;
    kotak.querySelector('[value="ya"]').textContent = pemicu.dataset.labelKonfirmasi || 'Ya, lanjutkan';
    kotak.returnValue = '';
    kotak.addEventListener('close', function ({ target }) {
      if (target.returnValue === 'ya') {
        sesudahYa();
      }
      pemicu.focus();
    }, { once: true });
    kotak.showModal();
  }

  document.addEventListener('click', function (kejadian) {
    const pemicu = kejadian.target.closest('[data-konfirmasi]');
    if (!pemicu) {
      return;
    }
    if (pemicu.dataset.sudahDikonfirmasi) {
      delete pemicu.dataset.sudahDikonfirmasi;
      return;
    }
    kejadian.preventDefault();
    if (typeof HTMLDialogElement === 'undefined') {
      if (window.confirm(pemicu.dataset.konfirmasi)) {
        pemicu.dataset.sudahDikonfirmasi = '1';
        pemicu.click();
      }
      return;
    }
    tanya(pemicu, function () {
      pemicu.dataset.sudahDikonfirmasi = '1';
      pemicu.click();
    });
  });
})();
