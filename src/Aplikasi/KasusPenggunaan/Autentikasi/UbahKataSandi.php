<?php

declare(strict_types=1);

namespace Aplikasi\KasusPenggunaan\Autentikasi;

use Aplikasi\Data\DataUbahKataSandi;
use Aplikasi\Kontrak\PenghashKataSandi;
use Aplikasi\Validasi\PemeriksaDataPengguna;
use Aplikasi\Validasi\PemeriksaIsian;
use Domain\Pengecualian\DataTidakDitemukan;
use Domain\Repositori\RepositoriPengguna;

final class UbahKataSandi
{
    public function __construct(
        private readonly RepositoriPengguna $repositoriPengguna,
        private readonly PenghashKataSandi $penghashKataSandi,
        private readonly PemeriksaDataPengguna $pemeriksaDataPengguna,
    ) {
    }

    public function jalankan(int $idPengguna, DataUbahKataSandi $data): void
    {
        $pengguna = $this->repositoriPengguna->cariBerdasarkanId($idPengguna)
            ?? throw new DataTidakDitemukan('Akun tidak ditemukan.');

        $pemeriksa = new PemeriksaIsian();
        $pemeriksa->wajib('kata_sandi_lama', $data->kataSandiLama, 'Kata sandi lama');
        if (!$pemeriksa->adaGalat('kata_sandi_lama') && !$this->penghashKataSandi->cocok($data->kataSandiLama, $pengguna->ambilKataSandiHash())) {
            $pemeriksa->tambahGalat('kata_sandi_lama', 'Kata sandi lama tidak sesuai.');
        }
        $this->pemeriksaDataPengguna->periksaKataSandiBaru($pemeriksa, 'kata_sandi_baru', $data->kataSandiBaru, $data->konfirmasiKataSandi);
        $pemeriksa->lemparBilaGagal();

        $pengguna->ubahKataSandiHash($this->penghashKataSandi->hash($data->kataSandiBaru));
        $this->repositoriPengguna->simpan($pengguna);
    }
}
