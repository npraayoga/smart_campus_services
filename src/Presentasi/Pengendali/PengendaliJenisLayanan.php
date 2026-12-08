<?php

declare(strict_types=1);

namespace Presentasi\Pengendali;

use Aplikasi\Data\DataJenisLayanan;
use Aplikasi\KasusPenggunaan\JenisLayanan\AmbilDaftarJenisLayanan;
use Aplikasi\KasusPenggunaan\JenisLayanan\AmbilJenisLayanan;
use Aplikasi\KasusPenggunaan\JenisLayanan\TambahJenisLayanan;
use Aplikasi\KasusPenggunaan\JenisLayanan\UbahJenisLayanan;
use Domain\Pengecualian\DataTidakDitemukan;
use Domain\Pengecualian\DataTidakValid;
use Presentasi\Http\Permintaan;
use Presentasi\Http\PesanKilat;
use Presentasi\Http\Respons;
use Presentasi\Tampilan\Penampil;

/** Kelola katalog jenis layanan oleh Admin. Rute dilindungi perantara peran admin. */
final class PengendaliJenisLayanan
{
    public function __construct(
        private readonly AmbilDaftarJenisLayanan $ambilDaftarJenisLayanan,
        private readonly AmbilJenisLayanan $ambilJenisLayanan,
        private readonly TambahJenisLayanan $tambahJenisLayanan,
        private readonly UbahJenisLayanan $ubahJenisLayanan,
        private readonly PengendaliGalat $pengendaliGalat,
    ) {
    }

    public function daftar(): void
    {
        Penampil::tampilkan('jenis_layanan/daftar', [
            'judulHalaman' => 'Jenis Layanan',
            'menuAktif' => 'admin-jenis-layanan',
            'daftarJenis' => $this->ambilDaftarJenisLayanan->jalankan(),
        ], 'aplikasi');
    }

    public function formTambah(): void
    {
        $this->tampilkanForm(null, ['kategori' => 'akademik', 'aktif' => '1'], []);
    }

    public function tambah(): void
    {
        $isian = $this->bacaIsian();
        try {
            $this->tambahJenisLayanan->jalankan($this->buatData($isian));
            PesanKilat::tambah('sukses', 'Jenis layanan ditambahkan.', 'Jenis layanan baru sudah tersedia untuk pengajuan.');
            Respons::alihkan('/admin/jenis-layanan');
        } catch (DataTidakValid $pengecualian) {
            $this->tampilkanForm(null, $isian, $pengecualian->ambilGalat());
        }
    }

    public function formUbah(string $id): void
    {
        try {
            $jenis = $this->ambilJenisLayanan->jalankan((int) $id);
        } catch (DataTidakDitemukan) {
            $this->pengendaliGalat->tidakDitemukan();

            return;
        }
        $this->tampilkanForm($jenis->ambilId(), [
            'nama' => $jenis->ambilNama(),
            'kategori' => $jenis->ambilKategori()->value,
            'deskripsi' => $jenis->ambilDeskripsi() ?? '',
            'perlu_persetujuan_dosen' => $jenis->perluPersetujuanDosen() ? '1' : '',
            'aktif' => $jenis->apakahAktif() ? '1' : '',
        ], []);
    }

    public function ubah(string $id): void
    {
        $isian = $this->bacaIsian();
        try {
            $this->ubahJenisLayanan->jalankan((int) $id, $this->buatData($isian));
            PesanKilat::tambah('sukses', 'Jenis layanan diperbarui.', 'Perubahan sudah disimpan.');
            Respons::alihkan('/admin/jenis-layanan');
        } catch (DataTidakValid $pengecualian) {
            $this->tampilkanForm((int) $id, $isian, $pengecualian->ambilGalat());
        } catch (DataTidakDitemukan) {
            $this->pengendaliGalat->tidakDitemukan();
        }
    }

    /** @return array<string, string> */
    private function bacaIsian(): array
    {
        return [
            'nama' => Permintaan::isian('nama'),
            'kategori' => Permintaan::isian('kategori'),
            'deskripsi' => Permintaan::isian('deskripsi'),
            'perlu_persetujuan_dosen' => Permintaan::isian('perlu_persetujuan_dosen'),
            'aktif' => Permintaan::isian('aktif'),
        ];
    }

    /** @param array<string, string> $isian */
    private function buatData(array $isian): DataJenisLayanan
    {
        return new DataJenisLayanan(
            $isian['nama'],
            $isian['kategori'],
            $isian['deskripsi'],
            $isian['perlu_persetujuan_dosen'] === '1',
            $isian['aktif'] === '1',
        );
    }

    /**
     * @param array<string, string> $isian
     * @param array<string, string> $galat
     */
    private function tampilkanForm(?int $idJenis, array $isian, array $galat): void
    {
        Penampil::tampilkan('jenis_layanan/form', [
            'judulHalaman' => $idJenis === null ? 'Tambah Jenis Layanan' : 'Ubah Jenis Layanan',
            'menuAktif' => 'admin-jenis-layanan',
            'idJenis' => $idJenis,
            'isian' => $isian,
            'galat' => $galat,
        ], 'aplikasi');
    }
}
