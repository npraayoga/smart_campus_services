<?php

declare(strict_types=1);

namespace Aplikasi\Data;

/** Satu berkas yang diunggah pengguna, sebelum divalidasi. */
final class BerkasUnggahan
{
    public function __construct(
        public readonly string $namaAsli,
        public readonly string $jalurSementara,
        public readonly int $ukuran,
        public readonly int $kodeGalat,
    ) {
    }
}
