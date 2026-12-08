<?php

declare(strict_types=1);

namespace Aplikasi\KasusPenggunaan\Pengguna;

use Aplikasi\Data\HalamanHasil;
use Domain\NilaiEnum\PeranPengguna;
use Domain\Repositori\RepositoriPengguna;

final class AmbilDaftarPengguna
{
    public const PER_HALAMAN = 10;

    public function __construct(private readonly RepositoriPengguna $repositoriPengguna)
    {
    }

    /** @return HalamanHasil<\Domain\Entitas\Pengguna> */
    public function jalankan(?string $kataKunci, ?string $peran, int $halaman): HalamanHasil
    {
        $kataKunci = $kataKunci !== null && trim($kataKunci) !== '' ? trim($kataKunci) : null;
        $peranTerpilih = $peran !== null ? PeranPengguna::tryFrom($peran) : null;
        $halaman = max(1, $halaman);

        $total = $this->repositoriPengguna->hitung($kataKunci, $peranTerpilih);
        $butir = $this->repositoriPengguna->cari($kataKunci, $peranTerpilih, self::PER_HALAMAN, ($halaman - 1) * self::PER_HALAMAN);

        return new HalamanHasil($butir, $total, $halaman, self::PER_HALAMAN);
    }
}
