<?php

declare(strict_types=1);

namespace Domain\Repositori;

use Domain\Entitas\RiwayatStatus;

interface RepositoriRiwayatStatus
{
    public function simpan(RiwayatStatus $riwayat): int;

    /** @return list<RiwayatStatus> terbaru lebih dulu, menyertakan nama pengubah */
    public function ambilBerdasarkanPengajuan(int $pengajuanId): array;
}
