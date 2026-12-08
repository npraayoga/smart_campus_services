<?php

declare(strict_types=1);

namespace Presentasi\Pengendali;

use Aplikasi\KasusPenggunaan\JenisLayanan\AmbilDaftarJenisLayanan;
use Aplikasi\KasusPenggunaan\Laporan\SusunBuktiPengajuan;
use Aplikasi\KasusPenggunaan\Laporan\SusunLaporanRekap;
use Domain\NilaiEnum\StatusPengajuan;
use Domain\Pengecualian\AksesDitolak;
use Domain\Pengecualian\DataTidakDitemukan;
use Domain\Pengecualian\DataTidakValid;
use Domain\Pengecualian\LaporanKosong;
use Domain\Repositori\FilterPengajuan;
use Presentasi\Http\Permintaan;
use Presentasi\Http\PesanKilat;
use Presentasi\Http\Respons;
use Presentasi\Sesi\PenggunaSaatIni;
use Presentasi\Tampilan\Penampil;

/** Ekspor PDF: laporan rekap (Admin) dan bukti pengajuan (pemilik atau Admin). */
final class PengendaliLaporan
{
    public function __construct(
        private readonly PenggunaSaatIni $penggunaSaatIni,
        private readonly AmbilDaftarJenisLayanan $ambilDaftarJenisLayanan,
        private readonly SusunLaporanRekap $susunLaporanRekap,
        private readonly SusunBuktiPengajuan $susunBuktiPengajuan,
        private readonly PengendaliGalat $pengendaliGalat,
    ) {
    }

    public function formulir(): void
    {
        Penampil::tampilkan('laporan/formulir', [
            'judulHalaman' => 'Laporan',
            'menuAktif' => 'laporan',
            'daftarJenis' => $this->ambilDaftarJenisLayanan->jalankan(),
            'daftarStatus' => StatusPengajuan::cases(),
            'saringan' => $this->bacaSaringan(),
        ], 'aplikasi');
    }

    public function unduhRekap(): void
    {
        $saringan = $this->bacaSaringan();
        $filter = new FilterPengajuan(
            status: StatusPengajuan::tryFrom($saringan['status']),
            jenisLayananId: ctype_digit($saringan['jenis']) ? (int) $saringan['jenis'] : null,
            tanggalMulai: $saringan['tanggal_mulai'] ?: null,
            tanggalAkhir: $saringan['tanggal_akhir'] ?: null,
        );

        try {
            $berkas = $this->susunLaporanRekap->jalankan($filter, $this->penggunaSaatIni->ambil());
        } catch (LaporanKosong $pengecualian) {
            PesanKilat::tambah('peringatan', 'Tidak ada data', $pengecualian->getMessage() . ' Ubah periode atau saringan, lalu coba lagi.');
            $this->kembaliKeFormulir($saringan);

            return;
        } catch (DataTidakValid $pengecualian) {
            PesanKilat::tambah('bahaya', 'Saringan belum valid', implode(' ', $pengecualian->ambilGalat()));
            $this->kembaliKeFormulir($saringan);

            return;
        } catch (AksesDitolak) {
            $this->pengendaliGalat->dilarang();

            return;
        }

        session_write_close();
        Respons::kirimPdf($berkas);
    }

    public function bukti(string $id): void
    {
        try {
            $berkas = $this->susunBuktiPengajuan->jalankan((int) $id, $this->penggunaSaatIni->ambil());
        } catch (DataTidakDitemukan) {
            $this->pengendaliGalat->tidakDitemukan();

            return;
        } catch (AksesDitolak) {
            $this->pengendaliGalat->dilarang();

            return;
        }

        session_write_close();
        Respons::kirimPdf($berkas);
    }

    /** @return array{status: string, jenis: string, tanggal_mulai: string, tanggal_akhir: string} */
    private function bacaSaringan(): array
    {
        return [
            'status' => Permintaan::kueri('status'),
            'jenis' => Permintaan::kueri('jenis'),
            'tanggal_mulai' => $this->bacaTanggal(Permintaan::kueri('tanggal_mulai')),
            'tanggal_akhir' => $this->bacaTanggal(Permintaan::kueri('tanggal_akhir')),
        ];
    }

    /** @param array<string, string> $saringan */
    private function kembaliKeFormulir(array $saringan): void
    {
        $kueri = http_build_query(array_filter($saringan));
        Respons::alihkan('/laporan' . ($kueri !== '' ? '?' . $kueri : ''));
    }

    /** Hanya format YYYY-MM-DD yang valid; selain itu diabaikan. */
    private function bacaTanggal(string $nilai): string
    {
        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $nilai, $bagian) !== 1) {
            return '';
        }

        return checkdate((int) $bagian[2], (int) $bagian[3], (int) $bagian[1]) ? $nilai : '';
    }
}
