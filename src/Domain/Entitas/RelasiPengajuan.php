<?php

declare(strict_types=1);

namespace Domain\Entitas;

/**
 * Nama-nama terkait pengajuan (hasil gabungan tabel) untuk keperluan tampilan,
 * agar daftar tidak perlu memuat entitas lain satu per satu.
 */
final class RelasiPengajuan
{
    public function __construct(
        public readonly string $namaJenisLayanan,
        public readonly bool $jenisPerluPersetujuanDosen,
        public readonly string $namaPengaju,
        public readonly ?string $namaDosenPenyetuju,
        public readonly ?string $namaPenangan,
    ) {
    }
}
