<?php

declare(strict_types=1);

namespace Presentasi\Http;

use Aplikasi\Data\BerkasUnduhan;

final class Respons
{
    /** Mengalihkan ke alamat lain. Pemanggil harus segera return setelahnya. */
    public static function alihkan(string $alamat): void
    {
        header('Location: ' . $alamat, true, 303);
    }

    /** Mengirim berkas sebagai unduhan. Berkas dilayani hanya lewat rute yang sudah memeriksa hak akses. */
    public static function kirimBerkas(BerkasUnduhan $berkas): void
    {
        $namaAman = preg_replace('/[^A-Za-z0-9._-]/', '_', $berkas->namaBerkas) ?? 'berkas';

        header('Content-Type: ' . $berkas->tipeMime);
        header('Content-Length: ' . $berkas->ukuran);
        header('Content-Disposition: attachment; filename="' . $namaAman . '"; filename*=UTF-8\'\'' . rawurlencode($berkas->namaBerkas));
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: private, no-store');
        readfile($berkas->jalurMutlak);
    }
}
