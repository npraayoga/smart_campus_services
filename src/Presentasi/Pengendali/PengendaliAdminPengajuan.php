<?php

declare(strict_types=1);

namespace Presentasi\Pengendali;

use Aplikasi\KasusPenggunaan\JenisLayanan\AmbilDaftarJenisLayanan;
use Aplikasi\KasusPenggunaan\Pengajuan\AmbilDaftarPengajuan;
use Aplikasi\KasusPenggunaan\Pengajuan\DisposisikanKeDosen;
use Aplikasi\KasusPenggunaan\Pengajuan\ProsesPengajuan;
use Aplikasi\KasusPenggunaan\Pengajuan\SelesaikanPengajuan;
use Aplikasi\KasusPenggunaan\Pengajuan\TolakPengajuan;
use Aplikasi\KasusPenggunaan\Pengajuan\VerifikasiPengajuan;
use Domain\NilaiEnum\StatusPengajuan;
use Domain\Repositori\FilterPengajuan;
use Presentasi\Http\Permintaan;
use Presentasi\Sesi\PenggunaSaatIni;
use Presentasi\Tampilan\Penampil;

/** Penanganan pengajuan oleh Admin. Semua rute dilindungi perantara peran admin. */
final class PengendaliAdminPengajuan
{
    public function __construct(
        private readonly PenggunaSaatIni $penggunaSaatIni,
        private readonly AmbilDaftarPengajuan $ambilDaftarPengajuan,
        private readonly AmbilDaftarJenisLayanan $ambilDaftarJenisLayanan,
        private readonly VerifikasiPengajuan $verifikasiPengajuan,
        private readonly DisposisikanKeDosen $disposisikanKeDosen,
        private readonly ProsesPengajuan $prosesPengajuan,
        private readonly SelesaikanPengajuan $selesaikanPengajuan,
        private readonly TolakPengajuan $tolakPengajuan,
        private readonly PenjalanAksiPengajuan $penjalanAksi,
    ) {
    }

    public function daftar(): void
    {
        $saringan = [
            'status' => Permintaan::kueri('status'),
            'jenis' => Permintaan::kueri('jenis'),
            'cari' => trim(Permintaan::kueri('cari')),
            'tanggal_mulai' => $this->bacaTanggal(Permintaan::kueri('tanggal_mulai')),
            'tanggal_akhir' => $this->bacaTanggal(Permintaan::kueri('tanggal_akhir')),
        ];

        $hasil = $this->ambilDaftarPengajuan->jalankan(
            new FilterPengajuan(
                status: StatusPengajuan::tryFrom($saringan['status']),
                jenisLayananId: ctype_digit($saringan['jenis']) ? (int) $saringan['jenis'] : null,
                kataKunci: $saringan['cari'] !== '' ? $saringan['cari'] : null,
                tanggalMulai: $saringan['tanggal_mulai'] ?: null,
                tanggalAkhir: $saringan['tanggal_akhir'] ?: null,
            ),
            (int) Permintaan::kueri('halaman'),
        );

        Penampil::tampilkan('admin_pengajuan/daftar', [
            'judulHalaman' => 'Semua Pengajuan',
            'menuAktif' => 'admin-pengajuan',
            'hasil' => $hasil,
            'daftarJenis' => $this->ambilDaftarJenisLayanan->jalankan(),
            'daftarStatus' => StatusPengajuan::cases(),
            'saringan' => $saringan,
            'parameterKueri' => array_filter($saringan),
        ], 'aplikasi');
    }

    public function verifikasi(string $id): void
    {
        $pelaku = $this->penggunaSaatIni->ambil();
        $this->penjalanAksi->jalankan(
            $id,
            fn (int $idPengajuan) => $this->verifikasiPengajuan->jalankan($idPengajuan, $pelaku),
            'Pengajuan diverifikasi.',
            'Pengaju akan melihat status terbaru pada halaman pengajuannya.',
        );
    }

    public function disposisi(string $id): void
    {
        $pelaku = $this->penggunaSaatIni->ambil();
        $idDosen = ctype_digit(Permintaan::isian('dosen_id')) ? (int) Permintaan::isian('dosen_id') : 0;
        $this->penjalanAksi->jalankan(
            $id,
            fn (int $idPengajuan) => $this->disposisikanKeDosen->jalankan($idPengajuan, $pelaku, $idDosen),
            'Pengajuan didisposisikan.',
            'Dosen penyetuju akan meninjau pengajuan ini.',
        );
    }

    public function proses(string $id): void
    {
        $pelaku = $this->penggunaSaatIni->ambil();
        $this->penjalanAksi->jalankan(
            $id,
            fn (int $idPengajuan) => $this->prosesPengajuan->jalankan($idPengajuan, $pelaku),
            'Pengajuan diproses.',
            'Status pengajuan kini Diproses.',
        );
    }

    public function selesai(string $id): void
    {
        $pelaku = $this->penggunaSaatIni->ambil();
        $this->penjalanAksi->jalankan(
            $id,
            fn (int $idPengajuan) => $this->selesaikanPengajuan->jalankan($idPengajuan, $pelaku, Permintaan::isian('catatan')),
            'Pengajuan selesai.',
            'Layanan ditandai selesai beserta catatannya.',
        );
    }

    public function tolak(string $id): void
    {
        $pelaku = $this->penggunaSaatIni->ambil();
        $this->penjalanAksi->jalankan(
            $id,
            fn (int $idPengajuan) => $this->tolakPengajuan->jalankan($idPengajuan, $pelaku, Permintaan::isian('alasan')),
            'Pengajuan ditolak.',
            'Alasan penolakan tersimpan dan dapat dilihat pengaju.',
        );
    }

    /** Hanya format YYYY-MM-DD yang valid; selain itu diabaikan. */
    private function bacaTanggal(string $nilai): string
    {
        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $nilai, $bagian) !== 1) {
            return '';
        }

        return checkdate((int) $bagian[2], (int) $bagian[3], (int) $bagian[1]) ? $nilai : '';
    }
}
