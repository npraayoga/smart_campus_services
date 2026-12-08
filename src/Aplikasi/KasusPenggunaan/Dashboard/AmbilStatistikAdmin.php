<?php

declare(strict_types=1);

namespace Aplikasi\KasusPenggunaan\Dashboard;

use Aplikasi\Data\StatistikDashboard;
use DateTimeImmutable;
use Domain\Repositori\FilterPengajuan;
use Domain\Repositori\RepositoriPengajuan;
use Domain\Repositori\RepositoriStatistik;

/** Statistik seluruh sistem untuk Admin. */
final class AmbilStatistikAdmin
{
    public const JUMLAH_BULAN_TREN = 6;
    public const JUMLAH_TERBARU = 5;

    public function __construct(
        private readonly RepositoriStatistik $repositoriStatistik,
        private readonly RepositoriPengajuan $repositoriPengajuan,
    ) {
    }

    public function jalankan(?DateTimeImmutable $sekarang = null): StatistikDashboard
    {
        $sekarang ??= new DateTimeImmutable('now');
        $perStatus = $this->repositoriStatistik->hitungPerStatus(null);

        return new StatistikDashboard(
            array_sum($perStatus),
            $perStatus,
            $this->repositoriPengajuan->cari(new FilterPengajuan(), self::JUMLAH_TERBARU, 0),
            null,
            $this->repositoriStatistik->hitungPerJenisLayanan(),
            $this->susunTren($sekarang),
            $this->repositoriStatistik->hitungRataRataHariPenyelesaian(),
            true,
        );
    }

    /** @return array<string, int> enam bulan berurutan, bulan tanpa data bernilai 0 */
    private function susunTren(DateTimeImmutable $sekarang): array
    {
        $awalBulanIni = $sekarang->modify('first day of this month')->setTime(0, 0);
        $mulai = $awalBulanIni->modify('-' . (self::JUMLAH_BULAN_TREN - 1) . ' months');
        $data = $this->repositoriStatistik->hitungPerBulan($mulai);

        $tren = [];
        for ($i = 0; $i < self::JUMLAH_BULAN_TREN; $i++) {
            $kunci = $mulai->modify("+{$i} months")->format('Y-m');
            $tren[$kunci] = $data[$kunci] ?? 0;
        }

        return $tren;
    }
}
