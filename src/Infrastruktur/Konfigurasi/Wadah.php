<?php

declare(strict_types=1);

namespace Infrastruktur\Konfigurasi;

use Aplikasi\KasusPenggunaan\Sistem\PeriksaKesehatanSistem;
use Infrastruktur\BasisData\Koneksi;
use Infrastruktur\BasisData\PemeriksaSistemMySQL;
use InvalidArgumentException;
use Presentasi\Pengendali\PengendaliBeranda;
use Presentasi\Pengendali\PengendaliContoh;
use Presentasi\Pengendali\PengendaliGalat;

/**
 * Satu-satunya tempat yang merakit objek dan menyuntikkan dependensinya.
 */
final class Wadah
{
    private ?Koneksi $koneksi = null;

    public function __construct(private readonly Konfigurasi $konfigurasi)
    {
    }

    public function buatPengendali(string $namaClass): object
    {
        return match ($namaClass) {
            PengendaliBeranda::class => new PengendaliBeranda(
                new PeriksaKesehatanSistem(new PemeriksaSistemMySQL($this->koneksi())),
                $this->konfigurasi->ambil('APLIKASI_NAMA', 'Smart Campus Service'),
            ),
            PengendaliContoh::class => new PengendaliContoh(),
            PengendaliGalat::class => new PengendaliGalat(),
            default => throw new InvalidArgumentException("Pengendali tidak dikenal: {$namaClass}"),
        };
    }

    private function koneksi(): Koneksi
    {
        return $this->koneksi ??= new Koneksi($this->konfigurasi);
    }
}
