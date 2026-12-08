<?php

declare(strict_types=1);

namespace Aplikasi\Data;

final class RingkasanNotifikasi
{
    public function __construct(
        public readonly int $belumDibaca,
        public readonly int $idTerakhir,
    ) {
    }
}
