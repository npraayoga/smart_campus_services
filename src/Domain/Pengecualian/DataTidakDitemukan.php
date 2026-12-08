<?php

declare(strict_types=1);

namespace Domain\Pengecualian;

use RuntimeException;

final class DataTidakDitemukan extends RuntimeException
{
    public function __construct(string $pesan = 'Data yang dicari tidak ditemukan.')
    {
        parent::__construct($pesan);
    }
}
