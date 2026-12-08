<?php

declare(strict_types=1);

namespace Presentasi\Tampilan;

use Closure;

/**
 * Memuat templat PHP: halaman dibungkus tata letak, komponen dikembalikan sebagai teks.
 * Menyediakan fungsi bantu untuk view: $aman (escape) dan $ikon (SVG inline).
 */
final class Penampil
{
    /** @var array<string, mixed> data untuk semua tampilan; nilai berupa Closure dihitung saat pertama dibutuhkan */
    private static array $dataBersama = [];

    /** @var array<string, mixed> */
    private static array $sudahDihitung = [];

    /** @param array<string, mixed> $data */
    public static function aturDataBersama(array $data): void
    {
        self::$dataBersama = $data;
        self::$sudahDihitung = [];
    }

    /**
     * @param array<string, mixed> $data
     * @param string|null $tataLetak nama berkas di tata_letak/, atau null tanpa pembungkus
     */
    public static function tampilkan(string $nama, array $data = [], ?string $tataLetak = 'tamu'): void
    {
        $data += self::dataBersama();
        $isi = self::muat('halaman/' . $nama, $data);

        echo $tataLetak === null ? $isi : self::muat('tata_letak/' . $tataLetak, $data + ['isi' => $isi]);
    }

    /** @param array<string, mixed> $data */
    public static function komponen(string $nama, array $data = []): string
    {
        return self::muat('komponen/' . $nama, $data + self::dataBersama());
    }

    /** @return array<string, mixed> */
    private static function dataBersama(): array
    {
        foreach (self::$dataBersama as $kunci => $nilai) {
            if ($nilai instanceof Closure && !array_key_exists($kunci, self::$sudahDihitung)) {
                self::$sudahDihitung[$kunci] = $nilai();
            }
        }

        return self::$sudahDihitung + self::$dataBersama;
    }

    /** @param array<string, mixed> $data */
    private static function muat(string $jalurRelatif, array $data): string
    {
        $aman = static fn (mixed $nilai): string => htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
        $ikon = static fn (string $nama, int $ukuran = 20): string => Ikon::svg($nama, $ukuran);

        extract($data, EXTR_SKIP);
        ob_start();
        require __DIR__ . '/' . $jalurRelatif . '.php';

        return (string) ob_get_clean();
    }
}
