<?php

declare(strict_types=1);

namespace Infrastruktur\Repositori;

use DateTimeImmutable;
use Domain\Entitas\RiwayatStatus;
use Domain\NilaiEnum\StatusPengajuan;
use Domain\Repositori\RepositoriRiwayatStatus;
use Infrastruktur\BasisData\Koneksi;

final class RepositoriRiwayatStatusMySQL implements RepositoriRiwayatStatus
{
    public function __construct(private readonly Koneksi $koneksi)
    {
    }

    public function simpan(RiwayatStatus $riwayat): int
    {
        $pdo = $this->koneksi->ambilPdo();
        $pdo->prepare(
            'INSERT INTO riwayat_status (pengajuan_id, diubah_oleh, status_lama, status_baru, catatan)
             VALUES (:pengajuan_id, :diubah_oleh, :status_lama, :status_baru, :catatan)'
        )->execute([
            'pengajuan_id' => $riwayat->ambilPengajuanId(),
            'diubah_oleh' => $riwayat->ambilDiubahOleh(),
            'status_lama' => $riwayat->ambilStatusLama()?->value,
            'status_baru' => $riwayat->ambilStatusBaru()->value,
            'catatan' => $riwayat->ambilCatatan(),
        ]);

        return (int) $pdo->lastInsertId();
    }

    public function ambilIdTerakhir(int $pengajuanId): int
    {
        $pernyataan = $this->koneksi->ambilPdo()->prepare('SELECT COALESCE(MAX(id), 0) FROM riwayat_status WHERE pengajuan_id = :pengajuan_id');
        $pernyataan->execute(['pengajuan_id' => $pengajuanId]);

        return (int) $pernyataan->fetchColumn();
    }

    public function ambilBerdasarkanPengajuan(int $pengajuanId): array
    {
        $pernyataan = $this->koneksi->ambilPdo()->prepare(
            'SELECT r.id, r.pengajuan_id, r.diubah_oleh, r.status_lama, r.status_baru, r.catatan, r.dibuat_pada,
                    u.nama_lengkap AS nama_pengubah
             FROM riwayat_status r JOIN pengguna u ON u.id = r.diubah_oleh
             WHERE r.pengajuan_id = :pengajuan_id
             ORDER BY r.id DESC'
        );
        $pernyataan->execute(['pengajuan_id' => $pengajuanId]);

        return array_map(
            static fn (array $baris): RiwayatStatus => new RiwayatStatus(
                (int) $baris['id'],
                (int) $baris['pengajuan_id'],
                (int) $baris['diubah_oleh'],
                $baris['status_lama'] !== null ? StatusPengajuan::from($baris['status_lama']) : null,
                StatusPengajuan::from($baris['status_baru']),
                $baris['catatan'],
                new DateTimeImmutable($baris['dibuat_pada']),
                $baris['nama_pengubah'],
            ),
            $pernyataan->fetchAll(),
        );
    }
}
