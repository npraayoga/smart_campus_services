<?php

declare(strict_types=1);

namespace Aplikasi\KasusPenggunaan\JenisLayanan;

use Aplikasi\Data\DataJenisLayanan;
use Aplikasi\Validasi\PemeriksaDataJenisLayanan;
use Domain\Pengecualian\DataTidakDitemukan;
use Domain\Repositori\RepositoriJenisLayanan;

final class UbahJenisLayanan
{
    public function __construct(
        private readonly RepositoriJenisLayanan $repositoriJenisLayanan,
        private readonly PemeriksaDataJenisLayanan $pemeriksaDataJenisLayanan,
    ) {
    }

    public function jalankan(int $id, DataJenisLayanan $data): void
    {
        $jenisLayanan = $this->repositoriJenisLayanan->cariBerdasarkanId($id)
            ?? throw new DataTidakDitemukan('Jenis layanan tidak ditemukan.');

        $kategori = $this->pemeriksaDataJenisLayanan->periksa($data);
        $deskripsi = trim($data->deskripsi);

        $jenisLayanan->ubah(
            trim($data->nama),
            $kategori,
            $deskripsi !== '' ? $deskripsi : null,
            $data->perluPersetujuanDosen,
            $data->aktif,
        );
        $this->repositoriJenisLayanan->simpan($jenisLayanan);
    }
}
