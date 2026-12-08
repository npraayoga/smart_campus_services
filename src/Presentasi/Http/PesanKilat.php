<?php

declare(strict_types=1);

namespace Presentasi\Http;

/**
 * Pesan sekali tampil yang bertahan melewati satu pengalihan (misalnya "Pendaftaran berhasil").
 */
final class PesanKilat
{
    private const KUNCI = 'pesan_kilat';

    /** @param 'sukses'|'bahaya'|'peringatan'|'info' $jenis */
    public static function tambah(string $jenis, string $judul, string $pesan): void
    {
        $_SESSION[self::KUNCI][] = ['jenis' => $jenis, 'judul' => $judul, 'pesan' => $pesan];
    }

    /** @return list<array{jenis: string, judul: string, pesan: string}> */
    public static function ambilSemua(): array
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            return [];
        }
        $pesan = $_SESSION[self::KUNCI] ?? [];
        unset($_SESSION[self::KUNCI]);

        return $pesan;
    }
}
