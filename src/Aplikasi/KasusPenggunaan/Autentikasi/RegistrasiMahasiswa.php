<?php

declare(strict_types=1);

namespace Aplikasi\KasusPenggunaan\Autentikasi;

use Aplikasi\Data\DataRegistrasi;
use Aplikasi\Kontrak\PenghashKataSandi;
use Aplikasi\Validasi\PemeriksaDataPengguna;
use Aplikasi\Validasi\PemeriksaIsian;
use Domain\Entitas\Pengguna;
use Domain\NilaiEnum\PeranPengguna;
use Domain\Repositori\RepositoriPengguna;

final class RegistrasiMahasiswa
{
    public function __construct(
        private readonly RepositoriPengguna $repositoriPengguna,
        private readonly PenghashKataSandi $penghashKataSandi,
        private readonly PemeriksaDataPengguna $pemeriksaDataPengguna,
    ) {
    }

    /** @return int id pengguna baru */
    public function jalankan(DataRegistrasi $data): int
    {
        $namaLengkap = trim($data->namaLengkap);
        $email = strtolower(trim($data->email));
        $nomorInduk = trim($data->nomorInduk);
        $programStudi = trim($data->programStudi);

        $pemeriksa = new PemeriksaIsian();
        $this->pemeriksaDataPengguna->periksaIdentitas($pemeriksa, $namaLengkap, $email, $nomorInduk, true, $programStudi, true, '');
        $this->pemeriksaDataPengguna->periksaKataSandiBaru($pemeriksa, 'kata_sandi', $data->kataSandi, $data->konfirmasiKataSandi);
        $pemeriksa->lemparBilaGagal();

        $mahasiswa = new Pengguna(
            null,
            $namaLengkap,
            $email,
            $this->penghashKataSandi->hash($data->kataSandi),
            PeranPengguna::MAHASISWA,
            $nomorInduk,
            $programStudi,
            null,
            true,
        );

        return $this->repositoriPengguna->simpan($mahasiswa);
    }
}
