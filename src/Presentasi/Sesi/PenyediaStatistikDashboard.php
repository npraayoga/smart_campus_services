<?php

declare(strict_types=1);

namespace Presentasi\Sesi;

use Aplikasi\Data\StatistikDashboard;
use Aplikasi\KasusPenggunaan\Dashboard\AmbilStatistikAdmin;
use Aplikasi\KasusPenggunaan\Dashboard\AmbilStatistikPribadi;

/** Memilih statistik yang sesuai dengan peran pengguna yang sedang masuk (dipakai halaman dan API). */
final class PenyediaStatistikDashboard
{
    public function __construct(
        private readonly PenggunaSaatIni $penggunaSaatIni,
        private readonly AmbilStatistikAdmin $ambilStatistikAdmin,
        private readonly AmbilStatistikPribadi $ambilStatistikPribadi,
    ) {
    }

    public function ambil(): StatistikDashboard
    {
        $pengguna = $this->penggunaSaatIni->ambil();

        return $pengguna !== null && $pengguna->apakahAdmin()
            ? $this->ambilStatistikAdmin->jalankan()
            : $this->ambilStatistikPribadi->jalankan($pengguna);
    }
}
