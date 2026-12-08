<?php

declare(strict_types=1);

namespace Aplikasi\KasusPenggunaan\Pengajuan;

use Aplikasi\Data\BerkasUnduhan;
use Aplikasi\Kontrak\PenyimpananBerkas;
use Domain\Entitas\Pengguna;
use Domain\Pengecualian\AksesDitolak;
use Domain\Pengecualian\DataTidakDitemukan;
use Domain\Repositori\RepositoriLampiran;
use Domain\Repositori\RepositoriPengajuan;

final class AmbilLampiranUntukUnduh
{
    public function __construct(
        private readonly RepositoriPengajuan $repositoriPengajuan,
        private readonly RepositoriLampiran $repositoriLampiran,
        private readonly PenyimpananBerkas $penyimpananBerkas,
    ) {
    }

    /**
     * @throws DataTidakDitemukan
     * @throws AksesDitolak
     */
    public function jalankan(int $idPengajuan, int $idLampiran, Pengguna $pelaku): BerkasUnduhan
    {
        $pengajuan = $this->repositoriPengajuan->cariBerdasarkanId($idPengajuan)
            ?? throw new DataTidakDitemukan('Pengajuan tidak ditemukan.');
        if (!$pengajuan->bolehDilihatOleh($pelaku)) {
            throw new AksesDitolak();
        }

        $lampiran = $this->repositoriLampiran->cariBerdasarkanId($idLampiran);
        // Lampiran harus benar-benar milik pengajuan ini agar id tidak bisa dipertukarkan.
        if ($lampiran === null || $lampiran->ambilPengajuanId() !== $idPengajuan) {
            throw new DataTidakDitemukan('Lampiran tidak ditemukan.');
        }

        return new BerkasUnduhan(
            $lampiran->ambilNamaBerkas(),
            $this->penyimpananBerkas->jalurMutlak($lampiran->ambilJalurBerkas()),
            $lampiran->ambilTipeMime(),
            $lampiran->ambilUkuran(),
        );
    }
}
