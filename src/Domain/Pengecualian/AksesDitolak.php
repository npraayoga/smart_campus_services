<?php

declare(strict_types=1);

namespace Domain\Pengecualian;

use RuntimeException;

/** Pengguna tidak berhak atas data yang diminta (misalnya pengajuan milik orang lain). */
final class AksesDitolak extends RuntimeException
{
    public function __construct(string $pesan = 'Anda tidak berhak mengakses data ini.')
    {
        parent::__construct($pesan);
    }
}
