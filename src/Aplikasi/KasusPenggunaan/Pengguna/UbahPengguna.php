<?php

declare(strict_types=1);

namespace Aplikasi\KasusPenggunaan\Pengguna;

use Aplikasi\Data\DataUbahPengguna;
use Aplikasi\Validasi\PemeriksaDataPengguna;
use Aplikasi\Validasi\PemeriksaIsian;
use Domain\NilaiEnum\PeranPengguna;
use Domain\Pengecualian\DataTidakDitemukan;
use Domain\Repositori\RepositoriPengguna;

final class UbahPengguna
{
    public function __construct(
        private readonly RepositoriPengguna $repositoriPengguna,
        private readonly PemeriksaDataPengguna $pemeriksaDataPengguna,
    ) {
    }

    public function jalankan(int $idPengguna, int $idPelaku, DataUbahPengguna $data): void
    {
        $pengguna = $this->repositoriPengguna->cariBerdasarkanId($idPengguna)
            ?? throw new DataTidakDitemukan('Pengguna tidak ditemukan.');

        $peran = PeranPengguna::tryFrom($data->peran);
        $namaLengkap = trim($data->namaLengkap);
        $email = strtolower(trim($data->email));
        $nomorInduk = trim($data->nomorInduk);
        $programStudi = trim($data->programStudi);
        $noTelepon = trim($data->noTelepon);

        $pemeriksa = new PemeriksaIsian();
        if ($peran === null) {
            $pemeriksa->tambahGalat('peran', 'Pilih peran pengguna.');
        } elseif ($idPengguna === $idPelaku && $peran !== $pengguna->ambilPeran()) {
            $pemeriksa->tambahGalat('peran', 'Anda tidak dapat mengubah peran akun Anda sendiri.');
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
            $idPengguna,
        );
        $pemeriksa->lemparBilaGagal();

        $pengguna->ubahDataOlehAdmin(
            $namaLengkap,
            $email,
            $peran,
            $nomorInduk !== '' ? $nomorInduk : null,
            $programStudi !== '' ? $programStudi : null,
            $noTelepon !== '' ? $noTelepon : null,
        );
        $this->repositoriPengguna->simpan($pengguna);
    }
}
