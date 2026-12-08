<?php

declare(strict_types=1);

namespace Aplikasi\KasusPenggunaan\Pengajuan;

use Domain\Entitas\Pengguna;
use Domain\Entitas\PengajuanLayanan;
use Domain\NilaiEnum\AksiPengajuan;
use Domain\Pengecualian\DataTidakDitemukan;
use Domain\Pengecualian\DataTidakValid;
use Domain\Repositori\RepositoriPengajuan;
use Domain\Repositori\RepositoriPengguna;

/** Admin menunjuk dosen penyetuju untuk jenis layanan yang memerlukan persetujuan. */
final class DisposisikanKeDosen
{
    public function __construct(
        private readonly RepositoriPengajuan $repositoriPengajuan,
        private readonly RepositoriPengguna $repositoriPengguna,
        private readonly PenerapPerubahanStatus $penerapPerubahanStatus,
    ) {
    }

    /**
     * @throws DataTidakValid bila dosen yang dipilih tidak ada, bukan dosen, atau nonaktif
     */
    public function jalankan(int $idPengajuan, Pengguna $pelaku, int $idDosen): void
    {
        $pengajuan = $this->repositoriPengajuan->cariBerdasarkanId($idPengajuan)
            ?? throw new DataTidakDitemukan('Pengajuan tidak ditemukan.');

        // Hak dan status diperiksa lebih dulu agar pesan galat dosen tidak bocor ke pihak yang tidak berhak.
        $pengajuan->pastikanBolehMelakukan(AksiPengajuan::DISPOSISI, $pelaku);

        $dosen = $this->repositoriPengguna->cariBerdasarkanId($idDosen);
        if ($dosen === null || !$dosen->apakahDosen() || !$dosen->apakahAktif()) {
            throw new DataTidakValid(['dosen_id' => 'Pilih dosen penyetuju yang aktif.']);
        }

        $this->penerapPerubahanStatus->terapkan(
            $pengajuan,
            AksiPengajuan::DISPOSISI,
            $pelaku,
            'Didisposisikan ke ' . $dosen->ambilNamaLengkap() . ' untuk persetujuan.',
            static fn (PengajuanLayanan $p) => $p->disposisikanKe($idDosen),
        );
    }
}
