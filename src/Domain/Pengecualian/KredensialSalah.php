<?php

declare(strict_types=1);

namespace Domain\Pengecualian;

use RuntimeException;

final class KredensialSalah extends RuntimeException
{
    public function __construct()
    {
        parent::__construct('Email atau kata sandi salah.');
    }
}
