<?php

declare(strict_types=1);

namespace Presentasi\Tampilan;

/**
 * Memuat templat PHP dari Tampilan/halaman dan menyediakan fungsi escape untuk view.
 */
final class Penampil
{
    /** @param array<string, mixed> $data */
    public static function tampilkan(string $nama, array $data = []): void
    {
        $berkas = __DIR__ . '/halaman/' . $nama . '.php';
        $aman = static fn (mixed $nilai): string => htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');

        extract($data, EXTR_SKIP);
        require $berkas;
    }
}
