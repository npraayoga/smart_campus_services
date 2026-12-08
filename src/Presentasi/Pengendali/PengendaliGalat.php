<?php

declare(strict_types=1);

namespace Presentasi\Pengendali;

use Presentasi\Http\Permintaan;
use Presentasi\Http\Respons;
use Presentasi\Sesi\PenggunaSaatIni;
use Presentasi\Tampilan\Penampil;

/** Halaman galat untuk permintaan biasa, dan JSON galat untuk permintaan /api/. */
final class PengendaliGalat
{
    public function __construct(private readonly PenggunaSaatIni $penggunaSaatIni)
    {
    }

    public function tidakDitemukan(): void
    {
        $this->tampilkanGalat(404, 'galat/404', 'Halaman Tidak Ditemukan', 'Data yang diminta tidak ditemukan.');
    }

    public function metodeTidakDiizinkan(): void
    {
        $this->tampilkanGalat(405, 'galat/404', 'Halaman Tidak Ditemukan', 'Metode permintaan tidak diizinkan.');
    }

    public function dilarang(): void
    {
        $this->tampilkanGalat(403, 'galat/403', 'Akses Ditolak', 'Anda tidak berhak mengakses data ini.');
    }

    public function formulirKedaluwarsa(): void
    {
        $this->tampilkanGalat(403, 'galat/formulir_kedaluwarsa', 'Formulir Kedaluwarsa', 'Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.');
    }

    /** Hanya untuk API; permintaan halaman biasa dialihkan ke login oleh perantara. */
    public function belumMasuk(): void
    {
        Respons::jsonGalat('Sesi Anda sudah berakhir. Silakan masuk kembali.', 401);
    }

    /** Pengguna yang sudah masuk tetap melihat sidebar; tamu melihat kartu sederhana. */
    private function tampilkanGalat(int $kodeStatus, string $halaman, string $judul, string $pesanApi): void
    {
        if (Permintaan::apakahApi()) {
            Respons::jsonGalat($pesanApi, $kodeStatus);

            return;
        }
        http_response_code($kodeStatus);
        $sudahMasuk = $this->penggunaSaatIni->ambil() !== null;
        Penampil::tampilkan($halaman, ['judulHalaman' => $judul, 'menuAktif' => ''], $sudahMasuk ? 'aplikasi' : 'tamu');
    }
}
