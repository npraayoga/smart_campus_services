<?php

declare(strict_types=1);

namespace Presentasi\Perantara;

use Presentasi\Pengendali\PengendaliGalat;
use Presentasi\Sesi\PenggunaSaatIni;

/** Memastikan peran pengguna termasuk yang diizinkan untuk rute; jika tidak, tampilkan 403. */
final class PerantaraOtorisasi implements Perantara
{
    /** @param list<string> $peranDiizinkan */
    public function __construct(
        private readonly PenggunaSaatIni $penggunaSaatIni,
        private readonly array $peranDiizinkan,
        private readonly PengendaliGalat $pengendaliGalat,
    ) {
    }

    public function tangani(): bool
    {
        $pengguna = $this->penggunaSaatIni->ambil();
        if ($pengguna !== null && in_array($pengguna->ambilPeran()->value, $this->peranDiizinkan, true)) {
            return true;
        }
        $this->pengendaliGalat->dilarang();

        return false;
    }
}
