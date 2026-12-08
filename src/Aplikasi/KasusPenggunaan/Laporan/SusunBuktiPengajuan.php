<?php

declare(strict_types=1);

namespace Aplikasi\KasusPenggunaan\Laporan;

use Aplikasi\Data\BerkasPdf;
use Aplikasi\Data\DataBuktiPengajuan;
use Aplikasi\Kontrak\PenghasilPdf;
use DateTimeImmutable;
use Domain\Entitas\Pengguna;
use Domain\Pengecualian\AksesDitolak;
use Domain\Pengecualian\DataTidakDitemukan;
use Domain\Repositori\RepositoriPengajuan;
use Domain\Repositori\RepositoriPengguna;

/** Bukti pengajuan PDF per tiket; hanya untuk pemilik pengajuan dan Admin. */
final class SusunBuktiPengajuan
{
    public function __construct(
        private readonly RepositoriPengajuan $repositoriPengajuan,
        private readonly RepositoriPengguna $repositoriPengguna,
        private readonly PenghasilPdf $penghasilPdf,
    ) {
    }

    /**
     * @throws DataTidakDitemukan
     * @throws AksesDitolak
     */
    public function jalankan(int $idPengajuan, Pengguna $pelaku, ?DateTimeImmutable $sekarang = null): BerkasPdf
    {
        $pengajuan = $this->repositoriPengajuan->cariBerdasarkanId($idPengajuan)
            ?? throw new DataTidakDitemukan('Pengajuan tidak ditemukan.');

        if (!$pengajuan->bolehDicetakBuktiOleh($pelaku)) {
            throw new AksesDitolak();
        }

        $pengaju = $this->repositoriPengguna->cariBerdasarkanId($pengajuan->ambilPengajuId())
            ?? throw new DataTidakDitemukan('Data pengaju tidak ditemukan.');

        $isi = $this->penghasilPdf->buktiPengajuan(new DataBuktiPengajuan($pengajuan, $pengaju, $sekarang ?? new DateTimeImmutable('now')));

        return new BerkasPdf('bukti-' . $pengajuan->ambilKodeTiket() . '.pdf', $isi);
    }
}
