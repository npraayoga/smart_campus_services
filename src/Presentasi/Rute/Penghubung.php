<?php

declare(strict_types=1);

namespace Presentasi\Rute;

use Presentasi\Pengendali\PengendaliGalat;

/**
 * Router sederhana: mencocokkan metode dan jalur dengan pengendali, lalu memanggilnya.
 */
final class Penghubung
{
    /** @var list<array{metode: string, pola: string, pengendali: class-string, aksi: string}> */
    private array $daftarRute = [];

    public function daftarkan(string $metode, string $pola, string $pengendali, string $aksi): void
    {
        $this->daftarRute[] = [
            'metode' => strtoupper($metode),
            'pola' => '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $pola) . '$#',
            'pengendali' => $pengendali,
            'aksi' => $aksi,
        ];
    }

    /**
     * @param callable(class-string): object $pembuatPengendali
     */
    public function kirim(string $metode, string $jalur, callable $pembuatPengendali): void
    {
        $jalur = '/' . trim($jalur, '/');
        $metode = strtoupper($metode);
        $jalurDikenal = false;

        foreach ($this->daftarRute as $rute) {
            if (!preg_match($rute['pola'], $jalur, $cocok)) {
                continue;
            }
            $jalurDikenal = true;
            if ($rute['metode'] !== $metode) {
                continue;
            }
            $parameter = array_filter($cocok, 'is_string', ARRAY_FILTER_USE_KEY);
            $pembuatPengendali($rute['pengendali'])->{$rute['aksi']}(...array_values($parameter));

            return;
        }

        $aksiGalat = $jalurDikenal ? 'metodeTidakDiizinkan' : 'tidakDitemukan';
        $pembuatPengendali(PengendaliGalat::class)->{$aksiGalat}();
    }
}
