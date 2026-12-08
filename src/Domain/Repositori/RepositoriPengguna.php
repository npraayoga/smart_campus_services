<?php

declare(strict_types=1);

namespace Domain\Repositori;

use Domain\Entitas\Pengguna;
use Domain\NilaiEnum\PeranPengguna;

interface RepositoriPengguna
{
    public function cariBerdasarkanId(int $id): ?Pengguna;

    public function cariBerdasarkanEmail(string $email): ?Pengguna;

    public function emailSudahDipakai(string $email, ?int $kecualiId = null): bool;

    public function nomorIndukSudahDipakai(string $nomorInduk, ?int $kecualiId = null): bool;

    /** Menyimpan pengguna baru (id kosong) atau memperbarui yang ada. Mengembalikan id. */
    public function simpan(Pengguna $pengguna): int;

    /** @return list<Pengguna> */
    public function cari(?string $kataKunci, ?PeranPengguna $peran, int $batas, int $geser): array;

    public function hitung(?string $kataKunci, ?PeranPengguna $peran): int;

    /** @return list<Pengguna> diurutkan menurut nama */
    public function ambilBerdasarkanPeran(PeranPengguna $peran, bool $hanyaAktif): array;
}
