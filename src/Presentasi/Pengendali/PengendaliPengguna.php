<?php

declare(strict_types=1);

namespace Presentasi\Pengendali;

use Aplikasi\Data\DataPenggunaBaru;
use Aplikasi\Data\DataUbahPengguna;
use Aplikasi\KasusPenggunaan\Pengguna\AmbilDaftarPengguna;
use Aplikasi\KasusPenggunaan\Pengguna\AmbilPengguna;
use Aplikasi\KasusPenggunaan\Pengguna\AturStatusAktifPengguna;
use Aplikasi\KasusPenggunaan\Pengguna\ResetKataSandi;
use Aplikasi\KasusPenggunaan\Pengguna\TambahPengguna;
use Aplikasi\KasusPenggunaan\Pengguna\UbahPengguna;
use Domain\Pengecualian\AksiTidakDiizinkan;
use Domain\Pengecualian\DataTidakDitemukan;
use Domain\Pengecualian\DataTidakValid;
use Presentasi\Http\Permintaan;
use Presentasi\Http\PesanKilat;
use Presentasi\Http\Respons;
use Presentasi\Sesi\PenggunaSaatIni;
use Presentasi\Tampilan\Penampil;

/** Kelola pengguna oleh Admin. Rute dilindungi perantara peran admin. */
final class PengendaliPengguna
{
    private const BIDANG = ['nama_lengkap', 'email', 'peran', 'nomor_induk', 'program_studi', 'no_telepon'];

    public function __construct(
        private readonly PenggunaSaatIni $penggunaSaatIni,
        private readonly AmbilDaftarPengguna $ambilDaftarPengguna,
        private readonly AmbilPengguna $ambilPengguna,
        private readonly TambahPengguna $tambahPengguna,
        private readonly UbahPengguna $ubahPengguna,
        private readonly AturStatusAktifPengguna $aturStatusAktifPengguna,
        private readonly ResetKataSandi $resetKataSandi,
        private readonly PengendaliGalat $pengendaliGalat,
    ) {
    }

    public function daftar(): void
    {
        $kataKunci = Permintaan::kueri('cari');
        $peran = Permintaan::kueri('peran');
        $hasil = $this->ambilDaftarPengguna->jalankan($kataKunci, $peran, (int) Permintaan::kueri('halaman'));

        Penampil::tampilkan('pengguna/daftar', [
            'judulHalaman' => 'Kelola Pengguna',
            'menuAktif' => 'admin-pengguna',
            'hasil' => $hasil,
            'kataKunci' => $kataKunci,
            'peranTerpilih' => $peran,
            'idSaya' => $this->penggunaSaatIni->ambil()?->ambilId(),
            'parameterKueri' => array_filter(['cari' => $kataKunci, 'peran' => $peran]),
        ], 'aplikasi');
    }

    public function formTambah(): void
    {
        $this->tampilkanForm(null, ['peran' => 'dosen'], []);
    }

    public function tambah(): void
    {
        $isian = $this->bacaIsian();
        $data = new DataPenggunaBaru(
            $isian['nama_lengkap'],
            $isian['email'],
            $isian['peran'],
            $isian['nomor_induk'],
            $isian['program_studi'],
            $isian['no_telepon'],
            Permintaan::isian('kata_sandi'),
        );

        try {
            $this->tambahPengguna->jalankan($data);
            PesanKilat::tambah('sukses', 'Pengguna ditambahkan.', "Akun {$isian['nama_lengkap']} sudah dibuat dan dapat dipakai untuk masuk.");
            Respons::alihkan('/admin/pengguna');
        } catch (DataTidakValid $pengecualian) {
            $this->tampilkanForm(null, $isian, $pengecualian->ambilGalat());
        }
    }

