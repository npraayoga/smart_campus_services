<?php

declare(strict_types=1);

namespace Presentasi\Http;

use Aplikasi\Data\BerkasUnggahan;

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

    /** Permintaan ke /api/... dijawab dengan JSON, bukan halaman HTML atau pengalihan. */
    public static function apakahApi(): bool
    {
        $jalur = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

        return str_starts_with($jalur, '/api/');
    }

    public static function alamatIp(): string
    {
        return substr((string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'), 0, 45);
    }

    /**
     * Berkas dari <input type="file" name="kunci[]" multiple>. Isian yang dibiarkan kosong dilewati.
     *
     * @return list<BerkasUnggahan>
     */
    public static function berkas(string $kunci): array
    {
        $unggahan = $_FILES[$kunci] ?? null;
        if (!is_array($unggahan) || !is_array($unggahan['name'] ?? null)) {
            return [];
        }

        $hasil = [];
        foreach ($unggahan['name'] as $urutan => $nama) {
            $kodeGalat = (int) ($unggahan['error'][$urutan] ?? UPLOAD_ERR_NO_FILE);
            if ($kodeGalat === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            $hasil[] = new BerkasUnggahan(
                self::bersihkanNamaBerkas((string) $nama),
                (string) ($unggahan['tmp_name'][$urutan] ?? ''),
                (int) ($unggahan['size'][$urutan] ?? 0),
                $kodeGalat,
            );
        }

        return $hasil;
    }

    private static function bersihkanNamaBerkas(string $nama): string
    {
        $tanpaKontrol = preg_replace('/[\x00-\x1F\x7F]/u', '', basename($nama)) ?? '';

        return mb_substr($tanpaKontrol !== '' ? $tanpaKontrol : 'berkas', 0, 150);
    }
}
