<?php

declare(strict_types=1);

namespace Presentasi\Pengendali;

use Aplikasi\Data\DataUbahKataSandi;
use Aplikasi\Data\DataUbahProfil;
use Aplikasi\KasusPenggunaan\Autentikasi\UbahKataSandi;
use Aplikasi\KasusPenggunaan\Pengguna\UbahProfil;
use Domain\Entitas\Pengguna;
use Domain\Pengecualian\DataTidakValid;
use Presentasi\Http\Permintaan;
use Presentasi\Http\PesanKilat;
use Presentasi\Http\Respons;
use Presentasi\Sesi\PenggunaSaatIni;
use Presentasi\Tampilan\Penampil;

final class PengendaliProfil
{
    public function __construct(
        private readonly PenggunaSaatIni $penggunaSaatIni,
        private readonly UbahProfil $ubahProfil,
        private readonly UbahKataSandi $ubahKataSandi,
    ) {
    }

    public function tampilkan(): void
    {
        $pengguna = $this->penggunaSaatIni->ambil();
        $this->render($pengguna, [
            'nama_lengkap' => $pengguna->ambilNamaLengkap(),
            'program_studi' => $pengguna->ambilProgramStudi() ?? '',
            'no_telepon' => $pengguna->ambilNoTelepon() ?? '',
        ], [], []);
    }

    public function simpan(): void
    {
        $pengguna = $this->penggunaSaatIni->ambil();
        $isian = [
            'nama_lengkap' => Permintaan::isian('nama_lengkap'),
            'program_studi' => Permintaan::isian('program_studi'),
            'no_telepon' => Permintaan::isian('no_telepon'),
        ];

        try {
            $this->ubahProfil->jalankan(
                (int) $pengguna->ambilId(),
                new DataUbahProfil($isian['nama_lengkap'], $isian['program_studi'], $isian['no_telepon']),
            );
            PesanKilat::tambah('sukses', 'Profil diperbarui.', 'Perubahan data profil Anda sudah disimpan.');
            Respons::alihkan('/profil');

            return;
        } catch (DataTidakValid $pengecualian) {
            $this->render($pengguna, $isian, $pengecualian->ambilGalat(), []);
        }
    }

    public function ubahKataSandi(): void
    {
        $pengguna = $this->penggunaSaatIni->ambil();
        $data = new DataUbahKataSandi(
            Permintaan::isian('kata_sandi_lama'),
            Permintaan::isian('kata_sandi_baru'),
            Permintaan::isian('konfirmasi_kata_sandi'),
        );

        try {
            $this->ubahKataSandi->jalankan((int) $pengguna->ambilId(), $data);
            PesanKilat::tambah('sukses', 'Kata sandi diperbarui.', 'Gunakan kata sandi baru pada saat masuk berikutnya.');
            Respons::alihkan('/profil');

            return;
        } catch (DataTidakValid $pengecualian) {
            $this->render($pengguna, [
                'nama_lengkap' => $pengguna->ambilNamaLengkap(),
                'program_studi' => $pengguna->ambilProgramStudi() ?? '',
                'no_telepon' => $pengguna->ambilNoTelepon() ?? '',
            ], [], $pengecualian->ambilGalat());
        }
    }

    /**
     * @param array<string, string> $isian
     * @param array<string, string> $galatProfil
     * @param array<string, string> $galatSandi
     */
    private function render(Pengguna $pengguna, array $isian, array $galatProfil, array $galatSandi): void
    {
        Penampil::tampilkan('profil/ubah', [
            'judulHalaman' => 'Profil Saya',
            'menuAktif' => 'profil',
            'profil' => $pengguna,
            'isian' => $isian,
            'galatProfil' => $galatProfil,
            'galatSandi' => $galatSandi,
        ], 'aplikasi');
    }
}