    public function formUbah(string $id): void
    {
        $pengguna = $this->ambilAtauNull((int) $id);
        if ($pengguna === null) {
            $this->pengendaliGalat->tidakDitemukan();

            return;
        }
        $this->tampilkanForm($pengguna->ambilId(), [
            'nama_lengkap' => $pengguna->ambilNamaLengkap(),
            'email' => $pengguna->ambilEmail(),
            'peran' => $pengguna->ambilPeran()->value,
            'nomor_induk' => $pengguna->ambilNomorInduk() ?? '',
            'program_studi' => $pengguna->ambilProgramStudi() ?? '',
            'no_telepon' => $pengguna->ambilNoTelepon() ?? '',
        ], []);
    }

    public function ubah(string $id): void
    {
        $idPengguna = (int) $id;
        $isian = $this->bacaIsian();
        $data = new DataUbahPengguna(
            $isian['nama_lengkap'],
            $isian['email'],
            $isian['peran'],
            $isian['nomor_induk'],
            $isian['program_studi'],
            $isian['no_telepon'],
        );

        try {
            $this->ubahPengguna->jalankan($idPengguna, (int) $this->penggunaSaatIni->ambil()?->ambilId(), $data);
            PesanKilat::tambah('sukses', 'Pengguna diperbarui.', 'Perubahan data pengguna sudah disimpan.');
            Respons::alihkan('/admin/pengguna');
        } catch (DataTidakValid $pengecualian) {
            $this->tampilkanForm($idPengguna, $isian, $pengecualian->ambilGalat());
        } catch (DataTidakDitemukan) {
            $this->pengendaliGalat->tidakDitemukan();
        }
    }

    public function aturStatus(string $id): void
    {
        $aktif = Permintaan::isian('aktif') === '1';
        try {
            $this->aturStatusAktifPengguna->jalankan((int) $id, $aktif, (int) $this->penggunaSaatIni->ambil()?->ambilId());
            PesanKilat::tambah('sukses', $aktif ? 'Akun diaktifkan.' : 'Akun dinonaktifkan.', $aktif ? 'Pengguna dapat masuk kembali.' : 'Pengguna tidak dapat masuk sampai diaktifkan lagi.');
        } catch (AksiTidakDiizinkan $pengecualian) {
            PesanKilat::tambah('bahaya', 'Aksi ditolak.', $pengecualian->getMessage());
        } catch (DataTidakDitemukan) {
            $this->pengendaliGalat->tidakDitemukan();

            return;
        }
        Respons::alihkan('/admin/pengguna');
    }

    public function resetKataSandi(string $id): void
    {
        try {
            $sementara = $this->resetKataSandi->jalankan((int) $id);
            PesanKilat::tambah('peringatan', 'Kata sandi direset.', "Kata sandi sementara: {$sementara}. Catat sekarang dan berikan kepada pengguna; pesan ini tidak akan tampil lagi.");
        } catch (DataTidakDitemukan) {
            $this->pengendaliGalat->tidakDitemukan();

            return;
        }
        Respons::alihkan('/admin/pengguna');
    }

    /** @return array<string, string> */
    private function bacaIsian(): array
    {
        $isian = [];
        foreach (self::BIDANG as $kunci) {
            $isian[$kunci] = Permintaan::isian($kunci);
        }

        return $isian;
    }

    /**
     * @param array<string, string> $isian
     * @param array<string, string> $galat
     */
    private function tampilkanForm(?int $idPengguna, array $isian, array $galat): void
    {
        $sedangUbah = $idPengguna !== null;
        Penampil::tampilkan('pengguna/form', [
            'judulHalaman' => $sedangUbah ? 'Ubah Pengguna' : 'Tambah Pengguna',
            'menuAktif' => 'admin-pengguna',
            'idPengguna' => $idPengguna,
            'isian' => $isian,
            'galat' => $galat,
        ], 'aplikasi');
    }

    private function ambilAtauNull(int $id): ?\Domain\Entitas\Pengguna
    {
        try {
            return $this->ambilPengguna->jalankan($id);
        } catch (DataTidakDitemukan) {
            return null;
        }
    }
}
