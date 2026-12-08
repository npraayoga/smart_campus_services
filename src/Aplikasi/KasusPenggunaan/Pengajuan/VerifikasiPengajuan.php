<?php

declare(strict_types=1);

namespace Aplikasi\KasusPenggunaan\Pengajuan;

use Domain\Entitas\Pengguna;
use Domain\Entitas\PengajuanLayanan;
use Domain\NilaiEnum\AksiPengajuan;
use Domain\Pengecualian\DataTidakDitemukan;
use Domain\Repositori\RepositoriPengajuan;

/** Admin menyatakan pengajuan lengkap dan layak diproses. Admin menjadi penangan pengajuan. */
final class VerifikasiPengajuan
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

        $this->penerapPerubahanStatus->terapkan(
            $pengajuan,
            AksiPengajuan::VERIFIKASI,
            $pelaku,
            'Pengajuan diverifikasi dan dinyatakan lengkap.',
            static fn (PengajuanLayanan $p) => $p->tetapkanPenangan((int) $pelaku->ambilId()),
        );
    }
}
