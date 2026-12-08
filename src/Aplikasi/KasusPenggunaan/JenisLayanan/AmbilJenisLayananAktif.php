<?php

declare(strict_types=1);

namespace Aplikasi\KasusPenggunaan\JenisLayanan;

use Domain\Entitas\JenisLayanan;
use Domain\Repositori\RepositoriJenisLayanan;

final class AmbilJenisLayananAktif
{
    public function __construct(private readonly RepositoriJenisLayanan $repositoriJenisLayanan)
    {
    }

    /** @return list<JenisLayanan> */
    public function jalankan(): array
    {
        return $this->repositoriJenisLayanan->ambilSemua(true);
    }
}
