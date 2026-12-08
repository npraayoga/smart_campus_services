<?php

declare(strict_types=1);

namespace Aplikasi\KasusPenggunaan\Pengajuan;

use Domain\Entitas\Pengguna;
use Domain\NilaiEnum\AksiPengajuan;
use Domain\Pengecualian\DataTidakDitemukan;
use Domain\Repositori\RepositoriPengajuan;

final class BatalkanPengajuan
{
    public function __construct(
        private readonly RepositoriPengajuan $repositoriPengajuan,
        private readonly PenerapPerubahanStatus $penerapPerubahanStatus,
    ) {
    }

    /**
     * @throws DataTidakDitemukan
     * @throws \Domain\Pengecualian\AksesDitolak bila pelaku bukan pemilik pengajuan
     * @throws \Domain\Pengecualian\TransisiStatusTidakValid bila status bukan lagi Diajukan
     */
    public function jalankan(int $idPengajuan, Pengguna $pelaku): void
    {
        $pengajuan = $this->repositoriPengajuan->cariBerdasarkanId($idPengajuan)
            ?? throw new DataTidakDitemukan('Pengajuan tidak ditemukan.');

        $this->penerapPerubahanStatus->terapkan($pengajuan, AksiPengajuan::BATALKAN, $pelaku, 'Dibatalkan oleh pengaju.');
    }
}
