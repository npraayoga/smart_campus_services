<?php

declare(strict_types=1);

namespace Presentasi\Perantara;

use Presentasi\Http\Respons;
use Presentasi\Sesi\PenggunaSaatIni;

/** Halaman login dan registrasi hanya untuk yang belum masuk. */
final class PerantaraTamu implements Perantara
{
    public function __construct(private readonly PenggunaSaatIni $penggunaSaatIni)
    {
    }

    public function tangani(): bool
    {
        if ($this->penggunaSaatIni->ambil() === null) {
            return true;
        }
        Respons::alihkan('/dashboard');

        return false;
    }
}
