<?php

declare(strict_types=1);

namespace Aplikasi\Kontrak;

/**
 * Kontrak untuk memeriksa apakah penyimpanan data dapat dijangkau.
 */
interface PemeriksaSistem
{
    /**
     * @return array{tersambung: bool, jumlah_tabel: int, pesan: string}
     */
    public function periksaBasisData(): array;
}
