<?php

declare(strict_types=1);

namespace Infrastruktur\Repositori;

use Domain\Entitas\Lampiran;
use Domain\Repositori\RepositoriLampiran;
use Infrastruktur\BasisData\Koneksi;

final class RepositoriLampiranMySQL implements RepositoriLampiran
{
    private const KOLOM = 'id, pengajuan_id, nama_berkas, jalur_berkas, ukuran, tipe_mime';

    public function __construct(private readonly Koneksi $koneksi)
    {
    }

    public function simpan(Lampiran $lampiran): int
    {
        $pdo = $this->koneksi->ambilPdo();
        $pdo->prepare(
            'INSERT INTO lampiran (pengajuan_id, nama_berkas, jalur_berkas, ukuran, tipe_mime)
             VALUES (:pengajuan_id, :nama_berkas, :jalur_berkas, :ukuran, :tipe_mime)'
        )->execute([
            'pengajuan_id' => $lampiran->ambilPengajuanId(),
            'nama_berkas' => $lampiran->ambilNamaBerkas(),
            'jalur_berkas' => $lampiran->ambilJalurBerkas(),
            'ukuran' => $lampiran->ambilUkuran(),
            'tipe_mime' => $lampiran->ambilTipeMime(),
        ]);

        return (int) $pdo->lastInsertId();
    }

    public function cariBerdasarkanId(int $id): ?Lampiran
    {
        $pernyataan = $this->koneksi->ambilPdo()->prepare('SELECT ' . self::KOLOM . ' FROM lampiran WHERE id = :id');
        $pernyataan->execute(['id' => $id]);
        $baris = $pernyataan->fetch();

        return $baris === false ? null : $this->ubahMenjadiEntitas($baris);
    }

    public function ambilBerdasarkanPengajuan(int $pengajuanId): array
    {
        $pernyataan = $this->koneksi->ambilPdo()->prepare('SELECT ' . self::KOLOM . ' FROM lampiran WHERE pengajuan_id = :pengajuan_id ORDER BY id ASC');
        $pernyataan->execute(['pengajuan_id' => $pengajuanId]);

        return array_map($this->ubahMenjadiEntitas(...), $pernyataan->fetchAll());
    }

    /** @param array<string, mixed> $baris */
    private function ubahMenjadiEntitas(array $baris): Lampiran
    {
        return new Lampiran(
            (int) $baris['id'],
            (int) $baris['pengajuan_id'],
            $baris['nama_berkas'],
            $baris['jalur_berkas'],
            (int) $baris['ukuran'],
            $baris['tipe_mime'],
        );
    }
}
