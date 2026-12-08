<?php

declare(strict_types=1);

namespace Aplikasi\Data;

use Domain\Entitas\Notifikasi;

final class HasilNotifikasiBaru
{
    /**
     * @param list<Notifikasi> $notifikasi urut naik menurut id
     * @param int $belumDibaca jumlah seluruh notifikasi yang belum dibaca pengguna
     * @param int $idTerakhir penanda untuk permintaan berikutnya
     */
    public function __construct(
        public readonly array $notifikasi,
        public readonly int $belumDibaca,
        public readonly int $idTerakhir,
    ) {
    }
}
