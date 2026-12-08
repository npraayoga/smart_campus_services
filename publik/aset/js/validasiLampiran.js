/*
 * Memeriksa lampiran di sisi klien sebelum dikirim: jumlah, ukuran, dan jenis berkas.
 * Pakai: <input type="file" data-validasi-lampiran data-maks-berkas="3" data-maks-ukuran="2097152">
 * Server tetap memeriksa ulang.
 */
(function () {
  const JENIS_DIIZINKAN = ['application/pdf', 'image/jpeg', 'image/png'];

  function cariPesan(isian) {
    return document.getElementById(isian.id + '-galat');
  }

  function tampilkanPesan(isian, teks) {
    const pesan = cariPesan(isian);
    if (pesan) {
      pesan.textContent = teks;
    }
    if (teks) {
      isian.setAttribute('aria-invalid', 'true');
    } else {
      isian.removeAttribute('aria-invalid');
    }
  }

  function periksa(isian) {
    const maksBerkas = Number(isian.dataset.maksBerkas) || 3;
    const maksUkuran = Number(isian.dataset.maksUkuran) || 2097152;
    const daftar = Array.from(isian.files);

    if (daftar.length > maksBerkas) {
      return 'Lampiran maksimal ' + maksBerkas + ' berkas.';
    }
    for (const berkas of daftar) {
      if (berkas.size > maksUkuran) {
        return 'Berkas "' + berkas.name + '" terlalu besar. Maksimal 2 MB per berkas.';
      }
      if (!JENIS_DIIZINKAN.includes(berkas.type)) {
        return 'Berkas "' + berkas.name + '" bukan PDF, JPG, atau PNG.';
      }
    }
    return '';
  }

  document.querySelectorAll('input[data-validasi-lampiran]').forEach(function (isian) {
    isian.addEventListener('change', function () {
      const pesan = periksa(isian);
      tampilkanPesan(isian, pesan);
      if (pesan) {
        isian.value = '';
      }
    });
  });
})();
