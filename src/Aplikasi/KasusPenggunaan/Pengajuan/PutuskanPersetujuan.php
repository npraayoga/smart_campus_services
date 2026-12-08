<?php

declare(strict_types=1);

namespace Aplikasi\KasusPenggunaan\Pengajuan;

use Aplikasi\Validasi\PemeriksaIsian;
use Domain\Entitas\Pengguna;
use Domain\NilaiEnum\AksiPengajuan;
use Domain\Pengecualian\DataTidakDitemukan;
use Domain\Repositori\RepositoriPengajuan;

/** Dosen penyetuju menyetujui atau menolak pengajuan yang didisposisikan kepadanya. */
final class PutuskanPersetujuan
{
    public function __construct(
        private readonly RepositoriPengajuan $repositoriPengajuan,
        private readonly PenerapPerubahanStatus $penerapPerubahanStatus,
    ) {
    }

    /**
     * @param string $catatan opsional saat menyetujui, wajib saat menolak (alasan)
     * @throws \Domain\Pengecualian\DataTidakValid bila penolakan tanpa alasan
     */
    public function jalankan(int $idPengajuan, Pengguna $pelaku, bool $setuju, string $catatan): void
    {
        $pengajuan = $this->repositoriPengajuan->cariBerdasarkanId($idPengajuan)
            ?? throw new DataTidakDitemukan('Pengajuan tidak ditemukan.');

        $aksi = $setuju ? AksiPengajuan::SETUJUI : AksiPengajuan::TOLAK_PERSETUJUAN;
        $pengajuan->pastikanBolehMelakukan($aksi, $pelaku);

        $catatan = trim($catatan);
        $pemeriksa = new PemeriksaIsian();
        if (!$setuju) {
            $pemeriksa->wajib('alasan', $catatan, 'Alasan penolakan');
        }
        $pemeriksa->panjangMaksimal('alasan', $catatan, 1000, 'Catatan');
        $pemeriksa->lemparBilaGagal();

        $catatanRiwayat = $setuju
            ? 'Disetujui oleh ' . $pelaku->ambilNamaLengkap() . ($catatan !== '' ? '. ' . $catatan : '.')
            : $catatan;

        $this->penerapPerubahanStatus->terapkan($pengajuan, $aksi, $pelaku, $catatanRiwayat);
    }
}
