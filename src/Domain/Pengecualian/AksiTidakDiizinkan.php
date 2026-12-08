<?php

declare(strict_types=1);

namespace Domain\Pengecualian;

use RuntimeException;

/** Aksi ditolak oleh aturan bisnis, misalnya admin menonaktifkan akunnya sendiri. */
final class AksiTidakDiizinkan extends RuntimeException
{
}
