<?php

declare(strict_types=1);

namespace Domain\Pengecualian;

use RuntimeException;

final class TerlaluBanyakPercobaan extends RuntimeException
{
    public function __construct()
    {
        parent::__construct('Terlalu banyak percobaan masuk yang gagal. Coba lagi dalam 15 menit.');
    }
}
