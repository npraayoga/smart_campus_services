<?php

declare(strict_types=1);

namespace Aplikasi\Data;

final class DataUbahProfil
{
    public function __construct(
        public readonly string $namaLengkap,
        public readonly string $programStudi,
        public readonly string $noTelepon,
    ) {
    }
}
