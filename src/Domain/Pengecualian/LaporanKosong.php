<?php

declare(strict_types=1);

namespace Domain\Pengecualian;

use RuntimeException;

/** Filter laporan tidak menghasilkan data satu pun, sehingga PDF tidak dibuat. */
final class LaporanKosong extends RuntimeException
{
    public function __construct()
    {
        parent::__construct('Tidak ada data pada periode ini.');
    }
}
