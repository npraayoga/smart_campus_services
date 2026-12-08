<?php

declare(strict_types=1);

namespace Aplikasi\Data;

use Domain\Entitas\PengajuanLayanan;

/** Angka dan daftar untuk dashboard. Bagian khusus Admin bernilai null pada dashboard pribadi. */
final class StatistikDashboard
{
    /**
     * @param array<string, int> $perStatus kunci = nilai status
     * @param list<array{nama: string, jumlah: int}>|null $perJenisLayanan
     * @param array<string, int>|null $trenBulanan kunci "YYYY-MM", urut lama ke baru, selalu terisi 6 bulan
     * @param list<PengajuanLayanan> $terbaru
     */
    public function __construct(
        public readonly int $total,
        public readonly array $perStatus,
        public readonly array $terbaru,
        public readonly ?int $menungguPersetujuan = null,
        public readonly ?array $perJenisLayanan = null,
        public readonly ?array $trenBulanan = null,
        public readonly ?float $rataRataHariPenyelesaian = null,
        public readonly bool $untukAdmin = false,
    ) {
    }
}
