<?php

declare(strict_types=1);

namespace Presentasi\Pengendali;

use Domain\Pengecualian\AksesDitolak;
use Domain\Pengecualian\DataTidakDitemukan;
use Domain\Pengecualian\DataTidakValid;
use Domain\Pengecualian\TransisiStatusTidakValid;
use Presentasi\Http\PesanKilat;
use Presentasi\Http\Respons;

/**
 * Menjalankan satu tindakan terhadap pengajuan lalu menerjemahkan hasilnya menjadi pesan dan pengalihan
 * ke halaman detail. Dipakai bersama oleh pengendali Admin dan pengendali persetujuan Dosen.
 */
final class PenjalanAksiPengajuan
{
    public function __construct(private readonly PengendaliGalat $pengendaliGalat)
    {
    }

    /** @param callable(int): void $aksi menerima id pengajuan */
    public function jalankan(string $id, callable $aksi, string $judulSukses, string $pesanSukses): void
    {
        $idPengajuan = (int) $id;
        try {
            $aksi($idPengajuan);
            PesanKilat::tambah('sukses', $judulSukses, $pesanSukses);
        } catch (DataTidakValid $pengecualian) {
            $galat = $pengecualian->ambilGalat();
            PesanKilat::tambah('bahaya', 'Isian belum sesuai.', (string) reset($galat));
        } catch (TransisiStatusTidakValid $pengecualian) {
            PesanKilat::tambah('bahaya', 'Tindakan tidak dapat dilakukan.', $pengecualian->getMessage());
        } catch (DataTidakDitemukan) {
            $this->pengendaliGalat->tidakDitemukan();

            return;
        } catch (AksesDitolak) {
            $this->pengendaliGalat->dilarang();

            return;
        }
        Respons::alihkan('/pengajuan/' . $idPengajuan);
    }
}
