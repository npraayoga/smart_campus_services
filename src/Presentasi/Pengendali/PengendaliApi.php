<?php

declare(strict_types=1);

namespace Presentasi\Pengendali;

use Aplikasi\KasusPenggunaan\Notifikasi\AmbilDaftarNotifikasi;
use Aplikasi\KasusPenggunaan\Notifikasi\AmbilNotifikasiBaru;
use Aplikasi\KasusPenggunaan\Notifikasi\AmbilRingkasanNotifikasi;
use Aplikasi\KasusPenggunaan\Notifikasi\TandaiNotifikasiDibaca;
use Aplikasi\KasusPenggunaan\Notifikasi\TandaiSemuaNotifikasiDibaca;
use Aplikasi\KasusPenggunaan\Pengajuan\AmbilStatusPengajuan;
use Domain\Entitas\Notifikasi;
use Domain\NilaiEnum\AksiPengajuan;
use Domain\Pengecualian\AksesDitolak;
use Domain\Pengecualian\DataTidakDitemukan;
use Presentasi\Http\Permintaan;
use Presentasi\Http\Respons;
use Presentasi\Sesi\PenggunaSaatIni;
use Presentasi\Tampilan\FormatTanggal;
use Presentasi\Tampilan\Penampil;
use Presentasi\Tampilan\TahapanStatus;

/**
 * Endpoint JSON untuk JavaScript. Format jawaban seragam:
 * {"berhasil": true, "data": {...}} atau {"berhasil": false, "pesan": "..."}.
 */
final class PengendaliApi
{
    private const JUMLAH_PANEL_NOTIFIKASI = 8;

    public function __construct(
        private readonly PenggunaSaatIni $penggunaSaatIni,
        private readonly AmbilStatusPengajuan $ambilStatusPengajuan,
        private readonly AmbilNotifikasiBaru $ambilNotifikasiBaru,
        private readonly AmbilDaftarNotifikasi $ambilDaftarNotifikasi,
        private readonly AmbilRingkasanNotifikasi $ambilRingkasanNotifikasi,
        private readonly TandaiNotifikasiDibaca $tandaiNotifikasiDibaca,
        private readonly TandaiSemuaNotifikasiDibaca $tandaiSemuaNotifikasiDibaca,
        private readonly PengendaliGalat $pengendaliGalat,
    ) {
    }

    /**
     * Notifikasi yang lebih baru dari penanda ?setelah=N, beserta jumlah belum dibaca (polling 10 detik).
     */
    public function notifikasiBaru(): void
    {
        $idPengguna = $this->idPengguna();
        session_write_close();

        $hasil = $this->ambilNotifikasiBaru->jalankan($idPengguna, (int) Permintaan::kueri('setelah'));
        Respons::json(['berhasil' => true, 'data' => [
            'belumDibaca' => $hasil->belumDibaca,
            'idTerakhir' => $hasil->idTerakhir,
            'notifikasi' => array_map(static fn (Notifikasi $n): array => [
                'id' => $n->ambilId(),
                'judul' => $n->ambilJudul(),
                'pesan' => $n->ambilPesan(),
                'sudahDibaca' => $n->sudahDibaca(),
                'waktu' => FormatTanggal::tanggalWaktu($n->ambilDibuatPada()),
                'alamat' => '/notifikasi/' . $n->ambilId() . '/buka',
            ], $hasil->notifikasi),
        ]]);
    }

    /** Daftar notifikasi terbaru untuk panel lonceng, berupa fragmen HTML dari komponen yang sama dengan halaman. */
    public function notifikasiTerbaru(): void
    {
        $idPengguna = $this->idPengguna();
        session_write_close();

        $hasil = $this->ambilDaftarNotifikasi->jalankan($idPengguna, 1, self::JUMLAH_PANEL_NOTIFIKASI);
        Respons::json(['berhasil' => true, 'data' => [
            'belumDibaca' => $this->ambilRingkasanNotifikasi->jalankan($idPengguna)->belumDibaca,
            'html' => Penampil::komponen('daftar_notifikasi', ['daftar' => $hasil->butir, 'denganTombolBaca' => false]),
        ]]);
    }

    public function bacaNotifikasi(string $id): void
    {
        $idPengguna = $this->idPengguna();
        try {
            $this->tandaiNotifikasiDibaca->jalankan((int) $id, $idPengguna);
        } catch (DataTidakDitemukan) {
            $this->pengendaliGalat->tidakDitemukan();

            return;
        }
        Respons::json(['berhasil' => true, 'data' => [
            'belumDibaca' => $this->ambilRingkasanNotifikasi->jalankan($idPengguna)->belumDibaca,
        ]]);
    }

    public function bacaSemuaNotifikasi(): void
    {
        $jumlah = $this->tandaiSemuaNotifikasiDibaca->jalankan($this->idPengguna());
        Respons::json(['berhasil' => true, 'data' => ['belumDibaca' => 0, 'jumlahDitandai' => $jumlah]]);
    }

    private function idPengguna(): int
    {
        return (int) $this->penggunaSaatIni->ambil()?->ambilId();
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
