<?php

declare(strict_types=1);

namespace Aplikasi\Data;

final class DataPengajuanBaru
{
    /** @param list<BerkasUnggahan> $berkas */
    public function __construct(
        public readonly int $jenisLayananId,
        public readonly string $judul,
        public readonly string $deskripsi,
        public readonly array $berkas,
    ) {
    }
}
