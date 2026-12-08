<?php

declare(strict_types=1);

namespace Presentasi\Http;

final class Respons
{
    /** Mengalihkan ke alamat lain. Pemanggil harus segera return setelahnya. */
    public static function alihkan(string $alamat): void
    {
        header('Location: ' . $alamat, true, 303);
    }
}
