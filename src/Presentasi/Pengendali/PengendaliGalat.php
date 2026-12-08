<?php

declare(strict_types=1);

namespace Presentasi\Pengendali;

use Presentasi\Tampilan\Penampil;

final class PengendaliGalat
{
    public function tidakDitemukan(): void
    {
        http_response_code(404);
        Penampil::tampilkan('galat/404');
    }

    public function metodeTidakDiizinkan(): void
    {
        http_response_code(405);
        Penampil::tampilkan('galat/404');
    }
}
