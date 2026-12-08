<?php

declare(strict_types=1);

namespace Aplikasi\KasusPenggunaan\Laporan;

use Aplikasi\Data\BerkasPdf;
use Aplikasi\Data\DataLaporanRekap;
use Aplikasi\Kontrak\PenghasilPdf;
use DateTimeImmutable;
use Domain\Entitas\Pengguna;
use Domain\NilaiEnum\StatusPengajuan;
use Domain\Pengecualian\AksesDitolak;
use Domain\Pengecualian\DataTidakValid;
use Domain\Pengecualian\LaporanKosong;
use Domain\Repositori\FilterPengajuan;
use Domain\Repositori\RepositoriJenisLayanan;
use Domain\Repositori\RepositoriPengajuan;

/** Menyusun laporan rekap pengajuan berfilter menjadi PDF (khusus Admin). */
final class SusunLaporanRekap
{
    /** Batas baris agar pembuatan PDF tidak menghabiskan memori atau waktu server hosting gratis. */
    public const BATAS_BARIS = 1000;

    public function __construct(
        private readonly RepositoriPengajuan $repositoriPengajuan,
        private readonly RepositoriJenisLayanan $repositoriJenisLayanan,
        private readonly PenghasilPdf $penghasilPdf,
    ) {
    }

    /**
     * @throws AksesDitolak
     * @throws DataTidakValid periode terbalik atau data terlalu banyak
     * @throws LaporanKosong
     */
    public function jalankan(FilterPengajuan $filter, Pengguna $pencetak, ?DateTimeImmutable $sekarang = null): BerkasPdf
    {
        if (!$pencetak->apakahAdmin()) {
            throw new AksesDitolak();
        }
        $this->periksaPeriode($filter);

        $total = $this->repositoriPengajuan->hitung($filter);
        if ($total === 0) {
            throw new LaporanKosong();
        }
        if ($total > self::BATAS_BARIS) {
            throw new DataTidakValid(['umum' => 'Data terlalu banyak (' . $total . ' pengajuan). Persempit periode atau saringan, maksimal ' . self::BATAS_BARIS . ' pengajuan per laporan.']);
        }

        $sekarang ??= new DateTimeImmutable('now');
        // Repositori mengurutkan terbaru lebih dulu; laporan dibaca dari yang paling lama.
        $daftar = array_reverse($this->repositoriPengajuan->cari($filter, self::BATAS_BARIS, 0));

        $isi = $this->penghasilPdf->laporanRekap(new DataLaporanRekap(
            $filter->tanggalMulai,
            $filter->tanggalAkhir,
            $filter->status?->label() ?? 'Semua status',
            $this->ambilNamaJenis($filter->jenisLayananId),
            $this->hitungPerStatus($daftar),
            $daftar,
            $pencetak->ambilNamaLengkap(),
            $sekarang,
        ));

        return new BerkasPdf('laporan-rekap-pengajuan-' . $sekarang->format('Ymd-His') . '.pdf', $isi);
    }

    private function periksaPeriode(FilterPengajuan $filter): void
    {
        if ($filter->tanggalMulai !== null && $filter->tanggalAkhir !== null && $filter->tanggalMulai > $filter->tanggalAkhir) {
            throw new DataTidakValid(['tanggal_mulai' => 'Tanggal awal tidak boleh melebihi tanggal akhir.']);
        }
    }

    private function ambilNamaJenis(?int $idJenis): string
    {
        if ($idJenis === null) {
            return 'Semua jenis layanan';
        }

        return $this->repositoriJenisLayanan->cariBerdasarkanId($idJenis)?->ambilNama() ?? 'Semua jenis layanan';
    }

    /**
     * @param list<\Domain\Entitas\PengajuanLayanan> $daftar
     * @return array<string, int>
     */
    private function hitungPerStatus(array $daftar): array
    {
        $hasil = [];
        foreach (StatusPengajuan::cases() as $status) {
            $jumlah = count(array_filter($daftar, static fn ($p): bool => $p->ambilStatus() === $status));
            if ($jumlah > 0) {
                $hasil[$status->label()] = $jumlah;
            }
        }

        return $hasil;
    }
}
