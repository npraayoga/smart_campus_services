<?php

declare(strict_types=1);

namespace Presentasi\Pengendali;

use Aplikasi\KasusPenggunaan\Notifikasi\AmbilDaftarNotifikasi;
use Aplikasi\KasusPenggunaan\Notifikasi\TandaiNotifikasiDibaca;
use Aplikasi\KasusPenggunaan\Notifikasi\TandaiSemuaNotifikasiDibaca;
use Domain\Pengecualian\DataTidakDitemukan;
use Presentasi\Http\Permintaan;
use Presentasi\Http\PesanKilat;
use Presentasi\Http\Respons;
use Presentasi\Sesi\PenggunaSaatIni;
use Presentasi\Tampilan\Penampil;

/** Halaman notifikasi (versi tanpa JavaScript tetap berfungsi lewat tautan dan formulir). */
final class PengendaliNotifikasi
{
    public function __construct(
        private readonly PenggunaSaatIni $penggunaSaatIni,
        private readonly AmbilDaftarNotifikasi $ambilDaftarNotifikasi,
        private readonly TandaiNotifikasiDibaca $tandaiNotifikasiDibaca,
        private readonly TandaiSemuaNotifikasiDibaca $tandaiSemuaNotifikasiDibaca,
        private readonly PengendaliGalat $pengendaliGalat,
    ) {
    }

    public function daftar(): void
    {
        Penampil::tampilkan('notifikasi/daftar', [
            'judulHalaman' => 'Notifikasi',
            'menuAktif' => 'notifikasi',
            'hasil' => $this->ambilDaftarNotifikasi->jalankan($this->idPengguna(), (int) Permintaan::kueri('halaman')),
        ], 'aplikasi');
    }

    /** Menandai dibaca lalu membuka pengajuan terkait. */
    public function buka(string $id): void
    {
        try {
            $notifikasi = $this->tandaiNotifikasiDibaca->jalankan((int) $id, $this->idPengguna());
        } catch (DataTidakDitemukan) {
            $this->pengendaliGalat->tidakDitemukan();

            return;
        }

        $idPengajuan = $notifikasi->ambilPengajuanId();
        Respons::alihkan($idPengajuan !== null ? '/pengajuan/' . $idPengajuan : '/notifikasi');
    }

    public function bacaSemua(): void
    {
        $jumlah = $this->tandaiSemuaNotifikasiDibaca->jalankan($this->idPengguna());
        PesanKilat::tambah('sukses', 'Notifikasi ditandai dibaca.', $jumlah > 0 ? "{$jumlah} notifikasi sudah ditandai dibaca." : 'Tidak ada notifikasi yang belum dibaca.');
        Respons::alihkan('/notifikasi');
    }

    private function idPengguna(): int
    {
        return (int) $this->penggunaSaatIni->ambil()?->ambilId();
    }
}
