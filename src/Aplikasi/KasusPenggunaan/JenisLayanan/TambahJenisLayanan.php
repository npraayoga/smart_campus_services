<?php

declare(strict_types=1);

namespace Aplikasi\KasusPenggunaan\JenisLayanan;

use Aplikasi\Data\DataJenisLayanan;
use Aplikasi\Validasi\PemeriksaDataJenisLayanan;
use Domain\Entitas\JenisLayanan;
use Domain\Repositori\RepositoriJenisLayanan;

final class TambahJenisLayanan
{
    public function __construct(
        private readonly RepositoriJenisLayanan $repositoriJenisLayanan,
        private readonly PemeriksaDataJenisLayanan $pemeriksaDataJenisLayanan,
    ) {
    }

    /** @return int id jenis layanan baru */
    public function jalankan(DataJenisLayanan $data): int
    {
        $kategori = $this->pemeriksaDataJenisLayanan->periksa($data);
        $deskripsi = trim($data->deskripsi);

        return $this->repositoriJenisLayanan->simpan(new JenisLayanan(
            null,
            trim($data->nama),
            $kategori,
            $deskripsi !== '' ? $deskripsi : null,
            $data->perluPersetujuanDosen,
            $data->aktif,
        ));
    }
}
