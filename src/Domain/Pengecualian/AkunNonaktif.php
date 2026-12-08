<?php

declare(strict_types=1);

namespace Domain\Pengecualian;

use RuntimeException;

final class AkunNonaktif extends RuntimeException
{
    public function __construct()
    {
        parent::__construct('Akun Anda sedang dinonaktifkan. Hubungi admin kampus.');
    }
}
