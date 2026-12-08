<?php

declare(strict_types=1);

namespace Aplikasi\KasusPenggunaan\Pengguna;

use Domain\Entitas\Pengguna;
use Domain\NilaiEnum\PeranPengguna;
use Domain\Repositori\RepositoriPengguna;

/** Daftar dosen yang dapat dipilih sebagai penyetuju. */
final class AmbilDaftarDosenAktif
{
    public function __construct(private readonly RepositoriPengguna $repositoriPengguna)
    {
    }

    /** @return list<Pengguna> */
    public function jalankan(): array
    {
        return $this->repositoriPengguna->ambilBerdasarkanPeran(PeranPengguna::DOSEN, true);
    }
}
