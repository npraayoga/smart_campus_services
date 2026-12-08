<?php

declare(strict_types=1);

namespace Infrastruktur\Repositori;

use DateTimeImmutable;
use Domain\Entitas\Notifikasi;
use Domain\Repositori\RepositoriNotifikasi;
use Infrastruktur\BasisData\Koneksi;
use PDO;

final class RepositoriNotifikasiMySQL implements RepositoriNotifikasi
{
    private const KOLOM = 'id, pengguna_id, pengajuan_id, judul, pesan, sudah_dibaca, dibuat_pada';

    public function __construct(private readonly Koneksi $koneksi)
    {
    }

    public function simpan(Notifikasi $notifikasi): int
    {
        $pdo = $this->koneksi->ambilPdo();
        if ($notifikasi->ambilId() !== null) {
            $pdo->prepare('UPDATE notifikasi SET sudah_dibaca = :sudah_dibaca WHERE id = :id')
                ->execute(['sudah_dibaca' => $notifikasi->sudahDibaca() ? 1 : 0, 'id' => $notifikasi->ambilId()]);

            return (int) $notifikasi->ambilId();
        }

        $pdo->prepare(
            'INSERT INTO notifikasi (pengguna_id, pengajuan_id, judul, pesan, sudah_dibaca)
             VALUES (:pengguna_id, :pengajuan_id, :judul, :pesan, :sudah_dibaca)'
        )->execute([
            'pengguna_id' => $notifikasi->ambilPenggunaId(),
            'pengajuan_id' => $notifikasi->ambilPengajuanId(),
            'judul' => $notifikasi->ambilJudul(),
            'pesan' => $notifikasi->ambilPesan(),
            'sudah_dibaca' => $notifikasi->sudahDibaca() ? 1 : 0,
        ]);

        return (int) $pdo->lastInsertId();
    }

    public function cariBerdasarkanId(int $id): ?Notifikasi
    {
        $pernyataan = $this->koneksi->ambilPdo()->prepare('SELECT ' . self::KOLOM . ' FROM notifikasi WHERE id = :id');
        $pernyataan->execute(['id' => $id]);
        $baris = $pernyataan->fetch();

        return $baris === false ? null : $this->ubahMenjadiEntitas($baris);
    }

    public function ambilBaru(int $penggunaId, int $setelahId, int $batas): array
    {
        $pernyataan = $this->koneksi->ambilPdo()->prepare(
            'SELECT ' . self::KOLOM . ' FROM notifikasi WHERE pengguna_id = :pengguna_id AND id > :setelah ORDER BY id ASC LIMIT :batas'
        );
        $pernyataan->bindValue(':pengguna_id', $penggunaId, PDO::PARAM_INT);
        $pernyataan->bindValue(':setelah', $setelahId, PDO::PARAM_INT);
        $pernyataan->bindValue(':batas', $batas, PDO::PARAM_INT);
        $pernyataan->execute();

        return array_map($this->ubahMenjadiEntitas(...), $pernyataan->fetchAll());
    }

    public function cari(int $penggunaId, int $batas, int $geser): array
    {
        $pernyataan = $this->koneksi->ambilPdo()->prepare(
            'SELECT ' . self::KOLOM . ' FROM notifikasi WHERE pengguna_id = :pengguna_id ORDER BY id DESC LIMIT :batas OFFSET :geser'
        );
        $pernyataan->bindValue(':pengguna_id', $penggunaId, PDO::PARAM_INT);
        $pernyataan->bindValue(':batas', $batas, PDO::PARAM_INT);
        $pernyataan->bindValue(':geser', $geser, PDO::PARAM_INT);
        $pernyataan->execute();

        return array_map($this->ubahMenjadiEntitas(...), $pernyataan->fetchAll());
    }

    public function hitung(int $penggunaId): int
    {
        return $this->hitungSatu('SELECT COUNT(*) FROM notifikasi WHERE pengguna_id = :pengguna_id', $penggunaId);
    }

    public function hitungBelumDibaca(int $penggunaId): int
    {
        return $this->hitungSatu('SELECT COUNT(*) FROM notifikasi WHERE pengguna_id = :pengguna_id AND sudah_dibaca = 0', $penggunaId);
    }

    public function ambilIdTerakhir(int $penggunaId): int
    {
        return $this->hitungSatu('SELECT COALESCE(MAX(id), 0) FROM notifikasi WHERE pengguna_id = :pengguna_id', $penggunaId);
    }

    public function tandaiSemuaDibaca(int $penggunaId): int
    {
        $pernyataan = $this->koneksi->ambilPdo()->prepare(
            'UPDATE notifikasi SET sudah_dibaca = 1 WHERE pengguna_id = :pengguna_id AND sudah_dibaca = 0'
        );
        $pernyataan->execute(['pengguna_id' => $penggunaId]);

        return $pernyataan->rowCount();
    }

    private function hitungSatu(string $sql, int $penggunaId): int
    {
        $pernyataan = $this->koneksi->ambilPdo()->prepare($sql);
        $pernyataan->execute(['pengguna_id' => $penggunaId]);

        return (int) $pernyataan->fetchColumn();
    }

    /** @param array<string, mixed> $baris */
    private function ubahMenjadiEntitas(array $baris): Notifikasi
    {
        return new Notifikasi(
            (int) $baris['id'],
            (int) $baris['pengguna_id'],
            $baris['pengajuan_id'] !== null ? (int) $baris['pengajuan_id'] : null,
            $baris['judul'],
            $baris['pesan'],
            (bool) $baris['sudah_dibaca'],
            new DateTimeImmutable($baris['dibuat_pada']),
        );
    }
}
