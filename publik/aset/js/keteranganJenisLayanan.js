/* Menampilkan keterangan jenis layanan yang sedang dipilih pada formulir pengajuan. */
(function () {
  const pilihan = document.getElementById('isian-jenis_layanan_id');
  if (!pilihan) {
    return;
  }

  function perbarui() {
    document.querySelectorAll('[data-keterangan-jenis]').forEach(function (keterangan) {
      keterangan.hidden = keterangan.dataset.keteranganJenis !== pilihan.value;
    });
  }

  pilihan.addEventListener('change', perbarui);
  perbarui();
})();
