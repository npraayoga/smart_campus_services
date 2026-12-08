<?php

declare(strict_types=1);

namespace Presentasi\Pengendali;

use Presentasi\Tampilan\Penampil;

/**
 * Halaman peraga komponen antarmuka (Fase 1). Dihapus pada fase penyempurnaan.
 */
final class PengendaliContoh
{
    private const PERAN_DIIZINKAN = ['admin', 'dosen', 'mahasiswa'];

    public function tampilkan(): void
    {
        $peran = $_GET['peran'] ?? 'admin';
        $peran = in_array($peran, self::PERAN_DIIZINKAN, true) ? $peran : 'admin';

        Penampil::tampilkan('contoh_komponen', [
            'judulHalaman' => 'Contoh Komponen',
            'menuAktif' => 'dashboard',
            'pengguna' => ['nama' => 'Pengguna Contoh', 'peran' => $peran],
            'jumlahNotifikasi' => 3,
        ], 'aplikasi');
    }
}
