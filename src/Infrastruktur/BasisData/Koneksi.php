<?php

declare(strict_types=1);

namespace Infrastruktur\BasisData;

use Infrastruktur\Konfigurasi\Konfigurasi;
use PDO;

/**
 * Menyediakan satu koneksi PDO yang dibuat saat pertama kali dibutuhkan.
 */
final class Koneksi
{
    private ?PDO $pdo = null;

    public function __construct(private readonly Konfigurasi $konfigurasi)
    {
    }

    public function ambilPdo(): PDO
    {
        if ($this->pdo === null) {
            $this->pdo = $this->buatPdo();
        }

        return $this->pdo;
    }

    private function buatPdo(): PDO
    {
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
            $this->konfigurasi->ambil('BASIS_DATA_HOST', 'localhost'),
            $this->konfigurasi->ambil('BASIS_DATA_PORT', '3306'),
            $this->konfigurasi->ambil('BASIS_DATA_NAMA'),
        );

        $pdo = new PDO(
            $dsn,
            $this->konfigurasi->ambil('BASIS_DATA_PENGGUNA'),
            $this->konfigurasi->ambil('BASIS_DATA_KATA_SANDI'),
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ],
        );
        $pdo->exec("SET time_zone = '+07:00'");

        return $pdo;
    }
}
