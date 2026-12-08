<?php

declare(strict_types=1);

namespace Aplikasi\Kontrak;

/** Membatasi login gagal: maksimal 5 kali per 15 menit untuk kombinasi email dan alamat IP. */
interface PembatasPercobaanLogin
{
    public function sudahTerkunci(string $email, string $alamatIp): bool;

    public function catatGagal(string $email, string $alamatIp): void;

    public function bersihkan(string $email, string $alamatIp): void;
}
