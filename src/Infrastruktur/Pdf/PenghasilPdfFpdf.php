<?php

declare(strict_types=1);

namespace Infrastruktur\Pdf;

use Aplikasi\Data\DataBuktiPengajuan;
use Aplikasi\Data\DataLaporanRekap;
use Aplikasi\Kontrak\PenghasilPdf;
use DateTimeInterface;

/** Pembuat PDF memakai FPDF (berkas lokal di folder Fpdf/, tanpa CDN maupun Composer saat produksi). */
final class PenghasilPdfFpdf implements PenghasilPdf
{
    private const BULAN = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

    /** Lebar kolom tabel laporan; jumlahnya sama dengan lebar isi halaman (180 mm). */
    private const KOLOM_LAPORAN = [['No', 9.0], ['Tiket', 31.0], ['Tanggal', 22.0], ['Pengaju', 38.0], ['Jenis layanan', 44.0], ['Status', 36.0]];

    public function __construct(
        private readonly string $namaKampus,
        private readonly string $namaFakultas,
        private readonly string $namaAplikasi,
    ) {
    }

    public function laporanRekap(DataLaporanRekap $data): string
    {
        $pdf = $this->dokumenBaru();
        $pdf->AddPage();
        $pdf->judul('LAPORAN REKAP PENGAJUAN LAYANAN');

        $pdf->baris('Periode', $this->susunPeriode($data->tanggalMulai, $data->tanggalAkhir));
        $pdf->baris('Status', $data->labelStatus);
        $pdf->baris('Jenis layanan', $data->namaJenisLayanan);
        $pdf->baris('Dicetak oleh', $data->namaPencetak);
        $pdf->baris('Tanggal cetak', $this->tanggalWaktuPanjang($data->dicetakPada));
        $pdf->Ln(3);

        $this->gambarRingkasan($pdf, $data);
        $pdf->Ln(3);
        $this->gambarTabel($pdf, $data);

        return $pdf->Output('S');
    }

    public function buktiPengajuan(DataBuktiPengajuan $data): string
    {
        $pengajuan = $data->pengajuan;
        $pengaju = $data->pengaju;
        $relasi = $pengajuan->ambilRelasi();

        $pdf = $this->dokumenBaru();
        $pdf->AddPage();
        $pdf->judul('BUKTI PENGAJUAN LAYANAN');

        $pdf->SetFont('Helvetica', 'B', 18);
        $pdf->Cell(0, 12, DokumenPdf::k($pengajuan->ambilKodeTiket()), 0, 1, 'C');
        $pdf->SetFont('Helvetica', '', 9);
        $pdf->SetTextColor(107, 99, 104);
        $pdf->Cell(0, 5, 'Nomor tiket', 0, 1, 'C');
        $pdf->SetTextColor(42, 37, 40);
        $pdf->Ln(5);

        $pdf->subjudul('Data pengaju');
        $pdf->baris('Nama', $pengaju->ambilNamaLengkap());
        $pdf->baris('Peran', ucfirst($pengaju->ambilPeran()->value));
        $pdf->baris('Nomor induk', $pengaju->ambilNomorInduk() ?? '-');
        $pdf->baris('Program studi', $pengaju->ambilProgramStudi() ?? '-');
        $pdf->baris('Email', $pengaju->ambilEmail());
        $pdf->Ln(3);

        $pdf->subjudul('Data pengajuan');
        $pdf->baris('Jenis layanan', $relasi?->namaJenisLayanan ?? '-');
        $pdf->baris('Judul', $pengajuan->ambilJudul());
        $pdf->baris('Deskripsi', $pengajuan->ambilDeskripsi());
        $pdf->baris('Tanggal pengajuan', $this->tanggalWaktuPanjang($pengajuan->ambilDibuatPada()));
        $pdf->baris('Status saat ini', $pengajuan->ambilStatus()->label());
        if ($pengajuan->ambilCatatanAkhir() !== null && $pengajuan->ambilCatatanAkhir() !== '') {
            $pdf->baris('Catatan', $pengajuan->ambilCatatanAkhir());
        }
        if ($pengajuan->ambilSelesaiPada() !== null) {
            $pdf->baris('Tanggal selesai', $this->tanggalWaktuPanjang($pengajuan->ambilSelesaiPada()));
        }
        $pdf->Ln(6);

        $pdf->SetFont('Helvetica', 'I', 8);
        $pdf->SetTextColor(107, 99, 104);
        $pdf->MultiCell(0, 4.5, DokumenPdf::k(
            'Dokumen ini dicetak otomatis oleh sistem pada ' . $this->tanggalWaktuPanjang($data->dicetakPada)
            . '. Status dapat berubah; periksa status terbaru pada aplikasi.'
        ));

        return $pdf->Output('S');
    }

    private function dokumenBaru(): DokumenPdf
    {
        return new DokumenPdf($this->namaKampus, $this->namaFakultas, $this->namaAplikasi);
    }

    private function gambarRingkasan(DokumenPdf $pdf, DataLaporanRekap $data): void
    {
        $pdf->subjudul('Ringkasan');
        $pdf->baris('Total pengajuan', (string) count($data->daftarPengajuan));
        foreach ($data->perStatus as $label => $jumlah) {
            $pdf->baris('   ' . $label, (string) $jumlah);
        }
    }

    private function gambarTabel(DokumenPdf $pdf, DataLaporanRekap $data): void
    {
        $pdf->subjudul('Daftar pengajuan');
        $pdf->kepalaTabel(self::KOLOM_LAPORAN);

        foreach ($data->daftarPengajuan as $urutan => $pengajuan) {
            // Pindah halaman manual agar judul kolom tabel ikut diulang.
            if ($pdf->sisaTinggi() < 14) {
                $pdf->AddPage();
                $pdf->kepalaTabel(self::KOLOM_LAPORAN);
            }
            $pdf->barisTabel(self::KOLOM_LAPORAN, [
                (string) ($urutan + 1),
                $pengajuan->ambilKodeTiket(),
                $this->tanggalPendek($pengajuan->ambilDibuatPada()),
                $pengajuan->ambilRelasi()?->namaPengaju ?? '-',
                $pengajuan->ambilRelasi()?->namaJenisLayanan ?? '-',
                $pengajuan->ambilStatus()->label(),
            ], $urutan % 2 === 1);
        }
    }

    private function susunPeriode(?string $mulai, ?string $akhir): string
    {
        if ($mulai === null && $akhir === null) {
            return 'Semua periode';
        }
        $awal = $mulai !== null ? $this->tanggalPanjang(new \DateTimeImmutable($mulai)) : 'awal data';
        $ujung = $akhir !== null ? $this->tanggalPanjang(new \DateTimeImmutable($akhir)) : 'sekarang';

        return $awal . ' s.d. ' . $ujung;
    }

    private function tanggalPanjang(DateTimeInterface $waktu): string
    {
        return $waktu->format('j') . ' ' . self::BULAN[(int) $waktu->format('n') - 1] . ' ' . $waktu->format('Y');
    }

    private function tanggalPendek(?DateTimeInterface $waktu): string
    {
        return $waktu === null ? '-' : $waktu->format('d/m/Y');
    }

    private function tanggalWaktuPanjang(?DateTimeInterface $waktu): string
    {
        return $waktu === null ? '-' : $this->tanggalPanjang($waktu) . ', ' . $waktu->format('H:i') . ' WIB';
    }
}
