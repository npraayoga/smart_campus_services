<?php

declare(strict_types=1);

namespace Presentasi\Pengendali;

use Aplikasi\Data\DataLogin;
use Aplikasi\Data\DataRegistrasi;
use Aplikasi\KasusPenggunaan\Autentikasi\LoginPengguna;
use Aplikasi\KasusPenggunaan\Autentikasi\LogoutPengguna;
use Aplikasi\KasusPenggunaan\Autentikasi\RegistrasiMahasiswa;
use Domain\Pengecualian\AkunNonaktif;
use Domain\Pengecualian\DataTidakValid;
use Domain\Pengecualian\KredensialSalah;
use Domain\Pengecualian\TerlaluBanyakPercobaan;
use Presentasi\Http\Permintaan;
use Presentasi\Http\PesanKilat;
use Presentasi\Http\Respons;
use Presentasi\Tampilan\Penampil;

final class PengendaliAutentikasi
{
    public function __construct(
        private readonly LoginPengguna $loginPengguna,
        private readonly LogoutPengguna $logoutPengguna,
        private readonly RegistrasiMahasiswa $registrasiMahasiswa,
    ) {
    }

    public function formMasuk(): void
    {
        Penampil::tampilkan('autentikasi/masuk', ['judulHalaman' => 'Masuk', 'isian' => [], 'galat' => [], 'galatUmum' => null]);
    }

    public function masuk(): void
    {
        $isian = ['email' => Permintaan::isian('email')];
        $data = new DataLogin($isian['email'], Permintaan::isian('kata_sandi'), Permintaan::alamatIp());

        try {
            $this->loginPengguna->jalankan($data);
            Respons::alihkan('/dashboard');

            return;
        } catch (DataTidakValid $pengecualian) {
            $galat = $pengecualian->ambilGalat();
            $galatUmum = null;
        } catch (KredensialSalah | AkunNonaktif | TerlaluBanyakPercobaan $pengecualian) {
            $galat = [];
            $galatUmum = $pengecualian->getMessage();
        }

        Penampil::tampilkan('autentikasi/masuk', [
            'judulHalaman' => 'Masuk',
            'isian' => $isian,
            'galat' => $galat,
            'galatUmum' => $galatUmum,
        ]);
    }

    public function formDaftar(): void
    {
        Penampil::tampilkan('autentikasi/daftar', ['judulHalaman' => 'Daftar Akun', 'isian' => [], 'galat' => []]);
    }

    public function daftar(): void
    {
        $isian = [
            'nama_lengkap' => Permintaan::isian('nama_lengkap'),
            'nomor_induk' => Permintaan::isian('nomor_induk'),
            'program_studi' => Permintaan::isian('program_studi'),
            'email' => Permintaan::isian('email'),
        ];
        $data = new DataRegistrasi(
            $isian['nama_lengkap'],
            $isian['nomor_induk'],
            $isian['program_studi'],
            $isian['email'],
            Permintaan::isian('kata_sandi'),
            Permintaan::isian('konfirmasi_kata_sandi'),
        );

        try {
            $this->registrasiMahasiswa->jalankan($data);
            PesanKilat::tambah('sukses', 'Pendaftaran berhasil.', 'Silakan masuk dengan email dan kata sandi Anda.');
            Respons::alihkan('/masuk');

            return;
        } catch (DataTidakValid $pengecualian) {
            $galat = $pengecualian->ambilGalat();
        }

        Penampil::tampilkan('autentikasi/daftar', ['judulHalaman' => 'Daftar Akun', 'isian' => $isian, 'galat' => $galat]);
    }

    public function keluar(): void
    {
        $this->logoutPengguna->jalankan();
        Respons::alihkan('/masuk');
    }
}
