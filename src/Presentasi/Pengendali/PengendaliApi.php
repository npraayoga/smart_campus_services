<?php

declare(strict_types=1);

namespace Presentasi\Pengendali;

use Aplikasi\KasusPenggunaan\Pengajuan\AmbilStatusPengajuan;
use Domain\NilaiEnum\AksiPengajuan;
use Domain\Pengecualian\AksesDitolak;
use Domain\Pengecualian\DataTidakDitemukan;
use Presentasi\Http\Permintaan;
use Presentasi\Http\Respons;
use Presentasi\Sesi\PenggunaSaatIni;
use Presentasi\Tampilan\Penampil;
use Presentasi\Tampilan\TahapanStatus;

/**
 * Endpoint JSON untuk JavaScript. Format jawaban seragam:
 * {"berhasil": true, "data": {...}} atau {"berhasil": false, "pesan": "..."}.
 */
final class PengendaliApi
{
    public function __construct(
        private readonly PenggunaSaatIni $penggunaSaatIni,
        private readonly AmbilStatusPengajuan $ambilStatusPengajuan,
        private readonly PengendaliGalat $pengendaliGalat,
    ) {
    }

    /**
     * Status terbaru sebuah pengajuan. Parameter ?versi=N berisi penanda versi yang sudah dimiliki klien;
     * bila belum berubah, jawabannya hanya {"berubah": false}.
     */
    public function statusPengajuan(string $id): void
    {
        $pengguna = $this->penggunaSaatIni->ambil();
        // Endpoint ini hanya membaca; sesi dilepas agar polling tidak menahan permintaan lain dari pengguna yang sama.
        session_write_close();

        try {
            $ringkasan = $this->ambilStatusPengajuan->jalankan((int) $id, $pengguna, (int) Permintaan::kueri('versi'));
        } catch (DataTidakDitemukan) {
            $this->pengendaliGalat->tidakDitemukan();

            return;
        } catch (AksesDitolak) {
            $this->pengendaliGalat->dilarang();

            return;
        }

        $pengajuan = $ringkasan->pengajuan;
        $data = [
            'berubah' => $ringkasan->berubah,
            'versi' => $ringkasan->versi,
            'status' => $pengajuan->ambilStatus()->value,
            'labelStatus' => $pengajuan->ambilStatus()->label(),
            'final' => $pengajuan->apakahFinal(),
        ];

        if ($ringkasan->berubah) {
            $data['aksiTersedia'] = array_map(
                static fn (AksiPengajuan $aksi): string => $aksi->value,
                $pengajuan->aksiTersediaUntuk($pengguna),
            );
            // Fragmen HTML dirender di server dengan komponen yang sama seperti halaman detail,
            // sehingga markup dan escape output hanya ada di satu tempat.
            $data['html'] = [
                'badge' => Penampil::komponen('badge_status', ['status' => $pengajuan->ambilStatus()->value]),
                'rincian' => Penampil::komponen('rincian_pengajuan', ['pengajuan' => $pengajuan]),
                'catatan' => Penampil::komponen('catatan_pengajuan', ['pengajuan' => $pengajuan]),
                'stepper' => Penampil::komponen('stepper_status', ['langkah' => TahapanStatus::dariRiwayat($pengajuan, $ringkasan->riwayat)]),
                'riwayat' => Penampil::komponen('linimasa_riwayat', ['riwayat' => $ringkasan->riwayat]),
            ];
        }

        Respons::json(['berhasil' => true, 'data' => $data]);
    }
}
