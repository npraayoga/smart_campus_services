<?php

declare(strict_types=1);

namespace Aplikasi\KasusPenggunaan\Pengguna;

use Aplikasi\Kontrak\PenghashKataSandi;
use Domain\Pengecualian\DataTidakDitemukan;
use Domain\Repositori\RepositoriPengguna;

final class ResetKataSandi
{
    private const HURUF = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    private const PANJANG_KATA_SANDI_SEMENTARA = 10;

    public function __construct(
        private readonly RepositoriPengguna $repositoriPengguna,
        private readonly PenghashKataSandi $penghashKataSandi,
    ) {
    }

    /** @return string kata sandi sementara, ditampilkan sekali kepada admin */
    public function jalankan(int $idPengguna): string
    {
        $pengguna = $this->repositoriPengguna->cariBerdasarkanId($idPengguna)
            ?? throw new DataTidakDitemukan('Pengguna tidak ditemukan.');

        $kataSandiSementara = $this->buatKataSandiAcak();
        $pengguna->ubahKataSandiHash($this->penghashKataSandi->hash($kataSandiSementara));
        $this->repositoriPengguna->simpan($pengguna);

        return $kataSandiSementara;
    }

    private function buatKataSandiAcak(): string
    {
        $hasil = '';
        for ($i = 0; $i < self::PANJANG_KATA_SANDI_SEMENTARA; $i++) {
            $hasil .= self::HURUF[random_int(0, strlen(self::HURUF) - 1)];
        }

        return $hasil;
    }
}
