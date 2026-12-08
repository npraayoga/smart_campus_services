<?php

declare(strict_types=1);

namespace Presentasi\Http;

/**
 * Membaca data permintaan HTTP. Hanya bentuk data mentah; validasi aturan ada di use case.
 */
final class Permintaan
{
    public static function metode(): string
    {
        return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    }

    public static function isian(string $kunci): string
    {
        $nilai = $_POST[$kunci] ?? '';

        return is_string($nilai) ? $nilai : '';
    }

    public static function kueri(string $kunci): string
    {
        $nilai = $_GET[$kunci] ?? '';

        return is_string($nilai) ? $nilai : '';
    }

    public static function alamatIp(): string
    {
        return substr((string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'), 0, 45);
    }
}
