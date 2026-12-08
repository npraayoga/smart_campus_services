<?php

declare(strict_types=1);

namespace Aplikasi\KasusPenggunaan\Notifikasi;

use Domain\Repositori\RepositoriNotifikasi;

final class TandaiSemuaNotifikasiDibaca
{
    public function __construct(private readonly RepositoriNotifikasi $repositoriNotifikasi)
    {
    }

    /** @return int jumlah notifikasi yang baru ditandai */
    public function jalankan(int $idPengguna): int
    {
        return $this->repositoriNotifikasi->tandaiSemuaDibaca($idPengguna);
    }
}
