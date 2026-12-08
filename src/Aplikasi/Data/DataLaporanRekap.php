<?php

declare(strict_types=1);

namespace Aplikasi\Data;

use DateTimeImmutable;
use Domain\Entitas\PengajuanLayanan;

/** Isi laporan rekap yang sudah siap digambar menjadi PDF. */
final class DataLaporanRekap
{
    /**
     * @param array<string, int> $perStatus label status => jumlah (hanya status yang punya data)
     * @param list<PengajuanLayanan> $daftarPengajuan terlama lebih dulu
     */
    public function __construct(
        public readonly ?string $tanggalMulai,
        public readonly ?string $tanggalAkhir,
        public readonly string $labelStatus,
        public readonly string $namaJenisLayanan,
        public readonly array $perStatus,
        public readonly array $daftarPengajuan,
        public readonly string $namaPencetak,
        public readonly DateTimeImmutable $dicetakPada,
    ) {
    }
}
