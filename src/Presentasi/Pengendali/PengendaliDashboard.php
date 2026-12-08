<?php

declare(strict_types=1);

namespace Presentasi\Pengendali;

use Presentasi\Sesi\PenggunaSaatIni;
use Presentasi\Tampilan\Penampil;

/** Sementara berisi sapaan per peran; statistik dan grafik ditambahkan pada fase dashboard. */
final class PengendaliDashboard
{
    public function __construct(private readonly PenggunaSaatIni $penggunaSaatIni)
    {
    }

    public function tampilkan(): void
    {
        Penampil::tampilkan('dashboard/beranda', [
            'judulHalaman' => 'Dashboard',
            'menuAktif' => 'dashboard',
            'namaPengguna' => $this->penggunaSaatIni->ambil()?->ambilNamaLengkap() ?? '',
        ], 'aplikasi');
    }
}
