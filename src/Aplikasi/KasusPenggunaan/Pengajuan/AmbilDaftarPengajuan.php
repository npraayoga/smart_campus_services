<?php

declare(strict_types=1);

namespace Aplikasi\KasusPenggunaan\Pengajuan;

use Aplikasi\Data\HalamanHasil;
use Domain\Repositori\FilterPengajuan;
use Domain\Repositori\RepositoriPengajuan;

final class AmbilDaftarPengajuan
{
    public const PER_HALAMAN = 10;

    public function __construct(private readonly RepositoriPengajuan $repositoriPengajuan)
    {
    }

    /** @return HalamanHasil<\Domain\Entitas\PengajuanLayanan> */
    public function jalankan(FilterPengajuan $filter, int $halaman): HalamanHasil
    {
        $halaman = max(1, $halaman);

        return new HalamanHasil(
            $this->repositoriPengajuan->cari($filter, self::PER_HALAMAN, ($halaman - 1) * self::PER_HALAMAN),
            $this->repositoriPengajuan->hitung($filter),
            $halaman,
            self::PER_HALAMAN,
        );
    }
}
