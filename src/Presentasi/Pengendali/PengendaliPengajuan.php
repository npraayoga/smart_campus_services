<?php

declare(strict_types=1);

namespace Presentasi\Pengendali;

use Aplikasi\Data\DataPengajuanBaru;
use Aplikasi\KasusPenggunaan\JenisLayanan\AmbilJenisLayananAktif;
use Aplikasi\KasusPenggunaan\Pengajuan\AjukanLayanan;
use Aplikasi\KasusPenggunaan\Pengajuan\AmbilDaftarPengajuan;
use Aplikasi\KasusPenggunaan\Pengajuan\AmbilDetailPengajuan;
use Aplikasi\KasusPenggunaan\Pengajuan\AmbilLampiranUntukUnduh;
use Aplikasi\KasusPenggunaan\Pengajuan\BatalkanPengajuan;
use Aplikasi\KasusPenggunaan\Pengguna\AmbilDaftarDosenAktif;
use Domain\Entitas\Pengguna;
use Domain\Entitas\PengajuanLayanan;
use Domain\NilaiEnum\AksiPengajuan;
use Domain\NilaiEnum\StatusPengajuan;
use Domain\Pengecualian\AksesDitolak;
use Domain\Pengecualian\DataTidakDitemukan;
use Domain\Pengecualian\DataTidakValid;
use Domain\Pengecualian\TransisiStatusTidakValid;
use Domain\Repositori\FilterPengajuan;
use Presentasi\Http\Permintaan;
use Presentasi\Http\PesanKilat;
use Presentasi\Http\Respons;
use Presentasi\Sesi\PenggunaSaatIni;
use Presentasi\Tampilan\Penampil;
use Presentasi\Tampilan\TahapanStatus;

/** Pengajuan layanan oleh Mahasiswa dan Dosen, serta halaman detail (juga dibuka Admin dan dosen penyetuju). */
final class PengendaliPengajuan
{
    public function __construct(
        private readonly PenggunaSaatIni $penggunaSaatIni,
        private readonly AmbilDaftarPengajuan $ambilDaftarPengajuan,
        private readonly AmbilJenisLayananAktif $ambilJenisLayananAktif,
        private readonly AjukanLayanan $ajukanLayanan,
        private readonly AmbilDetailPengajuan $ambilDetailPengajuan,
        private readonly BatalkanPengajuan $batalkanPengajuan,
        private readonly AmbilLampiranUntukUnduh $ambilLampiranUntukUnduh,
        private readonly AmbilDaftarDosenAktif $ambilDaftarDosenAktif,
        private readonly PengendaliGalat $pengendaliGalat,
    ) {
    }

    public function daftar(): void
    {
        $status = Permintaan::kueri('status');
        $jenis = Permintaan::kueri('jenis');
        $kataKunci = trim(Permintaan::kueri('cari'));

        $hasil = $this->ambilDaftarPengajuan->jalankan(
            new FilterPengajuan(
                pengajuId: $this->penggunaSaatIni->ambil()?->ambilId(),
                status: StatusPengajuan::tryFrom($status),
                jenisLayananId: ctype_digit($jenis) ? (int) $jenis : null,
                kataKunci: $kataKunci !== '' ? $kataKunci : null,
            ),
            (int) Permintaan::kueri('halaman'),
        );

        Penampil::tampilkan('pengajuan/daftar', [
            'judulHalaman' => 'Status Layanan Saya',
            'menuAktif' => 'pengajuan',
            'hasil' => $hasil,
            'daftarJenis' => $this->ambilJenisLayananAktif->jalankan(),
            'daftarStatus' => StatusPengajuan::cases(),
            'saringan' => ['status' => $status, 'jenis' => $jenis, 'cari' => $kataKunci],
            'parameterKueri' => array_filter(['status' => $status, 'jenis' => $jenis, 'cari' => $kataKunci]),
        ], 'aplikasi');
    }

    public function formBuat(): void
    {
        $this->tampilkanForm(['jenis_layanan_id' => Permintaan::kueri('jenis')], []);
    }

    public function simpan(): void
    {
        $isian = [
            'jenis_layanan_id' => Permintaan::isian('jenis_layanan_id'),
            'judul' => Permintaan::isian('judul'),
            'deskripsi' => Permintaan::isian('deskripsi'),
        ];
        $data = new DataPengajuanBaru(
            ctype_digit($isian['jenis_layanan_id']) ? (int) $isian['jenis_layanan_id'] : 0,
            $isian['judul'],
            $isian['deskripsi'],
            Permintaan::berkas('lampiran'),
        );

        try {
            $pengajuan = $this->ajukanLayanan->jalankan($this->penggunaSaatIni->ambil(), $data);
            PesanKilat::tambah('sukses', 'Pengajuan terkirim.', 'Nomor tiket Anda: ' . $pengajuan->ambilKodeTiket() . '. Simpan nomor ini untuk memantau status layanan.');
            Respons::alihkan('/pengajuan/' . $pengajuan->ambilId());
        } catch (DataTidakValid $pengecualian) {
            $this->tampilkanForm($isian, $pengecualian->ambilGalat());
        } catch (AksesDitolak) {
            $this->pengendaliGalat->dilarang();
        }
    }

