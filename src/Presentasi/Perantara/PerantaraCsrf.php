<?php

declare(strict_types=1);

namespace Presentasi\Perantara;

use Infrastruktur\Keamanan\TokenCsrf;
use Presentasi\Http\Permintaan;
use Presentasi\Pengendali\PengendaliGalat;

/** Memeriksa token CSRF pada setiap permintaan yang mengubah data (bukan GET atau HEAD). */
final class PerantaraCsrf implements Perantara
{
    public function __construct(
        private readonly TokenCsrf $tokenCsrf,
        private readonly PengendaliGalat $pengendaliGalat,
    ) {
    }

    public function tangani(): bool
    {
        if (in_array(Permintaan::metode(), ['GET', 'HEAD'], true)) {
            return true;
        }
        $token = Permintaan::isian('_token') ?: ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null);
        if ($this->tokenCsrf->valid($token)) {
            return true;
        }
        $this->pengendaliGalat->formulirKedaluwarsa();

        return false;
    }
}
