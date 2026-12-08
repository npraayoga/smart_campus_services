<?php

declare(strict_types=1);

namespace Infrastruktur\Pdf;

require_once __DIR__ . '/Fpdf/fpdf.php';

/**
 * Dokumen A4 dengan kop (nama kampus dan fakultas) di halaman pertama dan nomor halaman di kaki.
 * Semua teks yang masuk adalah UTF-8; konversi ke Windows-1252 (huruf standar FPDF) dilakukan di sini.
 */
final class DokumenPdf extends \FPDF
{
    public const MARGIN = 15;
    public const LEBAR_ISI = 180;

    /** @var array{0: int, 1: int, 2: int} */
    private const PINK = [190, 74, 104];

    public function __construct(
        private readonly string $namaKampus,
        private readonly string $namaFakultas,
        private readonly string $namaAplikasi,
    ) {
        parent::__construct('P', 'mm', 'A4');
        $this->SetMargins(self::MARGIN, self::MARGIN, self::MARGIN);
        $this->SetAutoPageBreak(true, 18);
        $this->AliasNbPages();
        $this->SetCreator($this->namaAplikasi);
        $this->SetAuthor($this->namaKampus);
    }

    public static function k(string $teks): string
    {
        return mb_convert_encoding($teks, 'Windows-1252', 'UTF-8');
    }

    /** Memotong teks agar muat dalam lebar sel (diakhiri "..."). */
    public function potong(string $teks, float $lebar): string
    {
        $teks = self::k($teks);
        if ($this->GetStringWidth($teks) <= $lebar - 2) {
            return $teks;
        }
        while ($teks !== '' && $this->GetStringWidth($teks . '...') > $lebar - 2) {
            $teks = substr($teks, 0, -1);
        }

        return rtrim($teks) . '...';
    }

    public function Header(): void
    {
        if ($this->PageNo() !== 1) {
            return;
        }
        $this->SetFont('Helvetica', 'B', 14);
        $this->SetTextColor(42, 37, 40);
        $this->Cell(0, 7, self::k($this->namaKampus), 0, 1, 'C');
        $this->SetFont('Helvetica', '', 11);
        $this->Cell(0, 6, self::k($this->namaFakultas), 0, 1, 'C');
        $this->SetFont('Helvetica', '', 9);
        $this->SetTextColor(107, 99, 104);
        $this->Cell(0, 5, self::k($this->namaAplikasi), 0, 1, 'C');
        $this->Ln(2);
        $this->SetDrawColor(...self::PINK);
        $this->SetLineWidth(0.7);
        $this->Line(self::MARGIN, $this->GetY(), self::MARGIN + self::LEBAR_ISI, $this->GetY());
        $this->SetLineWidth(0.2);
        $this->Ln(6);
        $this->SetTextColor(42, 37, 40);
    }

    public function Footer(): void
    {
        $this->SetY(-14);
        $this->SetFont('Helvetica', '', 8);
        $this->SetTextColor(107, 99, 104);
        $this->Cell(0, 5, self::k($this->namaAplikasi), 0, 0, 'L');
        $this->SetX(self::MARGIN);
        $this->Cell(0, 5, 'Halaman ' . $this->PageNo() . ' dari {nb}', 0, 0, 'R');
    }

    public function judul(string $teks): void
    {
        $this->SetFont('Helvetica', 'B', 13);
        $this->SetTextColor(...self::PINK);
        $this->Cell(0, 8, self::k($teks), 0, 1, 'C');
        $this->SetTextColor(42, 37, 40);
        $this->Ln(2);
    }

    public function subjudul(string $teks): void
    {
        $this->SetFont('Helvetica', 'B', 10);
        $this->SetTextColor(42, 37, 40);
        $this->Cell(0, 7, self::k($teks), 0, 1);
    }

    /** Baris "Label : nilai" satu baris. */
    public function baris(string $label, string $nilai, float $lebarLabel = 42): void
    {
        $this->SetFont('Helvetica', '', 10);
        $this->SetTextColor(107, 99, 104);
        $this->Cell($lebarLabel, 6, self::k($label), 0, 0);
        $this->SetTextColor(42, 37, 40);
        $this->Cell(4, 6, ':', 0, 0);
        $this->MultiCell(self::LEBAR_ISI - $lebarLabel - 4, 6, self::k($nilai), 0, 'L');
    }

    /** @param list<array{0: string, 1: float}> $kolom pasangan (judul, lebar) */
    public function kepalaTabel(array $kolom): void
    {
        $this->SetFont('Helvetica', 'B', 9);
        $this->SetFillColor(251, 233, 238);
        $this->SetDrawColor(235, 227, 224);
        $this->SetTextColor(42, 37, 40);
        foreach ($kolom as [$judul, $lebar]) {
            $this->Cell($lebar, 8, self::k($judul), 1, 0, 'L', true);
        }
        $this->Ln();
        $this->SetFont('Helvetica', '', 9);
    }

    /**
     * @param list<array{0: string, 1: float}> $kolom
     * @param list<string> $nilai
     */
    public function barisTabel(array $kolom, array $nilai, bool $selang): void
    {
        $this->SetFillColor(250, 247, 245);
        $this->SetDrawColor(235, 227, 224);
        foreach ($kolom as $urutan => [, $lebar]) {
            $this->Cell($lebar, 7, $this->potong($nilai[$urutan], $lebar), 1, 0, 'L', $selang);
        }
        $this->Ln();
    }

    /** Sisa tinggi halaman yang masih bisa dipakai sebelum pindah halaman. */
    public function sisaTinggi(): float
    {
        return $this->PageBreakTrigger - $this->GetY();
    }
}
