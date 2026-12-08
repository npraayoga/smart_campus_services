<?php

declare(strict_types=1);

namespace Domain\Pengecualian;

use Domain\NilaiEnum\StatusPengajuan;
use RuntimeException;

final class TransisiStatusTidakValid extends RuntimeException
{
    public function __construct(StatusPengajuan $dari, StatusPengajuan $ke)
    {
        parent::__construct(sprintf(
            'Status tidak dapat diubah dari "%s" menjadi "%s".',
            $dari->label(),
            $ke->label(),
        ));
    }
}
