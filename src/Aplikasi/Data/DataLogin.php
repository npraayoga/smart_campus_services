<?php

declare(strict_types=1);

namespace Aplikasi\Data;

final class DataLogin
{
    public function __construct(
        public readonly string $email,
        public readonly string $kataSandi,
        public readonly string $alamatIp,
    ) {
    }
}
