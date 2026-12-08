<?php

declare(strict_types=1);

namespace Domain\Repositori;

use Domain\NilaiEnum\StatusPengajuan;

/** Kriteria pencarian pengajuan. Setiap kriteria yang null diabaikan. */
final class FilterPengajuan
{
    public function __construct(
        public readonly ?int $pengajuId = null,
        public readonly ?int $dosenPenyetujuId = null,
        public readonly ?StatusPengajuan $status = null,
        public readonly ?int $jenisLayananId = null,
        public readonly ?string $kataKunci = null,
        public readonly ?string $tanggalMulai = null,
        public readonly ?string $tanggalAkhir = null,
    ) {
    }
}
