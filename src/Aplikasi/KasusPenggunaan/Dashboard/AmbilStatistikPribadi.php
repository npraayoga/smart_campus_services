<?php

declare(strict_types=1);

namespace Aplikasi\KasusPenggunaan\Dashboard;

use Aplikasi\Data\StatistikDashboard;
use Domain\Entitas\Pengguna;
use Domain\Repositori\FilterPengajuan;
use Domain\Repositori\RepositoriPengajuan;
use Domain\Repositori\RepositoriStatistik;

/** Statistik pengajuan milik sendiri untuk Mahasiswa dan Dosen; Dosen juga mendapat jumlah tugas persetujuan. */
final class AmbilStatistikPribadi
{
    private const JUMLAH_TERBARU = 5;

    public function __construct(
        private readonly RepositoriStatistik $repositoriStatistik,
        private readonly RepositoriPengajuan $repositoriPengajuan,
    ) {
    }

    public function jalankan(Pengguna $pengguna): StatistikDashboard
    {
        $idPengguna = (int) $pengguna->ambilId();
        $perStatus = $this->repositoriStatistik->hitungPerStatus($idPengguna);

        return new StatistikDashboard(
            array_sum($perStatus),
            $perStatus,
            $this->repositoriPengajuan->cari(new FilterPengajuan(pengajuId: $idPengguna), self::JUMLAH_TERBARU, 0),
            $pengguna->apakahDosen() ? $this->repositoriStatistik->hitungMenungguPersetujuan($idPengguna) : null,
        );
    }
}
