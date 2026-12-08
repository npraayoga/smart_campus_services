<?php

declare(strict_types=1);

namespace Aplikasi\Data;

final class BerkasUnduhan
{
    public function __construct(
        public readonly string $namaBerkas,
        public readonly string $jalurMutlak,
        public readonly string $tipeMime,
        public readonly int $ukuran,
    ) {
    }
}
