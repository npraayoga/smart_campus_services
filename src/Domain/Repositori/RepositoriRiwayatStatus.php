<?php

declare(strict_types=1);

namespace Domain\Repositori;

use Domain\Entitas\RiwayatStatus;

interface RepositoriRiwayatStatus
{
    public function simpan(RiwayatStatus $riwayat): int;

    /** Id riwayat terbaru sebuah pengajuan (0 bila belum ada); dipakai sebagai penanda versi. */
    public function ambilIdTerakhir(int $pengajuanId): int;

    /** @return list<RiwayatStatus> terbaru lebih dulu, menyertakan nama pengubah */
    public function ambilBerdasarkanPengajuan(int $pengajuanId): array;
}
