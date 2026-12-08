<?php

declare(strict_types=1);

namespace Aplikasi\KasusPenggunaan\Autentikasi;

use Aplikasi\Kontrak\PengelolaSesi;

final class LogoutPengguna
{
    public function __construct(private readonly PengelolaSesi $pengelolaSesi)
    {
    }

    public function jalankan(): void
    {
        $this->pengelolaSesi->hancurkan();
    }
}
