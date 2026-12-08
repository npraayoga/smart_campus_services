<?php

declare(strict_types=1);

namespace Infrastruktur\Repositori;

use DateTimeImmutable;
use Domain\Entitas\PengajuanLayanan;
use Domain\Entitas\RelasiPengajuan;
use Domain\NilaiEnum\StatusPengajuan;
use Domain\Repositori\FilterPengajuan;
use Domain\Repositori\RepositoriPengajuan;
use Infrastruktur\BasisData\Koneksi;
use PDO;

final class RepositoriPengajuanMySQL implements RepositoriPengajuan
{
    private const DARI = 'FROM pengajuan_layanan p
        JOIN jenis_layanan j ON j.id = p.jenis_layanan_id
        JOIN pengguna u ON u.id = p.pengaju_id
        LEFT JOIN pengguna d ON d.id = p.dosen_penyetuju_id
        LEFT JOIN pengguna t ON t.id = p.penangan_id';

    private const KOLOM = 'p.id, p.kode_tiket, p.pengaju_id, p.jenis_layanan_id, p.dosen_penyetuju_id, p.penangan_id,
        p.judul, p.deskripsi, p.status, p.catatan_akhir, p.dibuat_pada, p.diperbarui_pada, p.selesai_pada,
        j.nama AS nama_jenis, j.perlu_persetujuan_dosen AS jenis_perlu_persetujuan,
        u.nama_lengkap AS nama_pengaju, d.nama_lengkap AS nama_dosen, t.nama_lengkap AS nama_penangan';

    public function __construct(private readonly Koneksi $koneksi)
    {
    }

    public function simpan(PengajuanLayanan $pengajuan): int
    {
        if ($pengajuan->ambilId() === null) {
            return $this->sisipkan($pengajuan);
        }
        $this->perbarui($pengajuan);

        return (int) $pengajuan->ambilId();
    }

    public function cariBerdasarkanId(int $id): ?PengajuanLayanan
    {
        $pernyataan = $this->koneksi->ambilPdo()->prepare('SELECT ' . self::KOLOM . ' ' . self::DARI . ' WHERE p.id = :id');
        $pernyataan->execute(['id' => $id]);
        $baris = $pernyataan->fetch();

        return $baris === false ? null : $this->ubahMenjadiEntitas($baris);
    }

    public function cari(FilterPengajuan $filter, int $batas, int $geser): array
    {
        [$kondisi, $parameter] = $this->susunKondisi($filter);
        $pernyataan = $this->koneksi->ambilPdo()->prepare(
            'SELECT ' . self::KOLOM . ' ' . self::DARI . " {$kondisi} ORDER BY p.dibuat_pada DESC, p.id DESC LIMIT :batas OFFSET :geser"
        );
        foreach ($parameter as $nama => $nilai) {
            $pernyataan->bindValue($nama, $nilai);
        }
        $pernyataan->bindValue(':batas', $batas, PDO::PARAM_INT);
        $pernyataan->bindValue(':geser', $geser, PDO::PARAM_INT);
        $pernyataan->execute();

        return array_map($this->ubahMenjadiEntitas(...), $pernyataan->fetchAll());
    }

    public function hitung(FilterPengajuan $filter): int
    {
        [$kondisi, $parameter] = $this->susunKondisi($filter);
        $pernyataan = $this->koneksi->ambilPdo()->prepare('SELECT COUNT(*) ' . self::DARI . " {$kondisi}");
        $pernyataan->execute($parameter);

        return (int) $pernyataan->fetchColumn();
    }

    private function sisipkan(PengajuanLayanan $pengajuan): int
    {
        $pdo = $this->koneksi->ambilPdo();
        $pdo->prepare(
            'INSERT INTO pengajuan_layanan (kode_tiket, pengaju_id, jenis_layanan_id, dosen_penyetuju_id, penangan_id, judul, deskripsi, status)
             VALUES (:kode_tiket, :pengaju_id, :jenis_layanan_id, :dosen_penyetuju_id, :penangan_id, :judul, :deskripsi, :status)'
        )->execute($this->ambilNilaiDasar($pengajuan));
        $id = (int) $pdo->lastInsertId();
        $pengajuan->tetapkanId($id);

        return $id;
    }

