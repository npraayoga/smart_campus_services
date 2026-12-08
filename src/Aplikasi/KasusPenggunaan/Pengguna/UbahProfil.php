<?php

declare(strict_types=1);

namespace Aplikasi\KasusPenggunaan\Pengguna;

use Aplikasi\Data\DataUbahProfil;
use Aplikasi\Validasi\PemeriksaIsian;
use Domain\Pengecualian\DataTidakDitemukan;
use Domain\Repositori\RepositoriPengguna;

final class UbahProfil
{
    public function __construct(private readonly RepositoriPengguna $repositoriPengguna)
    {
    }

    public function jalankan(int $idPengguna, DataUbahProfil $data): void
    {
        $pengguna = $this->repositoriPengguna->cariBerdasarkanId($idPengguna)
            ?? throw new DataTidakDitemukan('Akun tidak ditemukan.');

        $namaLengkap = trim($data->namaLengkap);
        $programStudi = trim($data->programStudi);
        $noTelepon = trim($data->noTelepon);

        $pemeriksa = new PemeriksaIsian();
        $pemeriksa->wajib('nama_lengkap', $namaLengkap, 'Nama lengkap');
        $pemeriksa->panjangMaksimal('nama_lengkap', $namaLengkap, 100, 'Nama lengkap');
        if ($pengguna->apakahMahasiswa()) {
            $pemeriksa->wajib('program_studi', $programStudi, 'Program studi');
        }
        $pemeriksa->panjangMaksimal('program_studi', $programStudi, 80, 'Program studi');
        $pemeriksa->cocokDenganPola('no_telepon', $noTelepon, '/^[0-9+\-\s]{8,20}$/', 'Nomor telepon hanya berisi angka, spasi, + atau -, sepanjang 8 sampai 20 karakter.');
        $pemeriksa->lemparBilaGagal();

        $pengguna->ubahProfil(
            $namaLengkap,
            $programStudi !== '' ? $programStudi : null,
            $noTelepon !== '' ? $noTelepon : null,
        );
        $this->repositoriPengguna->simpan($pengguna);
    }
}
