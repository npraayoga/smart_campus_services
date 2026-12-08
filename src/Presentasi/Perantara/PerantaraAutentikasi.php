<?php

declare(strict_types=1);

namespace Presentasi\Perantara;

use Aplikasi\KasusPenggunaan\Autentikasi\LogoutPengguna;
use Presentasi\Http\Permintaan;
use Presentasi\Http\Respons;
use Presentasi\Pengendali\PengendaliGalat;
use Presentasi\Sesi\PenggunaSaatIni;

/**
 * Pengguna yang belum masuk (atau akunnya sudah dinonaktifkan) diarahkan ke halaman login.
 * Untuk permintaan API, jawabannya JSON 401 agar JavaScript dapat menanganinya.
 */
final class PerantaraAutentikasi implements Perantara
{
    public function __construct(
        private readonly PenggunaSaatIni $penggunaSaatIni,
        private readonly LogoutPengguna $logoutPengguna,
        private readonly PengendaliGalat $pengendaliGalat,
    ) {
    }

    public function tangani(): bool
    {
        if ($this->penggunaSaatIni->ambil() !== null) {
            return true;
        }
        $this->logoutPengguna->jalankan();

        if (Permintaan::apakahApi()) {
            $this->pengendaliGalat->belumMasuk();
        } else {
            Respons::alihkan('/masuk');
        }

        return false;
    }
}
