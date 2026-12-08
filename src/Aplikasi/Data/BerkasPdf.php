<?php

declare(strict_types=1);

namespace Aplikasi\Data;

/** Hasil penyusunan dokumen PDF, siap dikirim sebagai unduhan. */
final class BerkasPdf
{
    public function __construct(
        public readonly string $namaBerkas,
        public readonly string $isi,
    ) {
    }
}
