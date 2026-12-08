<?php

declare(strict_types=1);

namespace Aplikasi\Validasi;

use Aplikasi\Data\DataJenisLayanan;
use Domain\NilaiEnum\KategoriLayanan;

final class PemeriksaDataJenisLayanan
{
    /** @throws \Domain\Pengecualian\DataTidakValid */
    public function periksa(DataJenisLayanan $data): KategoriLayanan
    {
        $pemeriksa = new PemeriksaIsian();
        $pemeriksa->wajib('nama', $data->nama, 'Nama layanan');
        $pemeriksa->panjangMaksimal('nama', trim($data->nama), 100, 'Nama layanan');
        $pemeriksa->panjangMaksimal('deskripsi', trim($data->deskripsi), 1000, 'Deskripsi');

        $kategori = KategoriLayanan::tryFrom($data->kategori);
        if ($kategori === null) {
            $pemeriksa->tambahGalat('kategori', 'Pilih kategori layanan.');
        }
        $pemeriksa->lemparBilaGagal();

        return $kategori;
    }
}
