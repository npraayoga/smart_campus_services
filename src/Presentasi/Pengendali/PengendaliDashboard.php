<?php

declare(strict_types=1);

namespace Presentasi\Pengendali;

use Presentasi\Sesi\PenggunaSaatIni;
use Presentasi\Sesi\PenyediaStatistikDashboard;
use Presentasi\Tampilan\Penampil;

/** Halaman dashboard; angka kartu dirender server, grafik dan pembaruan berkala lewat /api/dashboard/statistik. */
final class PengendaliDashboard
{
    public function __construct(
        private readonly PenggunaSaatIni $penggunaSaatIni,
        private readonly PenyediaStatistikDashboard $penyediaStatistik,
    ) {
    }

    public function tampilkan(): void
    {
        $statistik = $this->penyediaStatistik->ambil();
        // Chart.js (220 KB) hanya dimuat untuk Admin, satu-satunya peran yang punya grafik.
        $skrip = $statistik->untukAdmin
            ? ['/aset/pustaka/chart.umd.min.js', '/aset/js/grafikDashboard.js', '/aset/js/pembaruDashboard.js']
            : ['/aset/js/pembaruDashboard.js'];

        Penampil::tampilkan('dashboard/beranda', [
            'judulHalaman' => 'Dashboard',
            'menuAktif' => 'dashboard',
            'namaPengguna' => $this->penggunaSaatIni->ambil()?->ambilNamaLengkap() ?? '',
            'statistik' => $statistik,
            'skripTambahan' => $skrip,
        ], 'aplikasi');
    }
}
