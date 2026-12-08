<?php

declare(strict_types=1);

namespace Aplikasi\KasusPenggunaan\Pengajuan;

use Aplikasi\Validasi\PemeriksaIsian;
use Domain\Entitas\Pengguna;
use Domain\NilaiEnum\AksiPengajuan;
use Domain\Pengecualian\DataTidakDitemukan;
use Domain\Repositori\RepositoriPengajuan;

final class TolakPengajuan
{
    public function __construct(
        private readonly RepositoriPengajuan $repositoriPengajuan,
        private readonly PenerapPerubahanStatus $penerapPerubahanStatus,
    ) {
    }

    /** @throws \Domain\Pengecualian\DataTidakValid bila alasan kosong */
    public function jalankan(int $idPengajuan, Pengguna $pelaku, string $alasan): void
    {
        $pengajuan = $this->repositoriPengajuan->cariBerdasarkanId($idPengajuan)
            ?? throw new DataTidakDitemukan('Pengajuan tidak ditemukan.');

        $pengajuan->pastikanBolehMelakukan(AksiPengajuan::TOLAK, $pelaku);

        $alasan = trim($alasan);
        $pemeriksa = new PemeriksaIsian();
        $pemeriksa->wajib('alasan', $alasan, 'Alasan penolakan');
        $pemeriksa->panjangMaksimal('alasan', $alasan, 1000, 'Alasan penolakan');
        $pemeriksa->lemparBilaGagal();

        $this->penerapPerubahanStatus->terapkan($pengajuan, AksiPengajuan::TOLAK, $pelaku, $alasan);
    }
}
