<?php

declare(strict_types=1);

namespace Infrastruktur\BasisData;

use Aplikasi\Kontrak\PengelolaTransaksi;
use Throwable;

final class PengelolaTransaksiPdo implements PengelolaTransaksi
{
    public function __construct(private readonly Koneksi $koneksi)
    {
    }

    public function jalankan(callable $pekerjaan): mixed
    {
        $pdo = $this->koneksi->ambilPdo();
        $pdo->beginTransaction();

        try {
            $hasil = $pekerjaan();
            $pdo->commit();

            return $hasil;
        } catch (Throwable $galat) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $galat;
        }
    }
}