    private function perbarui(PengajuanLayanan $pengajuan): void
    {
        $this->koneksi->ambilPdo()->prepare(
            'UPDATE pengajuan_layanan SET dosen_penyetuju_id = :dosen_penyetuju_id, penangan_id = :penangan_id,
                    status = :status, catatan_akhir = :catatan_akhir, selesai_pada = :selesai_pada
             WHERE id = :id'
        )->execute([
            'dosen_penyetuju_id' => $pengajuan->ambilDosenPenyetujuId(),
            'penangan_id' => $pengajuan->ambilPenanganId(),
            'status' => $pengajuan->ambilStatus()->value,
            'catatan_akhir' => $pengajuan->ambilCatatanAkhir(),
            'selesai_pada' => $pengajuan->ambilSelesaiPada()?->format('Y-m-d H:i:s'),
            'id' => $pengajuan->ambilId(),
        ]);
    }

    /** @return array<string, string|int|null> */
    private function ambilNilaiDasar(PengajuanLayanan $pengajuan): array
    {
        return [
            'kode_tiket' => $pengajuan->ambilKodeTiket(),
            'pengaju_id' => $pengajuan->ambilPengajuId(),
            'jenis_layanan_id' => $pengajuan->ambilJenisLayananId(),
            'dosen_penyetuju_id' => $pengajuan->ambilDosenPenyetujuId(),
            'penangan_id' => $pengajuan->ambilPenanganId(),
            'judul' => $pengajuan->ambilJudul(),
            'deskripsi' => $pengajuan->ambilDeskripsi(),
            'status' => $pengajuan->ambilStatus()->value,
        ];
    }

    /** @return array{0: string, 1: array<string, string|int>} */
    private function susunKondisi(FilterPengajuan $filter): array
    {
        $kondisi = [];
        $parameter = [];

        if ($filter->pengajuId !== null) {
            $kondisi[] = 'p.pengaju_id = :pengaju_id';
            $parameter['pengaju_id'] = $filter->pengajuId;
        }
        if ($filter->dosenPenyetujuId !== null) {
            $kondisi[] = 'p.dosen_penyetuju_id = :dosen_penyetuju_id';
            $parameter['dosen_penyetuju_id'] = $filter->dosenPenyetujuId;
        }
        if ($filter->status !== null) {
            $kondisi[] = 'p.status = :status';
            $parameter['status'] = $filter->status->value;
        }
        if ($filter->jenisLayananId !== null) {
            $kondisi[] = 'p.jenis_layanan_id = :jenis_layanan_id';
            $parameter['jenis_layanan_id'] = $filter->jenisLayananId;
        }
        if ($filter->kataKunci !== null) {
            $kondisi[] = '(p.kode_tiket LIKE :kunci_tiket OR p.judul LIKE :kunci_judul)';
            $pola = '%' . addcslashes($filter->kataKunci, '%_\\') . '%';
            $parameter['kunci_tiket'] = $pola;
            $parameter['kunci_judul'] = $pola;
        }
        if ($filter->tanggalMulai !== null) {
            $kondisi[] = 'p.dibuat_pada >= :tanggal_mulai';
            $parameter['tanggal_mulai'] = $filter->tanggalMulai . ' 00:00:00';
        }
        if ($filter->tanggalAkhir !== null) {
            $kondisi[] = 'p.dibuat_pada < DATE_ADD(:tanggal_akhir, INTERVAL 1 DAY)';
            $parameter['tanggal_akhir'] = $filter->tanggalAkhir;
        }

        return [$kondisi === [] ? '' : 'WHERE ' . implode(' AND ', $kondisi), $parameter];
    }

    /** @param array<string, mixed> $baris */
    private function ubahMenjadiEntitas(array $baris): PengajuanLayanan
    {
        $pengajuan = new PengajuanLayanan(
            (int) $baris['id'],
            $baris['kode_tiket'],
            (int) $baris['pengaju_id'],
            (int) $baris['jenis_layanan_id'],
            $baris['dosen_penyetuju_id'] !== null ? (int) $baris['dosen_penyetuju_id'] : null,
            $baris['penangan_id'] !== null ? (int) $baris['penangan_id'] : null,
            $baris['judul'],
            $baris['deskripsi'],
            StatusPengajuan::from($baris['status']),
            $baris['catatan_akhir'],
            new DateTimeImmutable($baris['dibuat_pada']),
            new DateTimeImmutable($baris['diperbarui_pada']),
            $baris['selesai_pada'] !== null ? new DateTimeImmutable($baris['selesai_pada']) : null,
        );
        $pengajuan->sertakanRelasi(new RelasiPengajuan(
            $baris['nama_jenis'],
            (bool) $baris['jenis_perlu_persetujuan'],
            $baris['nama_pengaju'],
            $baris['nama_dosen'],
            $baris['nama_penangan'],
        ));

        return $pengajuan;
    }
}
