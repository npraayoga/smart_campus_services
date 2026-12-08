/*
 * Pembungkus fetch untuk API JSON aplikasi. Otomatis menyertakan token CSRF dan
 * melempar galat (dengan properti status) bila jawaban bukan {"berhasil": true}.
 */
(function () {
  function ambilTokenCsrf() {
    const meta = document.querySelector('meta[name="token-csrf"]');
    return meta ? meta.content : '';
  }

  async function minta(alamat, metode) {
    const respons = await fetch(alamat, {
      method: metode,
      headers: { Accept: 'application/json', 'X-CSRF-Token': ambilTokenCsrf() },
      cache: 'no-store',
    });

    let hasil = null;
    try {
      hasil = await respons.json();
    } catch (galatBaca) {
      hasil = null;
    }

    if (!respons.ok || !hasil || !hasil.berhasil) {
      const galat = new Error((hasil && hasil.pesan) || 'Permintaan gagal. Silakan coba lagi.');
      galat.status = respons.status;
      throw galat;
    }
    return hasil.data;
  }

  window.klienApi = {
    ambil: function (alamat) { return minta(alamat, 'GET'); },
    kirim: function (alamat) { return minta(alamat, 'POST'); },
  };
})();
