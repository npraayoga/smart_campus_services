<?php

declare(strict_types=1);

namespace Aplikasi\KasusPenggunaan\Pengajuan;

use Aplikasi\Kontrak\PengelolaTransaksi;
use Domain\Entitas\Pengguna;
use Domain\Entitas\RiwayatStatus;
use Domain\NilaiEnum\StatusPengajuan;
use Domain\Pengecualian\AksesDitolak;
use Domain\Pengecualian\DataTidakDitemukan;
use Domain\Pengecualian\TransisiStatusTidakValid;
use Domain\Repositori\RepositoriPengajuan;
use Domain\Repositori\RepositoriRiwayatStatus;

final class BatalkanPengajuan
{
    public function __construct(
        private readonly RepositoriPengajuan $repositoriPengajuan,
        private readonly RepositoriRiwayatStatus $repositoriRiwayatStatus,
        private readonly PengelolaTransaksi $pengelolaTransaksi,
    ) {
    }

    /**
     * @throws DataTidakDitemukan
     * @throws AksesDitolak bila pelaku bukan pemilik pengajuan
     * @throws TransisiStatusTidakValid bila status bukan lagi Diajukan
     */
    public function jalankan(int $idPengajuan, Pengguna $pelaku): void
    {
        $pengajuan = $this->repositoriPengajuan->cariBerdasarkanId($idPengajuan)
            ?? throw new DataTidakDitemukan('Pengajuan tidak ditemukan.');

        if ($pengajuan->ambilPengajuId() !== $pelaku->ambilId()) {
            throw new AksesDitolak('Hanya pengaju yang dapat membatalkan pengajuan ini.');
        }

        $statusLama = $pengajuan->ambilStatus();
        $pengajuan->ubahStatus(StatusPengajuan::DIBATALKAN);

        $this->pengelolaTransaksi->jalankan(function () use ($pengajuan, $pelaku, $statusLama): void {
            $this->repositoriPengajuan->simpan($pengajuan);
            $this->repositoriRiwayatStatus->simpan(new RiwayatStatus(
                null,
                (int) $pengajuan->ambilId(),
                (int) $pelaku->ambilId(),
                $statusLama,
                StatusPengajuan::DIBATALKAN,
                'Dibatalkan oleh pengaju.',
            ));
        });
    }
}
