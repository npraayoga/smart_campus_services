<?php

declare(strict_types=1);

namespace Aplikasi\KasusPenggunaan\Pengajuan;

use Aplikasi\Data\RingkasanStatusPengajuan;
use Domain\Entitas\Pengguna;
use Domain\Pengecualian\AksesDitolak;
use Domain\Pengecualian\DataTidakDitemukan;
use Domain\Repositori\RepositoriPengajuan;
use Domain\Repositori\RepositoriRiwayatStatus;

/**
 * Status terbaru pengajuan untuk polling. Bila versi yang dimiliki klien sudah yang terbaru,
 * riwayat tidak dimuat sehingga permintaan tetap ringan.
 */
final class AmbilStatusPengajuan
{
    public function __construct(
        private readonly RepositoriPengajuan $repositoriPengajuan,
        private readonly RepositoriRiwayatStatus $repositoriRiwayatStatus,
    ) {
    }

    /**
     * @throws DataTidakDitemukan
     * @throws AksesDitolak bila pengguna bukan pemilik, dosen penyetuju, maupun Admin
     */
    public function jalankan(int $idPengajuan, Pengguna $pelaku, int $versiKlien): RingkasanStatusPengajuan
    {
        $pengajuan = $this->repositoriPengajuan->cariBerdasarkanId($idPengajuan)
            ?? throw new DataTidakDitemukan('Pengajuan tidak ditemukan.');

        if (!$pengajuan->bolehDilihatOleh($pelaku)) {
            throw new AksesDitolak();
        }

        $versiTerbaru = $this->repositoriRiwayatStatus->ambilIdTerakhir($idPengajuan);
        if ($versiTerbaru === $versiKlien) {
            return new RingkasanStatusPengajuan($pengajuan, [], $versiTerbaru, false);
        }

        return new RingkasanStatusPengajuan(
            $pengajuan,
            $this->repositoriRiwayatStatus->ambilBerdasarkanPengajuan($idPengajuan),
            $versiTerbaru,
            true,
        );
    }
}
