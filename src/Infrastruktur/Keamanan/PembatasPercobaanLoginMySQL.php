<?php

declare(strict_types=1);

namespace Infrastruktur\Keamanan;

use Aplikasi\Kontrak\PembatasPercobaanLogin;
use Infrastruktur\BasisData\Koneksi;

final class PembatasPercobaanLoginMySQL implements PembatasPercobaanLogin
{
    private const BATAS_GAGAL = 5;
    private const JENDELA_MENIT = 15;

    public function __construct(private readonly Koneksi $koneksi)
    {
    }

    public function sudahTerkunci(string $email, string $alamatIp): bool
    {
        $pernyataan = $this->koneksi->ambilPdo()->prepare(
            'SELECT COUNT(*) FROM percobaan_login
             WHERE email = :email AND alamat_ip = :alamat_ip
               AND dibuat_pada >= (NOW() - INTERVAL ' . self::JENDELA_MENIT . ' MINUTE)'
        );
        $pernyataan->execute(['email' => $email, 'alamat_ip' => $alamatIp]);

        return (int) $pernyataan->fetchColumn() >= self::BATAS_GAGAL;
    }

    public function catatGagal(string $email, string $alamatIp): void
    {
        $pdo = $this->koneksi->ambilPdo();
        $pdo->prepare('INSERT INTO percobaan_login (email, alamat_ip) VALUES (:email, :alamat_ip)')
            ->execute(['email' => $email, 'alamat_ip' => $alamatIp]);
        // Catatan lama dibersihkan agar tabel tidak membesar.
        $pdo->exec('DELETE FROM percobaan_login WHERE dibuat_pada < (NOW() - INTERVAL 1 DAY)');
    }

    public function bersihkan(string $email, string $alamatIp): void
    {
        $this->koneksi->ambilPdo()
            ->prepare('DELETE FROM percobaan_login WHERE email = :email AND alamat_ip = :alamat_ip')
            ->execute(['email' => $email, 'alamat_ip' => $alamatIp]);
    }
}
