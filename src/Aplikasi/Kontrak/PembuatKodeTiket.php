<?php

declare(strict_types=1);

namespace Aplikasi\Kontrak;

interface PembuatKodeTiket
{
    /** Membuat nomor tiket berformat SCS-YYYYMM-NNNN yang belum dipakai. */
    public function buat(): string;
}
