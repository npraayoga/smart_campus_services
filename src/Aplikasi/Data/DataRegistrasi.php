<?php

declare(strict_types=1);

namespace Aplikasi\Data;

final class DataRegistrasi
{
    public function __construct(
        public readonly string $namaLengkap,
        public readonly string $nomorInduk,
        public readonly string $programStudi,
        public readonly string $email,
        public readonly string $kataSandi,
        public readonly string $konfirmasiKataSandi,
    ) {
    }
}
