<?php

declare(strict_types=1);

namespace Aplikasi\Data;

final class DataUbahKataSandi
{
    public function __construct(
        public readonly string $kataSandiLama,
        public readonly string $kataSandiBaru,
        public readonly string $konfirmasiKataSandi,
    ) {
    }
}
