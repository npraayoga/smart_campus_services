<?php

declare(strict_types=1);

namespace Domain\Repositori;

use Domain\Entitas\Lampiran;

interface RepositoriLampiran
{
    public function simpan(Lampiran $lampiran): int;

    public function cariBerdasarkanId(int $id): ?Lampiran;

    /** @return list<Lampiran> */
    public function ambilBerdasarkanPengajuan(int $pengajuanId): array;
}
