<?php

declare(strict_types=1);

namespace Aplikasi\KasusPenggunaan\Notifikasi;

use Aplikasi\Data\HalamanHasil;
use Domain\Repositori\RepositoriNotifikasi;

final class AmbilDaftarNotifikasi
{
    public const PER_HALAMAN = 10;

    public function __construct(private readonly RepositoriNotifikasi $repositoriNotifikasi)
    {
    }

    /** @return HalamanHasil<\Domain\Entitas\Notifikasi> */
    public function jalankan(int $idPengguna, int $halaman, int $perHalaman = self::PER_HALAMAN): HalamanHasil
    {
        $halaman = max(1, $halaman);

        return new HalamanHasil(
            $this->repositoriNotifikasi->cari($idPengguna, $perHalaman, ($halaman - 1) * $perHalaman),
            $this->repositoriNotifikasi->hitung($idPengguna),
            $halaman,
            $perHalaman,
        );
    }
}
