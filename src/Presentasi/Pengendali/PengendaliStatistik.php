<?php

declare(strict_types=1);

namespace Presentasi\Pengendali;

use Presentasi\Http\Respons;
use Presentasi\Sesi\PenyediaStatistikDashboard;
use Presentasi\Tampilan\FormatTanggal;
use Presentasi\Tampilan\Penampil;

/** API JSON statistik dashboard untuk grafik dan pembaruan tanpa memuat ulang halaman. */
final class PengendaliStatistik
{
    public function __construct(private readonly PenyediaStatistikDashboard $penyediaStatistik)
    {
    }

    public function tampilkan(): void
    {
        $statistik = $this->penyediaStatistik->ambil();
        session_write_close();

        $data = [
            'total' => $statistik->total,
            'perStatus' => $statistik->perStatus,
            'menungguPersetujuan' => $statistik->menungguPersetujuan,
            'htmlTerbaru' => Penampil::komponen('terbaru_dashboard', ['statistik' => $statistik]),
        ];
        if ($statistik->untukAdmin) {
            $data['rataRataHari'] = $statistik->rataRataHariPenyelesaian;
            $data['perJenisLayanan'] = $statistik->perJenisLayanan;
            $data['tren'] = array_map(
                static fn (string $bulan, int $jumlah): array => ['bulan' => $bulan, 'label' => FormatTanggal::bulan($bulan), 'jumlah' => $jumlah],
                array_keys($statistik->trenBulanan ?? []),
                array_values($statistik->trenBulanan ?? []),
            );
        }

        Respons::json(['berhasil' => true, 'data' => $data]);
    }
}
