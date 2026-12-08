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

    /**
     * Mengirim JSON dengan format seragam: {"berhasil": true, "data": ...} atau {"berhasil": false, "pesan": "..."}.
     *
     * @param array<string, mixed> $isi
     */
    public static function json(array $isi, int $kodeStatus = 200): void
    {
        http_response_code($kodeStatus);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        echo json_encode($isi, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
    }

    public static function jsonGalat(string $pesan, int $kodeStatus): void
    {
        self::json(['berhasil' => false, 'pesan' => $pesan], $kodeStatus);
    }

    /** Mengirim dokumen PDF yang dibuat di memori sebagai unduhan. */
    public static function kirimPdf(\Aplikasi\Data\BerkasPdf $berkas): void
    {
        $namaAman = preg_replace('/[^A-Za-z0-9._-]/', '_', $berkas->namaBerkas) ?? 'dokumen.pdf';

        header('Content-Type: application/pdf');
        header('Content-Length: ' . strlen($berkas->isi));
        header('Content-Disposition: attachment; filename="' . $namaAman . '"');
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: private, no-store');
        echo $berkas->isi;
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
