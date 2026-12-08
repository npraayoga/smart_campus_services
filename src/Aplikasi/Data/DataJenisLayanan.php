<?php

declare(strict_types=1);

namespace Aplikasi\Data;

final class DataJenisLayanan
{
    public function __construct(
        public readonly string $nama,
        public readonly string $kategori,
        public readonly string $deskripsi,
        public readonly bool $perluPersetujuanDosen,
        public readonly bool $aktif,
    ) {
    }
}
