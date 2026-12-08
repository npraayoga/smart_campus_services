<?php

declare(strict_types=1);

namespace Infrastruktur\Repositori;

use Aplikasi\Kontrak\PembuatKodeTiket;
use Infrastruktur\BasisData\Koneksi;

/** Nomor tiket berurutan per bulan: SCS-YYYYMM-NNNN. */
final class PembuatKodeTiketMySQL implements PembuatKodeTiket
{
    public function __construct(private readonly Koneksi $koneksi)
    {
    }

    public function buat(): string
    {
        $awalan = 'SCS-' . date('Ym') . '-';
        $pernyataan = $this->koneksi->ambilPdo()->prepare(
            'SELECT kode_tiket FROM pengajuan_layanan WHERE kode_tiket LIKE :pola ORDER BY kode_tiket DESC LIMIT 1'
        );
        $pernyataan->execute(['pola' => $awalan . '%']);
        $terakhir = $pernyataan->fetchColumn();

        $nomorBerikut = $terakhir === false ? 1 : ((int) substr((string) $terakhir, -4)) + 1;

        return $awalan . str_pad((string) $nomorBerikut, 4, '0', STR_PAD_LEFT);
    }
}
