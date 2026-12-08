<?php

declare(strict_types=1);

namespace Aplikasi\KasusPenggunaan\Pengajuan;

use Aplikasi\KasusPenggunaan\Notifikasi\BuatNotifikasi;
use Aplikasi\Kontrak\PengelolaTransaksi;
use Domain\Entitas\Pengguna;
use Domain\Entitas\PengajuanLayanan;
use Domain\Entitas\RiwayatStatus;
use Domain\NilaiEnum\AksiPengajuan;
use Domain\Repositori\RepositoriPengajuan;
use Domain\Repositori\RepositoriRiwayatStatus;

/**
 * Layanan bersama untuk use case yang mengubah status: memeriksa hak dan aturan,
 * mengubah status, lalu menyimpan pengajuan dan riwayatnya dalam satu transaksi.
 */
final class PenerapPerubahanStatus
{
    public function __construct(
        private readonly RepositoriPengajuan $repositoriPengajuan,
        private readonly RepositoriRiwayatStatus $repositoriRiwayatStatus,
        private readonly PengelolaTransaksi $pengelolaTransaksi,
        private readonly BuatNotifikasi $buatNotifikasi,
    ) {
    }

    /**
     * @param (callable(PengajuanLayanan): void)|null $ubahTambahan perubahan lain yang ikut tersimpan,
     *        misalnya menetapkan penangan atau dosen penyetuju
     *
     * @throws \Domain\Pengecualian\AksesDitolak
     * @throws \Domain\Pengecualian\TransisiStatusTidakValid
     */
    public function terapkan(
        PengajuanLayanan $pengajuan,
        AksiPengajuan $aksi,
        Pengguna $pelaku,
        ?string $catatan = null,
        ?callable $ubahTambahan = null,
    ): void {
        $pengajuan->pastikanBolehMelakukan($aksi, $pelaku);

        $statusLama = $pengajuan->ambilStatus();
        if ($ubahTambahan !== null) {
            $ubahTambahan($pengajuan);
        }
        $pengajuan->ubahStatus($aksi->statusTujuan(), $catatan);

        $this->pengelolaTransaksi->jalankan(function () use ($pengajuan, $pelaku, $statusLama, $aksi, $catatan): void {
            $this->repositoriPengajuan->simpan($pengajuan);
            $this->repositoriRiwayatStatus->simpan(new RiwayatStatus(
                null,
                (int) $pengajuan->ambilId(),
                (int) $pelaku->ambilId(),
                $statusLama,
                $aksi->statusTujuan(),
                $catatan,
            ));
            // Notifikasi dibuat dalam transaksi yang sama: status berubah berarti pemberitahuannya ikut tersimpan.
            $this->buatNotifikasi->jalankan($aksi, $pengajuan, $pelaku);
        });
    }
}
