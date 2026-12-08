<?php

declare(strict_types=1);

namespace Infrastruktur\Repositori;

use DateTimeImmutable;
use Domain\NilaiEnum\StatusPengajuan;
use Domain\Repositori\RepositoriStatistik;
use Infrastruktur\BasisData\Koneksi;
use PDO;

final class RepositoriStatistikMySQL implements RepositoriStatistik
{
    public function __construct(private readonly Koneksi $koneksi)
    {
    }

    public function hitungPerStatus(?int $pengajuId): array
    {
        $hasil = [];
        foreach (StatusPengajuan::cases() as $status) {
            $hasil[$status->value] = 0;
        }

        $sql = 'SELECT status, COUNT(*) AS jumlah FROM pengajuan_layanan'
            . ($pengajuId !== null ? ' WHERE pengaju_id = :pengaju_id' : '')
            . ' GROUP BY status';
        $pernyataan = $this->koneksi->ambilPdo()->prepare($sql);
        $pernyataan->execute($pengajuId !== null ? ['pengaju_id' => $pengajuId] : []);
        foreach ($pernyataan->fetchAll() as $baris) {
            $hasil[$baris['status']] = (int) $baris['jumlah'];
        }

        return $hasil;
    }

    public function hitungMenungguPersetujuan(int $dosenId): int
    {
        $pernyataan = $this->koneksi->ambilPdo()->prepare(
            'SELECT COUNT(*) FROM pengajuan_layanan WHERE dosen_penyetuju_id = :dosen_id AND status = :status'
        );
        $pernyataan->execute(['dosen_id' => $dosenId, 'status' => StatusPengajuan::MENUNGGU_PERSETUJUAN->value]);

        return (int) $pernyataan->fetchColumn();
    }

    public function hitungPerJenisLayanan(): array
    {
        $pernyataan = $this->koneksi->ambilPdo()->query(
            'SELECT j.nama, COUNT(p.id) AS jumlah
             FROM jenis_layanan j
             LEFT JOIN pengajuan_layanan p ON p.jenis_layanan_id = j.id
             GROUP BY j.id, j.nama, j.aktif
             HAVING j.aktif = 1 OR COUNT(p.id) > 0
             ORDER BY jumlah DESC, j.nama ASC'
        );

        return array_map(
            static fn (array $baris): array => ['nama' => $baris['nama'], 'jumlah' => (int) $baris['jumlah']],
            $pernyataan->fetchAll(PDO::FETCH_ASSOC),
        );
    }

    public function hitungPerBulan(DateTimeImmutable $mulai): array
    {
        $pernyataan = $this->koneksi->ambilPdo()->prepare(
            "SELECT DATE_FORMAT(dibuat_pada, '%Y-%m') AS bulan, COUNT(*) AS jumlah
             FROM pengajuan_layanan WHERE dibuat_pada >= :mulai GROUP BY bulan"
        );
        $pernyataan->execute(['mulai' => $mulai->format('Y-m-d H:i:s')]);

        $hasil = [];
        foreach ($pernyataan->fetchAll() as $baris) {
            $hasil[$baris['bulan']] = (int) $baris['jumlah'];
        }

        return $hasil;
    }

    public function hitungRataRataHariPenyelesaian(): ?float
    {
        $nilai = $this->koneksi->ambilPdo()->query(
            "SELECT AVG(TIMESTAMPDIFF(SECOND, dibuat_pada, selesai_pada)) / 86400
             FROM pengajuan_layanan WHERE status = 'selesai' AND selesai_pada IS NOT NULL"
        )->fetchColumn();

        return $nilai === null || $nilai === false ? null : round((float) $nilai, 1);
    }
}
