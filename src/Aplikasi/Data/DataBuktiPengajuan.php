<?php

declare(strict_types=1);

namespace Aplikasi\Data;

use DateTimeImmutable;
use Domain\Entitas\PengajuanLayanan;
use Domain\Entitas\Pengguna;

final class DataBuktiPengajuan
{
    public function __construct(
        public readonly PengajuanLayanan $pengajuan,
        public readonly Pengguna $pengaju,
        public readonly DateTimeImmutable $dicetakPada,
    ) {
    }
}
