<?php

declare(strict_types=1);

namespace Aplikasi\KasusPenggunaan\JenisLayanan;

use Domain\Entitas\JenisLayanan;
use Domain\Repositori\RepositoriJenisLayanan;

/** Untuk halaman kelola Admin: menyertakan jenis layanan yang nonaktif. */
final class AmbilDaftarJenisLayanan
{
    public function __construct(private readonly RepositoriJenisLayanan $repositoriJenisLayanan)
    {
    }

    /** @return list<JenisLayanan> */
    public function jalankan(): array
    {
        return $this->repositoriJenisLayanan->ambilSemua(false);
    }
}
