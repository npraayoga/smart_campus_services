<?php

declare(strict_types=1);

namespace Presentasi\Rute;

use Presentasi\Pengendali\PengendaliGalat;
use Presentasi\Perantara\Perantara;

/**
 * Router sederhana: mencocokkan metode dan jalur, menjalankan perantara, lalu memanggil pengendali.
 * Parameter bernama "id..." hanya cocok dengan angka, misalnya {id} dan {idLampiran}.
 */
final class Penghubung
{
    /** @var list<array{metode: string, pola: string, pengendali: class-string, aksi: string, perantara: list<string>}> */
    private array $daftarRute = [];

    /** @param list<string> $perantara nama perantara, misalnya ['csrf', 'masuk', 'peran:admin'] */
    public function daftarkan(string $metode, string $pola, string $pengendali, string $aksi, array $perantara = []): void
    {
        $this->daftarRute[] = [
            'metode' => strtoupper($metode),
            'pola' => '#^' . preg_replace_callback(
                '#\{(\w+)\}#',
                static fn (array $cocok): string => '(?P<' . $cocok[1] . '>' . (str_starts_with($cocok[1], 'id') ? '\d+' : '[^/]+') . ')',
                $pola,
            ) . '$#',
            'pengendali' => $pengendali,
            'aksi' => $aksi,
            'perantara' => $perantara,
        ];
    }

    /**
     * @param callable(class-string): object $pembuatPengendali
     * @param callable(string): Perantara $pembuatPerantara
     */
    public function kirim(string $metode, string $jalur, callable $pembuatPengendali, callable $pembuatPerantara): void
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
            if (!$this->semuaPerantaraLolos($rute['perantara'], $pembuatPerantara)) {
                return;
            }
            $parameter = array_filter($cocok, 'is_string', ARRAY_FILTER_USE_KEY);
            $pembuatPengendali($rute['pengendali'])->{$rute['aksi']}(...array_values($parameter));

            return;
        }

        $aksiGalat = $jalurDikenal ? 'metodeTidakDiizinkan' : 'tidakDitemukan';
        $pembuatPengendali(PengendaliGalat::class)->{$aksiGalat}();
    }

    /** @param list<string> $namaPerantara */
    private function semuaPerantaraLolos(array $namaPerantara, callable $pembuatPerantara): bool
    {
        foreach ($namaPerantara as $nama) {
            if (!$pembuatPerantara($nama)->tangani()) {
                return false;
            }
        }

        return true;
    }
}
