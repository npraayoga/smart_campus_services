<?php

declare(strict_types=1);

namespace Aplikasi\KasusPenggunaan\Autentikasi;

use Aplikasi\Data\DataLogin;
use Aplikasi\Kontrak\PembatasPercobaanLogin;
use Aplikasi\Kontrak\PengelolaSesi;
use Aplikasi\Kontrak\PenghashKataSandi;
use Aplikasi\Validasi\PemeriksaIsian;
use Domain\Entitas\Pengguna;
use Domain\Pengecualian\AkunNonaktif;
use Domain\Pengecualian\KredensialSalah;
use Domain\Pengecualian\TerlaluBanyakPercobaan;
use Domain\Repositori\RepositoriPengguna;

final class LoginPengguna
{
    public function __construct(
        private readonly RepositoriPengguna $repositoriPengguna,
        private readonly PenghashKataSandi $penghashKataSandi,
        private readonly PengelolaSesi $pengelolaSesi,
        private readonly PembatasPercobaanLogin $pembatasPercobaanLogin,
    ) {
    }

    public function jalankan(DataLogin $data): Pengguna
    {
        $email = strtolower(trim($data->email));
        $this->periksaIsian($email, $data->kataSandi);

        if ($this->pembatasPercobaanLogin->sudahTerkunci($email, $data->alamatIp)) {
            throw new TerlaluBanyakPercobaan();
        }

        $pengguna = $this->repositoriPengguna->cariBerdasarkanEmail($email);
        if ($pengguna === null || !$this->penghashKataSandi->cocok($data->kataSandi, $pengguna->ambilKataSandiHash())) {
            $this->pembatasPercobaanLogin->catatGagal($email, $data->alamatIp);
            throw new KredensialSalah();
        }
        if (!$pengguna->apakahAktif()) {
            throw new AkunNonaktif();
        }

        $this->pembatasPercobaanLogin->bersihkan($email, $data->alamatIp);
        $this->pengelolaSesi->masukkanPengguna((int) $pengguna->ambilId());

        return $pengguna;
    }

    private function periksaIsian(string $email, string $kataSandi): void
    {
        $pemeriksa = new PemeriksaIsian();
        $pemeriksa->wajib('email', $email, 'Email');
        $pemeriksa->wajib('kata_sandi', $kataSandi, 'Kata sandi');
        $pemeriksa->lemparBilaGagal();
    }
}
