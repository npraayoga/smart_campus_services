<?php

declare(strict_types=1);

namespace Aplikasi\KasusPenggunaan\Pengajuan;

use Aplikasi\Data\DetailPengajuan;
use Domain\Entitas\Pengguna;
use Domain\Pengecualian\AksesDitolak;
use Domain\Pengecualian\DataTidakDitemukan;
use Domain\Repositori\RepositoriLampiran;
use Domain\Repositori\RepositoriPengajuan;
use Domain\Repositori\RepositoriRiwayatStatus;

final class AmbilDetailPengajuan
{
    public function __construct(
        private readonly RepositoriPengajuan $repositoriPengajuan,
        private readonly RepositoriRiwayatStatus $repositoriRiwayatStatus,
        private readonly RepositoriLampiran $repositoriLampiran,
    ) {
    }

    /**
     * @throws DataTidakDitemukan
     * @throws AksesDitolak bila pengguna bukan pemilik, dosen penyetuju, maupun Admin
     */
    public function jalankan(int $idPengajuan, Pengguna $pelaku): DetailPengajuan
    {
        $pengajuan = $this->repositoriPengajuan->cariBerdasarkanId($idPengajuan)
            ?? throw new DataTidakDitemukan('Pengajuan tidak ditemukan.');

        if (!$pengajuan->bolehDilihatOleh($pelaku)) {
            throw new AksesDitolak();
        }

        return new DetailPengajuan(
            $pengajuan,
            $this->repositoriRiwayatStatus->ambilBerdasarkanPengajuan($idPengajuan),
            $this->repositoriLampiran->ambilBerdasarkanPengajuan($idPengajuan),
        );
    }
}
