<?php

declare(strict_types=1);

namespace Aplikasi\KasusPenggunaan\Sistem;

use Aplikasi\Kontrak\PemeriksaSistem;

/**
 * Menyusun ringkasan kesehatan aplikasi untuk halaman awal.
 */
final class PeriksaKesehatanSistem
{
    public function __construct(private readonly PemeriksaSistem $pemeriksaSistem)
    {
    }

    /**
     * @return array{versi_php: string, basis_data: array{tersambung: bool, jumlah_tabel: int, pesan: string}}
     */
    public function jalankan(): array
    {
        return [
            'versi_php' => PHP_VERSION,
            'basis_data' => $this->pemeriksaSistem->periksaBasisData(),
        ];
    }
}
