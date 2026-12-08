<?php

declare(strict_types=1);

namespace Aplikasi\KasusPenggunaan\Pengguna;

use Domain\Entitas\Pengguna;
use Domain\Pengecualian\DataTidakDitemukan;
use Domain\Repositori\RepositoriPengguna;

final class AmbilPengguna
{
    public function __construct(private readonly RepositoriPengguna $repositoriPengguna)
    {
    }

    /** @throws DataTidakDitemukan */
    public function jalankan(int $idPengguna): Pengguna
    {
        return $this->repositoriPengguna->cariBerdasarkanId($idPengguna)
            ?? throw new DataTidakDitemukan('Pengguna tidak ditemukan.');
    }
}
