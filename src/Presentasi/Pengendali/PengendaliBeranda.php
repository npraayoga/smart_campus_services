<?php

declare(strict_types=1);

namespace Presentasi\Pengendali;

use Aplikasi\KasusPenggunaan\Sistem\PeriksaKesehatanSistem;
use Presentasi\Tampilan\Penampil;

final class PengendaliBeranda
{
    public function __construct(
        private readonly PeriksaKesehatanSistem $periksaKesehatanSistem,
        private readonly string $namaAplikasi,
    ) {
    }

    public function tampilkan(): void
    {
        Penampil::tampilkan('beranda', [
            'namaAplikasi' => $this->namaAplikasi,
            'kesehatan' => $this->periksaKesehatanSistem->jalankan(),
        ]);
    }
}
