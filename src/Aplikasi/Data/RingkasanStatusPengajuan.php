<?php

declare(strict_types=1);

namespace Aplikasi\Data;

use Domain\Entitas\PengajuanLayanan;
use Domain\Entitas\RiwayatStatus;

/** Status terkini sebuah pengajuan untuk keperluan pelacakan (polling). */
final class RingkasanStatusPengajuan
{
    /**
     * @param list<RiwayatStatus> $riwayat terbaru lebih dulu; kosong bila tidak ada perubahan sejak versi klien
     * @param int $versi id riwayat terakhir; naik setiap kali status berubah
     */
    public function __construct(
        public readonly PengajuanLayanan $pengajuan,
        public readonly array $riwayat,
        public readonly int $versi,
        public readonly bool $berubah,
    ) {
    }
}
