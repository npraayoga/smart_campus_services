<?php

declare(strict_types=1);

namespace Aplikasi\KasusPenggunaan\Notifikasi;

use Domain\Entitas\Notifikasi;
use Domain\Entitas\PengajuanLayanan;
use Domain\Entitas\Pengguna;
use Domain\NilaiEnum\AksiPengajuan;
use Domain\NilaiEnum\PeranPengguna;
use Domain\Repositori\RepositoriNotifikasi;
use Domain\Repositori\RepositoriPengguna;

/**
 * Membuat notifikasi otomatis untuk satu peristiwa pada pengajuan:
 * pengajuan baru (ke Admin), disposisi (ke Dosen), perubahan status (ke pengaju),
 * dan keputusan dosen (ke Admin). Pelaku tidak diberi notifikasi atas tindakannya sendiri.
 */
final class BuatNotifikasi
{
    private const PANJANG_JUDUL = 120;
    private const PANJANG_PESAN = 255;

    public function __construct(
        private readonly RepositoriNotifikasi $repositoriNotifikasi,
        private readonly RepositoriPengguna $repositoriPengguna,
    ) {
    }

    public function jalankan(AksiPengajuan $aksi, PengajuanLayanan $pengajuan, Pengguna $pelaku): void
    {
        foreach ($this->susunPenerimaDanPesan($aksi, $pengajuan, $pelaku) as [$idPenerima, $judul, $pesan]) {
            if ($idPenerima === $pelaku->ambilId()) {
                continue;
            }
            $this->repositoriNotifikasi->simpan(new Notifikasi(
                null,
                $idPenerima,
                $pengajuan->ambilId(),
                $this->potong($judul, self::PANJANG_JUDUL),
                $this->potong($pesan, self::PANJANG_PESAN),
                false,
            ));
        }
    }

    /** @return list<array{0: int, 1: string, 2: string}> pasangan (id penerima, judul, pesan) */
    private function susunPenerimaDanPesan(AksiPengajuan $aksi, PengajuanLayanan $pengajuan, Pengguna $pelaku): array
    {
        $tiket = $pengajuan->ambilKodeTiket();
        $judul = $pengajuan->ambilJudul();
        $catatan = (string) $pengajuan->ambilCatatanAkhir();
        $pengaju = $pengajuan->ambilPengajuId();
        $namaPelaku = $pelaku->ambilNamaLengkap();

        return match ($aksi) {
            AksiPengajuan::AJUKAN => $this->untukSemuaAdmin('Pengajuan baru', "{$namaPelaku} mengajukan \"{$judul}\" ({$tiket})."),
            AksiPengajuan::VERIFIKASI => [[$pengaju, 'Pengajuan diverifikasi', "Pengajuan {$tiket} sudah diverifikasi dan akan dilanjutkan."]],
            AksiPengajuan::DISPOSISI => array_values(array_filter([
                [$pengaju, 'Menunggu persetujuan dosen', "Pengajuan {$tiket} diteruskan ke dosen penyetuju."],
                $pengajuan->ambilDosenPenyetujuId() === null ? null
                    : [$pengajuan->ambilDosenPenyetujuId(), 'Perlu persetujuan Anda', "Pengajuan {$tiket} \"{$judul}\" menunggu keputusan Anda."],
            ])),
            AksiPengajuan::PROSES => [[$pengaju, 'Pengajuan sedang diproses', "Pengajuan {$tiket} sedang dikerjakan."]],
            AksiPengajuan::SELESAI => [[$pengaju, 'Pengajuan selesai', trim("Pengajuan {$tiket} sudah selesai. {$catatan}")]],
            AksiPengajuan::TOLAK => [[$pengaju, 'Pengajuan ditolak', "Pengajuan {$tiket} ditolak. Alasan: {$catatan}"]],
            AksiPengajuan::SETUJUI => [
                [$pengaju, 'Pengajuan disetujui dosen', "Pengajuan {$tiket} disetujui dan akan segera diproses."],
                ...$this->untukSemuaAdmin('Dosen menyetujui pengajuan', "{$namaPelaku} menyetujui pengajuan {$tiket}. Siap diproses."),
            ],
            AksiPengajuan::TOLAK_PERSETUJUAN => [
                [$pengaju, 'Pengajuan ditolak dosen', "Pengajuan {$tiket} ditolak. Alasan: {$catatan}"],
                ...$this->untukSemuaAdmin('Dosen menolak pengajuan', "{$namaPelaku} menolak pengajuan {$tiket}. Alasan: {$catatan}"),
            ],
            // Pembatalan dilakukan sendiri oleh pengaju dan tidak termasuk peristiwa yang diberitahukan.
            AksiPengajuan::BATALKAN => [],
        };
    }

    /** @return list<array{0: int, 1: string, 2: string}> */
    private function untukSemuaAdmin(string $judul, string $pesan): array
    {
        $daftar = [];
        foreach ($this->repositoriPengguna->ambilBerdasarkanPeran(PeranPengguna::ADMIN, true) as $admin) {
            $daftar[] = [(int) $admin->ambilId(), $judul, $pesan];
        }

        return $daftar;
    }

    private function potong(string $teks, int $panjangMaksimal): string
    {
        return mb_strimwidth($teks, 0, $panjangMaksimal, '...');
    }
}
