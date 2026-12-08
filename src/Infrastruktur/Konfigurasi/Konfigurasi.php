<?php

declare(strict_types=1);

namespace Infrastruktur\Konfigurasi;

/**
 * Membaca konfigurasi dari berkas .env (format KUNCI=nilai) tanpa pustaka tambahan.
 * Variabel lingkungan server menjadi cadangan bila berkas .env tidak ada.
 */
final class Konfigurasi
{
    /** @param array<string, string> $nilai */
    private function __construct(private readonly array $nilai)
    {
    }

    public static function muat(string $jalurBerkas): self
    {
        $nilai = is_file($jalurBerkas) ? self::bacaBerkas($jalurBerkas) : [];

        return new self($nilai);
    }

    public function ambil(string $kunci, string $bawaan = ''): string
    {
        if (array_key_exists($kunci, $this->nilai)) {
            return $this->nilai[$kunci];
        }
        $dariServer = getenv($kunci);

        return $dariServer === false ? $bawaan : $dariServer;
    }

    public function ambilBoolean(string $kunci, bool $bawaan = false): bool
    {
        $nilai = strtolower($this->ambil($kunci, $bawaan ? 'true' : 'false'));

        return in_array($nilai, ['1', 'true', 'ya', 'on'], true);
    }

    /** @return array<string, string> */
    private static function bacaBerkas(string $jalurBerkas): array
    {
        $hasil = [];
        foreach (file($jalurBerkas, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $baris) {
            $baris = trim($baris);
            if ($baris === '' || $baris[0] === '#' || !str_contains($baris, '=')) {
                continue;
            }
            [$kunci, $nilai] = explode('=', $baris, 2);
            $hasil[trim($kunci)] = trim($nilai, " \t\"'");
        }

        return $hasil;
    }
}
