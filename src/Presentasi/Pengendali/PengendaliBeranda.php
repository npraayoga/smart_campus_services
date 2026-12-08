<?php

declare(strict_types=1);

namespace Presentasi\Pengendali;

use Presentasi\Http\Respons;
use Presentasi\Sesi\PenggunaSaatIni;

/** Alamat "/" hanya mengarahkan ke dashboard atau halaman login. */
final class PengendaliBeranda
{
    public function __construct(private readonly PenggunaSaatIni $penggunaSaatIni)
    {
    }

    public function arahkan(): void
    {
        Respons::alihkan($this->penggunaSaatIni->ambil() === null ? '/masuk' : '/dashboard');
    }
}
