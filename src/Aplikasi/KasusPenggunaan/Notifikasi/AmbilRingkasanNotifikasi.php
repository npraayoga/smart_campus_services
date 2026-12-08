<?php

declare(strict_types=1);

namespace Aplikasi\KasusPenggunaan\Notifikasi;

use Aplikasi\Data\RingkasanNotifikasi;
use Domain\Repositori\RepositoriNotifikasi;

/** Jumlah belum dibaca dan penanda terakhir, untuk lonceng pada setiap halaman. */
final class AmbilRingkasanNotifikasi
{
    public function __construct(private readonly RepositoriNotifikasi $repositoriNotifikasi)
    {
    }

    public function jalankan(int $idPengguna): RingkasanNotifikasi
    {
        return new RingkasanNotifikasi(
            $this->repositoriNotifikasi->hitungBelumDibaca($idPengguna),
            $this->repositoriNotifikasi->ambilIdTerakhir($idPengguna),
        );
    }
}
