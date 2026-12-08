<?php

declare(strict_types=1);

namespace Infrastruktur\Repositori;

use DateTimeImmutable;
use Domain\Entitas\Pengguna;
use Domain\NilaiEnum\PeranPengguna;
use Domain\Repositori\RepositoriPengguna;
use Infrastruktur\BasisData\Koneksi;
use PDO;

final class RepositoriPenggunaMySQL implements RepositoriPengguna
{
    private const KOLOM = 'id, nama_lengkap, email, kata_sandi_hash, peran, nomor_induk, program_studi, no_telepon, aktif, dibuat_pada';

    public function __construct(private readonly Koneksi $koneksi)
    {
    }

    public function cariBerdasarkanId(int $id): ?Pengguna
    {
        return $this->cariSatu('id = :nilai', $id);
    }

    public function cariBerdasarkanEmail(string $email): ?Pengguna
    {
        return $this->cariSatu('email = :nilai', $email);
    }

    public function emailSudahDipakai(string $email, ?int $kecualiId = null): bool
    {
        return $this->kolomSudahDipakai('email', $email, $kecualiId);
    }

    public function nomorIndukSudahDipakai(string $nomorInduk, ?int $kecualiId = null): bool
    {
        return $this->kolomSudahDipakai('nomor_induk', $nomorInduk, $kecualiId);
    }

    public function simpan(Pengguna $pengguna): int
    {
        if ($pengguna->ambilId() === null) {
            return $this->sisipkan($pengguna);
        }
        $this->perbarui($pengguna);

        return (int) $pengguna->ambilId();
    }

    public function cari(?string $kataKunci, ?PeranPengguna $peran, int $batas, int $geser): array
    {
        [$kondisi, $parameter] = $this->susunKondisi($kataKunci, $peran);
        $sql = 'SELECT ' . self::KOLOM . " FROM pengguna {$kondisi} ORDER BY nama_lengkap ASC LIMIT :batas OFFSET :geser";
        $pernyataan = $this->pdo()->prepare($sql);
        foreach ($parameter as $nama => $nilai) {
            $pernyataan->bindValue($nama, $nilai);
        }
        $pernyataan->bindValue(':batas', $batas, PDO::PARAM_INT);
        $pernyataan->bindValue(':geser', $geser, PDO::PARAM_INT);
        $pernyataan->execute();

        return array_map($this->ubahMenjadiEntitas(...), $pernyataan->fetchAll());
    }

    public function hitung(?string $kataKunci, ?PeranPengguna $peran): int
    {
        [$kondisi, $parameter] = $this->susunKondisi($kataKunci, $peran);
        $pernyataan = $this->pdo()->prepare("SELECT COUNT(*) FROM pengguna {$kondisi}");
        $pernyataan->execute($parameter);

        return (int) $pernyataan->fetchColumn();
    }

    public function ambilBerdasarkanPeran(PeranPengguna $peran, bool $hanyaAktif): array
    {
        $pernyataan = $this->pdo()->prepare(
            'SELECT ' . self::KOLOM . ' FROM pengguna WHERE peran = :peran'
            . ($hanyaAktif ? ' AND aktif = 1' : '') . ' ORDER BY nama_lengkap ASC'
        );
        $pernyataan->execute(['peran' => $peran->value]);

        return array_map($this->ubahMenjadiEntitas(...), $pernyataan->fetchAll());
    }

    private function pdo(): PDO
    {
        return $this->koneksi->ambilPdo();
    }

    private function cariSatu(string $kondisi, int|string $nilai): ?Pengguna
    {
        $pernyataan = $this->pdo()->prepare('SELECT ' . self::KOLOM . " FROM pengguna WHERE {$kondisi} LIMIT 1");
        $pernyataan->execute(['nilai' => $nilai]);
        $baris = $pernyataan->fetch();

        return $baris === false ? null : $this->ubahMenjadiEntitas($baris);
    }

    private function kolomSudahDipakai(string $kolom, string $nilai, ?int $kecualiId): bool
    {
        $pernyataan = $this->pdo()->prepare("SELECT COUNT(*) FROM pengguna WHERE {$kolom} = :nilai AND id <> :kecuali");
        $pernyataan->execute(['nilai' => $nilai, 'kecuali' => $kecualiId ?? 0]);

        return (int) $pernyataan->fetchColumn() > 0;
    }

    private function sisipkan(Pengguna $pengguna): int
    {
        $pernyataan = $this->pdo()->prepare(
            'INSERT INTO pengguna (nama_lengkap, email, kata_sandi_hash, peran, nomor_induk, program_studi, no_telepon, aktif)
             VALUES (:nama_lengkap, :email, :kata_sandi_hash, :peran, :nomor_induk, :program_studi, :no_telepon, :aktif)'
        );
        $pernyataan->execute($this->ambilNilai($pengguna));
        $id = (int) $this->pdo()->lastInsertId();
        $pengguna->tetapkanId($id);

        return $id;
    }

    private function perbarui(Pengguna $pengguna): void
    {
        $pernyataan = $this->pdo()->prepare(
            'UPDATE pengguna SET nama_lengkap = :nama_lengkap, email = :email, kata_sandi_hash = :kata_sandi_hash,
                    peran = :peran, nomor_induk = :nomor_induk, program_studi = :program_studi,
                    no_telepon = :no_telepon, aktif = :aktif
             WHERE id = :id'
        );
        $pernyataan->execute($this->ambilNilai($pengguna) + ['id' => $pengguna->ambilId()]);
    }

    /** @return array<string, string|int|null> */
    private function ambilNilai(Pengguna $pengguna): array
    {
        return [
            'nama_lengkap' => $pengguna->ambilNamaLengkap(),
            'email' => $pengguna->ambilEmail(),
            'kata_sandi_hash' => $pengguna->ambilKataSandiHash(),
            'peran' => $pengguna->ambilPeran()->value,
            'nomor_induk' => $pengguna->ambilNomorInduk(),
            'program_studi' => $pengguna->ambilProgramStudi(),
            'no_telepon' => $pengguna->ambilNoTelepon(),
            'aktif' => $pengguna->apakahAktif() ? 1 : 0,
        ];
    }

    /** @return array{0: string, 1: array<string, string>} */
    private function susunKondisi(?string $kataKunci, ?PeranPengguna $peran): array
    {
        $kondisi = [];
        $parameter = [];
        if ($kataKunci !== null) {
            $kondisi[] = '(nama_lengkap LIKE :kunci_nama OR email LIKE :kunci_email OR nomor_induk LIKE :kunci_nomor)';
            $pola = '%' . addcslashes($kataKunci, '%_\\') . '%';
            $parameter += ['kunci_nama' => $pola, 'kunci_email' => $pola, 'kunci_nomor' => $pola];
        }
        if ($peran !== null) {
            $kondisi[] = 'peran = :peran';
            $parameter['peran'] = $peran->value;
        }

        return [$kondisi === [] ? '' : 'WHERE ' . implode(' AND ', $kondisi), $parameter];
    }

    /** @param array<string, mixed> $baris */
    private function ubahMenjadiEntitas(array $baris): Pengguna
    {
        return new Pengguna(
            (int) $baris['id'],
            $baris['nama_lengkap'],
            $baris['email'],
            $baris['kata_sandi_hash'],
            PeranPengguna::from($baris['peran']),
            $baris['nomor_induk'],
            $baris['program_studi'],
            $baris['no_telepon'],
            (bool) $baris['aktif'],
            new DateTimeImmutable($baris['dibuat_pada']),
        );
    }
}
