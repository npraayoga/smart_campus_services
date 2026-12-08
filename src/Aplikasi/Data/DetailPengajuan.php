<?php

declare(strict_types=1);

namespace Aplikasi\Data;

use Domain\Entitas\Lampiran;
use Domain\Entitas\PengajuanLayanan;
use Domain\Entitas\RiwayatStatus;

final class DetailPengajuan
{
    /**
     * @param list<RiwayatStatus> $riwayat terbaru lebih dulu
     * @param list<Lampiran> $lampiran
     */
    public function __construct(
        public readonly PengajuanLayanan $pengajuan,
        public readonly array $riwayat,
        public readonly array $lampiran,
    ) {
    }
}
