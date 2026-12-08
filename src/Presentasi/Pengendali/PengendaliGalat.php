<?php

declare(strict_types=1);

namespace Presentasi\Pengendali;

use Presentasi\Sesi\PenggunaSaatIni;
use Presentasi\Tampilan\Penampil;

final class PengendaliGalat
{
    public function __construct(private readonly PenggunaSaatIni $penggunaSaatIni)
    {
    }

    public function tidakDitemukan(): void
    {
        $this->tampilkanGalat(404, 'galat/404', 'Halaman Tidak Ditemukan');
    }

    public function metodeTidakDiizinkan(): void
    {
        $this->tampilkanGalat(405, 'galat/404', 'Halaman Tidak Ditemukan');
    }

    public function dilarang(): void
    {
        $this->tampilkanGalat(403, 'galat/403', 'Akses Ditolak');
    }

    public function formulirKedaluwarsa(): void
    {
        $this->tampilkanGalat(403, 'galat/formulir_kedaluwarsa', 'Formulir Kedaluwarsa');
    }

    /** Pengguna yang sudah masuk tetap melihat sidebar; tamu melihat kartu sederhana. */
    private function tampilkanGalat(int $kodeStatus, string $halaman, string $judul): void
    {
        http_response_code($kodeStatus);
        $sudahMasuk = $this->penggunaSaatIni->ambil() !== null;
        Penampil::tampilkan($halaman, ['judulHalaman' => $judul, 'menuAktif' => ''], $sudahMasuk ? 'aplikasi' : 'tamu');
    }
}
