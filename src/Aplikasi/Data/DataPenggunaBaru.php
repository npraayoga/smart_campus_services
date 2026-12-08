<?php

declare(strict_types=1);

namespace Aplikasi\Data;

final class DataPenggunaBaru
{
    public function __construct(
        public readonly string $namaLengkap,
        public readonly string $email,
        public readonly string $peran,
        public readonly string $nomorInduk,
        public readonly string $programStudi,
        public readonly string $noTelepon,
        public readonly string $kataSandi,
    ) {
    }
}
