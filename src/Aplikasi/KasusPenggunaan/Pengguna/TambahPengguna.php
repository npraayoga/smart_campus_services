<?php

declare(strict_types=1);

namespace Aplikasi\KasusPenggunaan\Pengguna;

use Aplikasi\Data\DataPenggunaBaru;
use Aplikasi\Kontrak\PenghashKataSandi;
use Aplikasi\Validasi\PemeriksaDataPengguna;
use Aplikasi\Validasi\PemeriksaIsian;
use Domain\Entitas\Pengguna;
use Domain\NilaiEnum\PeranPengguna;
use Domain\Repositori\RepositoriPengguna;

final class TambahPengguna
{
    public function __construct(
        private readonly RepositoriPengguna $repositoriPengguna,
        private readonly PenghashKataSandi $penghashKataSandi,
        private readonly PemeriksaDataPengguna $pemeriksaDataPengguna,
    ) {
    }

    /** @return int id pengguna baru */
    public function jalankan(DataPenggunaBaru $data): int
    {
        $peran = PeranPengguna::tryFrom($data->peran);
        $namaLengkap = trim($data->namaLengkap);
        $email = strtolower(trim($data->email));
        $nomorInduk = trim($data->nomorInduk);
        $programStudi = trim($data->programStudi);
        $noTelepon = trim($data->noTelepon);

        $pemeriksa = new PemeriksaIsian();
        if ($peran === null) {
            $pemeriksa->tambahGalat('peran', 'Pilih peran pengguna.');
        }
        $this->pemeriksaDataPengguna->periksaIdentitas(
            $pemeriksa,
            $namaLengkap,
            $email,
            $nomorInduk,
            $peran !== PeranPengguna::ADMIN,
            $programStudi,
            $peran === PeranPengguna::MAHASISWA,
            $noTelepon,
        );
        $this->pemeriksaDataPengguna->periksaKataSandiBaru($pemeriksa, 'kata_sandi', $data->kataSandi, $data->kataSandi);
        $pemeriksa->lemparBilaGagal();

        $pengguna = new Pengguna(
            null,
            $namaLengkap,
            $email,
            $this->penghashKataSandi->hash($data->kataSandi),
            $peran,
            $nomorInduk !== '' ? $nomorInduk : null,
            $programStudi !== '' ? $programStudi : null,
            $noTelepon !== '' ? $noTelepon : null,
            true,
        );

        return $this->repositoriPengguna->simpan($pengguna);
    }
}
