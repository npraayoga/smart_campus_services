<?php

declare(strict_types=1);

namespace Aplikasi\KasusPenggunaan\Pengajuan;

use Domain\Entitas\Pengguna;
use Domain\NilaiEnum\AksiPengajuan;
use Domain\Pengecualian\DataTidakDitemukan;
use Domain\Repositori\RepositoriPengajuan;

/**
 * Admin mulai mengerjakan layanan yang tidak memerlukan persetujuan dosen.
 * Untuk layanan yang memerlukan persetujuan, status Diproses dicapai lewat keputusan dosen.
 */
final class ProsesPengajuan
{
    public function __construct(
        private readonly RepositoriPengajuan $repositoriPengajuan,
        private readonly PenerapPerubahanStatus $penerapPerubahanStatus,
    ) {
    }

    public function jalankan(int $idPengajuan, Pengguna $pelaku): void
    {
        $pengajuan = $this->repositoriPengajuan->cariBerdasarkanId($idPengajuan)
            ?? throw new DataTidakDitemukan('Pengajuan tidak ditemukan.');

        $this->penerapPerubahanStatus->terapkan($pengajuan, AksiPengajuan::PROSES, $pelaku, 'Pengajuan mulai diproses.');
    }
}
