<?php

declare(strict_types=1);

namespace Aplikasi\Data;

/**
 * Hasil daftar yang dipaginasi.
 *
 * @template T
 */
final class HalamanHasil
{
    /** @param list<T> $butir */
    public function __construct(
        public readonly array $butir,
        public readonly int $total,
        public readonly int $halaman,
        public readonly int $perHalaman,
    ) {
    }

    public function totalHalaman(): int
    {
        return max(1, (int) ceil($this->total / $this->perHalaman));
    }
}
