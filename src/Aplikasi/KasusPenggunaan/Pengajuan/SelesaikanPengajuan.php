<?php

declare(strict_types=1);

namespace Aplikasi\KasusPenggunaan\Pengajuan;

use Aplikasi\Validasi\PemeriksaIsian;
use Domain\Entitas\Pengguna;
use Domain\NilaiEnum\AksiPengajuan;
use Domain\Pengecualian\DataTidakDitemukan;
use Domain\Repositori\RepositoriPengajuan;

final class SelesaikanPengajuan
{
    public function __construct(
        private readonly RepositoriPengajuan $repositoriPengajuan,
        private readonly PenerapPerubahanStatus $penerapPerubahanStatus,
    ) {
    }

    /** @throws \Domain\Pengecualian\DataTidakValid bila catatan penyelesaian kosong */
    public function jalankan(int $idPengajuan, Pengguna $pelaku, string $catatan): void
    {
        $pengajuan = $this->repositoriPengajuan->cariBerdasarkanId($idPengajuan)
            ?? throw new DataTidakDitemukan('Pengajuan tidak ditemukan.');

        $pengajuan->pastikanBolehMelakukan(AksiPengajuan::SELESAI, $pelaku);

        $catatan = trim($catatan);
        $pemeriksa = new PemeriksaIsian();
        $pemeriksa->wajib('catatan', $catatan, 'Catatan penyelesaian');
        $pemeriksa->panjangMaksimal('catatan', $catatan, 1000, 'Catatan penyelesaian');
        $pemeriksa->lemparBilaGagal();

        $this->penerapPerubahanStatus->terapkan($pengajuan, AksiPengajuan::SELESAI, $pelaku, $catatan);
    }
}
