<?php

declare(strict_types=1);

namespace Presentasi\Perantara;

interface Perantara
{
    /**
     * @return bool true bila permintaan boleh dilanjutkan; false bila perantara sudah
     *              mengirim respons sendiri (pengalihan atau halaman galat).
     */
    public function tangani(): bool;
}