    public function detail(string $id): void
    {
        $pengguna = $this->penggunaSaatIni->ambil();
        try {
            $detail = $this->ambilDetailPengajuan->jalankan((int) $id, $pengguna);
        } catch (DataTidakDitemukan) {
            $this->pengendaliGalat->tidakDitemukan();

            return;
        } catch (AksesDitolak) {
            $this->pengendaliGalat->dilarang();

            return;
        }

        $pengajuan = $detail->pengajuan;
        $statusDicapai = array_map(static fn ($riwayat) => $riwayat->ambilStatusBaru(), $detail->riwayat);
        $aksiTersedia = array_map(static fn (AksiPengajuan $aksi): string => $aksi->value, $pengajuan->aksiTersediaUntuk($pengguna));

        Penampil::tampilkan('pengajuan/detail', [
            'judulHalaman' => 'Detail Pengajuan',
            'menuAktif' => $this->tentukanMenuAktif($pengajuan, $pengguna),
            'alamatKembali' => $this->tentukanAlamatKembali($pengajuan, $pengguna),
            'detail' => $detail,
            'aksiTersedia' => $aksiTersedia,
            'daftarDosen' => in_array(AksiPengajuan::DISPOSISI->value, $aksiTersedia, true) ? $this->ambilDaftarDosenAktif->jalankan() : [],
            'langkah' => TahapanStatus::susun(
                $pengajuan->ambilStatus(),
                $pengajuan->ambilRelasi()?->jenisPerluPersetujuanDosen ?? false,
                $statusDicapai,
            ),
        ], 'aplikasi');
    }

    public function batalkan(string $id): void
    {
        try {
            $this->batalkanPengajuan->jalankan((int) $id, $this->penggunaSaatIni->ambil());
            PesanKilat::tambah('sukses', 'Pengajuan dibatalkan.', 'Pengajuan Anda sudah dibatalkan.');
        } catch (TransisiStatusTidakValid) {
            PesanKilat::tambah('bahaya', 'Pengajuan tidak dapat dibatalkan.', 'Pembatalan hanya bisa dilakukan selama status masih Diajukan.');
        } catch (DataTidakDitemukan) {
            $this->pengendaliGalat->tidakDitemukan();

            return;
        } catch (AksesDitolak) {
            $this->pengendaliGalat->dilarang();

            return;
        }
        Respons::alihkan('/pengajuan/' . (int) $id);
    }

    public function unduhLampiran(string $id, string $idLampiran): void
    {
        try {
            $berkas = $this->ambilLampiranUntukUnduh->jalankan((int) $id, (int) $idLampiran, $this->penggunaSaatIni->ambil());
        } catch (DataTidakDitemukan) {
            $this->pengendaliGalat->tidakDitemukan();

            return;
        } catch (AksesDitolak) {
            $this->pengendaliGalat->dilarang();

            return;
        }
        if (!is_file($berkas->jalurMutlak)) {
            $this->pengendaliGalat->tidakDitemukan();

            return;
        }
        Respons::kirimBerkas($berkas);
    }

    private function tentukanMenuAktif(PengajuanLayanan $pengajuan, Pengguna $pengguna): string
    {
        if ($pengguna->apakahAdmin()) {
            return 'admin-pengajuan';
        }

        return $pengajuan->ambilPengajuId() === $pengguna->ambilId() ? 'pengajuan' : 'persetujuan';
    }

    private function tentukanAlamatKembali(PengajuanLayanan $pengajuan, Pengguna $pengguna): string
    {
        return match ($this->tentukanMenuAktif($pengajuan, $pengguna)) {
            'admin-pengajuan' => '/admin/pengajuan',
            'persetujuan' => '/persetujuan',
            default => '/pengajuan',
        };
    }

    /**
     * @param array<string, string> $isian
     * @param array<string, string> $galat
     */
    private function tampilkanForm(array $isian, array $galat): void
    {
        Penampil::tampilkan('pengajuan/form', [
            'judulHalaman' => 'Ajukan Layanan',
            'menuAktif' => 'pengajuan-buat',
            'daftarJenis' => $this->ambilJenisLayananAktif->jalankan(),
            'isian' => $isian,
            'galat' => $galat,
        ], 'aplikasi');
    }
}
