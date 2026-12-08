<?php

declare(strict_types=1);

namespace Presentasi\Perantara;

use Aplikasi\KasusPenggunaan\Autentikasi\LogoutPengguna;
use Presentasi\Http\Respons;
use Presentasi\Sesi\PenggunaSaatIni;

/** Pengguna yang belum masuk (atau akunnya sudah dinonaktifkan) diarahkan ke halaman login. */
final class PerantaraAutentikasi implements Perantara
{
    public function __construct(
        private readonly PenggunaSaatIni $penggunaSaatIni,
        private readonly LogoutPengguna $logoutPengguna,
    ) {
    }

    public function tangani(): bool
    {
        if ($this->penggunaSaatIni->ambil() !== null) {
            return true;
        }
        $this->logoutPengguna->jalankan();
        Respons::alihkan('/masuk');

        return false;
    }
}
