<?php

declare(strict_types=1);

namespace Infrastruktur\BasisData;

use Aplikasi\Kontrak\PemeriksaSistem;
use Throwable;

final class PemeriksaSistemMySQL implements PemeriksaSistem
{
    public function __construct(private readonly Koneksi $koneksi)
    {
    }

    public function periksaBasisData(): array
    {
        try {
            $pernyataan = $this->koneksi->ambilPdo()->query(
                'SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE()'
            );

            return [
                'tersambung' => true,
                'jumlah_tabel' => (int) $pernyataan->fetchColumn(),
                'pesan' => 'Basis data tersambung.',
            ];
        } catch (Throwable $galat) {
            error_log($galat->getMessage());

            return [
                'tersambung' => false,
                'jumlah_tabel' => 0,
                'pesan' => 'Basis data belum dapat dijangkau. Periksa pengaturan pada berkas .env.',
            ];
        }
    }
}
