<?php

declare(strict_types=1);

namespace Presentasi\Pengendali;

use Aplikasi\KasusPenggunaan\Pengajuan\AmbilDaftarPengajuan;
use Aplikasi\KasusPenggunaan\Pengajuan\PutuskanPersetujuan;
use Domain\NilaiEnum\StatusPengajuan;
use Domain\Repositori\FilterPengajuan;
use Presentasi\Http\Permintaan;
use Presentasi\Sesi\PenggunaSaatIni;
use Presentasi\Tampilan\Penampil;

/** Tugas persetujuan untuk Dosen. Rute dilindungi perantara peran dosen. */
final class PengendaliPersetujuan
{
    public function __construct(
        private readonly PenggunaSaatIni $penggunaSaatIni,
        private readonly AmbilDaftarPengajuan $ambilDaftarPengajuan,
        private readonly PutuskanPersetujuan $putuskanPersetujuan,
        private readonly PenjalanAksiPengajuan $penjalanAksi,
    ) {
    }

    public function daftar(): void
    {
        $semuaRiwayat = Permintaan::kueri('tampilkan') === 'semua';
        $hasil = $this->ambilDaftarPengajuan->jalankan(
            new FilterPengajuan(
                dosenPenyetujuId: $this->penggunaSaatIni->ambil()?->ambilId(),
                status: $semuaRiwayat ? null : StatusPengajuan::MENUNGGU_PERSETUJUAN,
            ),
            (int) Permintaan::kueri('halaman'),
        );

        Penampil::tampilkan('persetujuan/daftar', [
            'judulHalaman' => 'Persetujuan',
            'menuAktif' => 'persetujuan',
            'hasil' => $hasil,
            'semuaRiwayat' => $semuaRiwayat,
            'parameterKueri' => $semuaRiwayat ? ['tampilkan' => 'semua'] : [],
        ], 'aplikasi');
    }

    public function setuju(string $id): void
    {
        $pelaku = $this->penggunaSaatIni->ambil();
        $this->penjalanAksi->jalankan(
            $id,
            fn (int $idPengajuan) => $this->putuskanPersetujuan->jalankan($idPengajuan, $pelaku, true, Permintaan::isian('catatan')),
            'Pengajuan disetujui.',
            'Admin akan memproses layanan ini.',
        );
    }

    public function tolak(string $id): void
    {
        $pelaku = $this->penggunaSaatIni->ambil();
        $this->penjalanAksi->jalankan(
            $id,
            fn (int $idPengajuan) => $this->putuskanPersetujuan->jalankan($idPengajuan, $pelaku, false, Permintaan::isian('alasan')),
            'Pengajuan ditolak.',
            'Alasan penolakan Anda tersimpan dan dapat dilihat pengaju.',
        );
    }
}
