<?php

declare(strict_types=1);

namespace Aplikasi\KasusPenggunaan\Pengajuan;

use Aplikasi\Data\DataPengajuanBaru;
use Aplikasi\KasusPenggunaan\Notifikasi\BuatNotifikasi;
use Aplikasi\Kontrak\PembuatKodeTiket;
use Aplikasi\Kontrak\PengelolaTransaksi;
use Aplikasi\Kontrak\PenyimpananBerkas;
use Aplikasi\Validasi\PemeriksaIsian;
use Aplikasi\Validasi\PemeriksaLampiran;
use Domain\Entitas\Lampiran;
use Domain\Entitas\Pengguna;
use Domain\Entitas\PengajuanLayanan;
use Domain\Entitas\RiwayatStatus;
use Domain\NilaiEnum\AksiPengajuan;
use Domain\NilaiEnum\StatusPengajuan;
use Domain\Pengecualian\AksesDitolak;
use Domain\Repositori\RepositoriJenisLayanan;
use Domain\Repositori\RepositoriLampiran;
use Domain\Repositori\RepositoriPengajuan;
use Domain\Repositori\RepositoriRiwayatStatus;
use Throwable;

final class AjukanLayanan
{
    public function __construct(
        private readonly RepositoriPengajuan $repositoriPengajuan,
        private readonly RepositoriJenisLayanan $repositoriJenisLayanan,
        private readonly RepositoriRiwayatStatus $repositoriRiwayatStatus,
        private readonly RepositoriLampiran $repositoriLampiran,
        private readonly PenyimpananBerkas $penyimpananBerkas,
        private readonly PengelolaTransaksi $pengelolaTransaksi,
        private readonly PembuatKodeTiket $pembuatKodeTiket,
        private readonly PemeriksaLampiran $pemeriksaLampiran,
        private readonly BuatNotifikasi $buatNotifikasi,
    ) {
    }

    /**
     * @throws AksesDitolak bila pelaku tidak boleh mengajukan layanan
     * @throws \Domain\Pengecualian\DataTidakValid bila isian atau lampiran tidak valid
     */
    public function jalankan(Pengguna $pelaku, DataPengajuanBaru $data): PengajuanLayanan
    {
        if (!$pelaku->bolehMengajukanLayanan()) {
            throw new AksesDitolak('Admin tidak dapat mengajukan layanan.');
        }

        $judul = trim($data->judul);
        $deskripsi = trim($data->deskripsi);
        $daftarTipe = $this->periksaData($data->jenisLayananId, $judul, $deskripsi, $data);

        $pengajuan = PengajuanLayanan::baru(
            $this->pembuatKodeTiket->buat(),
            (int) $pelaku->ambilId(),
            $data->jenisLayananId,
            $judul,
            $deskripsi,
        );

        $jalurTersimpan = [];
        try {
            $this->pengelolaTransaksi->jalankan(function () use ($pengajuan, $pelaku, $data, $daftarTipe, &$jalurTersimpan): void {
                $idPengajuan = $this->repositoriPengajuan->simpan($pengajuan);
                $this->catatRiwayatAwal($idPengajuan, (int) $pelaku->ambilId());
                foreach ($data->berkas as $urutan => $berkas) {
                    $jalur = $this->penyimpananBerkas->simpan($berkas, $daftarTipe[$urutan]);
                    $jalurTersimpan[] = $jalur;
                    $this->repositoriLampiran->simpan(new Lampiran(null, $idPengajuan, $berkas->namaAsli, $jalur, $berkas->ukuran, $daftarTipe[$urutan]));
                }
                $this->buatNotifikasi->jalankan(AksiPengajuan::AJUKAN, $pengajuan, $pelaku);
            });
        } catch (Throwable $galat) {
            // Transaksi dibatalkan; berkas yang sempat tersimpan dibersihkan agar tidak menjadi sampah.
            foreach ($jalurTersimpan as $jalur) {
                $this->penyimpananBerkas->hapus($jalur);
            }
            throw $galat;
        }

        return $pengajuan;
    }

    /** @return list<string> tipe MIME tiap berkas */
    private function periksaData(int $jenisLayananId, string $judul, string $deskripsi, DataPengajuanBaru $data): array
    {
        $pemeriksa = new PemeriksaIsian();

        $jenisLayanan = $this->repositoriJenisLayanan->cariBerdasarkanId($jenisLayananId);
        if ($jenisLayanan === null || !$jenisLayanan->apakahAktif()) {
            $pemeriksa->tambahGalat('jenis_layanan_id', 'Pilih jenis layanan yang tersedia.');
        }
        $pemeriksa->wajib('judul', $judul, 'Judul');
        $pemeriksa->panjangMinimal('judul', $judul, 5, 'Judul');
        $pemeriksa->panjangMaksimal('judul', $judul, 150, 'Judul');
        $pemeriksa->wajib('deskripsi', $deskripsi, 'Deskripsi');
        $pemeriksa->panjangMinimal('deskripsi', $deskripsi, 10, 'Deskripsi');
        $pemeriksa->panjangMaksimal('deskripsi', $deskripsi, 5000, 'Deskripsi');
        $daftarTipe = $this->pemeriksaLampiran->periksa($pemeriksa, $data->berkas);
        $pemeriksa->lemparBilaGagal();

        return $daftarTipe;
    }

    private function catatRiwayatAwal(int $idPengajuan, int $idPengaju): void
    {
        $this->repositoriRiwayatStatus->simpan(
            new RiwayatStatus(null, $idPengajuan, $idPengaju, null, StatusPengajuan::DIAJUKAN, 'Pengajuan dibuat.')
        );
    }
}
