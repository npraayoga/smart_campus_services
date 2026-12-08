<?php

declare(strict_types=1);

namespace Aplikasi\KasusPenggunaan\JenisLayanan;

use Domain\Entitas\JenisLayanan;
use Domain\Pengecualian\DataTidakDitemukan;
use Domain\Repositori\RepositoriJenisLayanan;

final class AmbilJenisLayanan
{
    public function __construct(private readonly RepositoriJenisLayanan $repositoriJenisLayanan)
    {
    }

    /** @throws DataTidakDitemukan */
    public function jalankan(int $id): JenisLayanan
    {
        return $this->repositoriJenisLayanan->cariBerdasarkanId($id)
            ?? throw new DataTidakDitemukan('Jenis layanan tidak ditemukan.');
    }
}
