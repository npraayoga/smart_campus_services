/*
 * Validasi formulir di sisi klien dengan pesan Bahasa Indonesia di bawah isian.
 * Aktif pada <form data-validasi>. Server tetap melakukan validasi sendiri.
 */
(function () {
  function pesanUntuk(isian) {
    const keadaan = isian.validity;
    if (keadaan.valueMissing) {
      return 'Kolom ini wajib diisi.';
    }
    if (keadaan.typeMismatch && isian.type === 'email') {
      return 'Masukkan alamat email yang benar, misalnya nama@kampus.ac.id.';
    }
    if (keadaan.tooShort) {
      return 'Isi minimal ' + isian.minLength + ' karakter.';
    }
    if (keadaan.tooLong) {
      return 'Isi maksimal ' + isian.maxLength + ' karakter.';
    }
    if (keadaan.patternMismatch) {
      return isian.title || 'Format isian belum sesuai.';
    }
    return isian.validationMessage;
  }

  function wadahPesan(isian) {
    const kolom = isian.closest('.kolom-isian');
    if (!kolom) {
      return null;
    }
    let pesan = kolom.querySelector('.pesan-galat');
    if (!pesan) {
      pesan = document.createElement('p');
      pesan.className = 'pesan-galat';
      pesan.id = (isian.id || isian.name) + '-galat';
      kolom.append(pesan);
    }
    return pesan;
  }

  function tandaiGalat(isian) {
    const pesan = wadahPesan(isian);
    isian.setAttribute('aria-invalid', 'true');
    if (pesan) {
      pesan.textContent = pesanUntuk(isian);
      isian.setAttribute('aria-describedby', pesan.id);
    }
  }

  function bersihkanGalat(isian) {
    const pesan = wadahPesan(isian);
    isian.removeAttribute('aria-invalid');
    if (pesan) {
      pesan.textContent = '';
    }
  }

  document.querySelectorAll('form[data-validasi]').forEach(function (formulir) {
    formulir.noValidate = true;

    formulir.addEventListener('submit', function (kejadian) {
      const tidakValid = Array.from(formulir.elements).filter(function (isian) {
        return isian.willValidate && !isian.checkValidity();
      });
      formulir.querySelectorAll('[aria-invalid]').forEach(bersihkanGalat);
      if (tidakValid.length === 0) {
        return;
      }
      kejadian.preventDefault();
      tidakValid.forEach(tandaiGalat);
      tidakValid[0].focus();
    });

    formulir.addEventListener('input', function (kejadian) {
      if (kejadian.target.hasAttribute('aria-invalid') && kejadian.target.checkValidity()) {
        bersihkanGalat(kejadian.target);
      }
    });
  });
})();
