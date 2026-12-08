<?php

declare(strict_types=1);

namespace Infrastruktur\Repositori;

use Domain\Entitas\JenisLayanan;
use Domain\NilaiEnum\KategoriLayanan;
use Domain\Repositori\RepositoriJenisLayanan;
use Infrastruktur\BasisData\Koneksi;

final class RepositoriJenisLayananMySQL implements RepositoriJenisLayanan
{
    private const KOLOM = 'id, nama, kategori, deskripsi, perlu_persetujuan_dosen, aktif';

    public function __construct(private readonly Koneksi $koneksi)
    {
    }

    public function cariBerdasarkanId(int $id): ?JenisLayanan
    {
        $pernyataan = $this->koneksi->ambilPdo()->prepare('SELECT ' . self::KOLOM . ' FROM jenis_layanan WHERE id = :id');
        $pernyataan->execute(['id' => $id]);
        $baris = $pernyataan->fetch();

        return $baris === false ? null : $this->ubahMenjadiEntitas($baris);
    }

    public function ambilSemua(bool $hanyaAktif): array
    {
        $sql = 'SELECT ' . self::KOLOM . ' FROM jenis_layanan'
            . ($hanyaAktif ? ' WHERE aktif = 1' : '')
            . ' ORDER BY kategori ASC, nama ASC';

        return array_map($this->ubahMenjadiEntitas(...), $this->koneksi->ambilPdo()->query($sql)->fetchAll());
    }

    public function simpan(JenisLayanan $jenisLayanan): int
    {
        $nilai = [
            'nama' => $jenisLayanan->ambilNama(),
            'kategori' => $jenisLayanan->ambilKategori()->value,
            'deskripsi' => $jenisLayanan->ambilDeskripsi(),
            'perlu_persetujuan_dosen' => $jenisLayanan->perluPersetujuanDosen() ? 1 : 0,
            'aktif' => $jenisLayanan->apakahAktif() ? 1 : 0,
        ];
        $pdo = $this->koneksi->ambilPdo();

        if ($jenisLayanan->ambilId() === null) {
            $pdo->prepare(
                'INSERT INTO jenis_layanan (nama, kategori, deskripsi, perlu_persetujuan_dosen, aktif)
                 VALUES (:nama, :kategori, :deskripsi, :perlu_persetujuan_dosen, :aktif)'
            )->execute($nilai);
            $jenisLayanan->tetapkanId((int) $pdo->lastInsertId());

            return (int) $jenisLayanan->ambilId();
        }

        $pdo->prepare(
            'UPDATE jenis_layanan SET nama = :nama, kategori = :kategori, deskripsi = :deskripsi,
                    perlu_persetujuan_dosen = :perlu_persetujuan_dosen, aktif = :aktif
             WHERE id = :id'
        )->execute($nilai + ['id' => $jenisLayanan->ambilId()]);

        return (int) $jenisLayanan->ambilId();
    }

    /** @param array<string, mixed> $baris */
    private function ubahMenjadiEntitas(array $baris): JenisLayanan
    {
        return new JenisLayanan(
            (int) $baris['id'],
            $baris['nama'],
            KategoriLayanan::from($baris['kategori']),
            $baris['deskripsi'],
            (bool) $baris['perlu_persetujuan_dosen'],
            (bool) $baris['aktif'],
        );
    }
}
