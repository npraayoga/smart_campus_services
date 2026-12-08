<?php

declare(strict_types=1);

namespace Aplikasi\Kontrak;

interface PengelolaTransaksi
{
    /**
     * Menjalankan pekerjaan secara atomik: semua berhasil, atau semua dibatalkan bila ada galat.
     *
     * @template T
     * @param callable(): T $pekerjaan
     * @return T
     */
    public function jalankan(callable $pekerjaan): mixed;
}
