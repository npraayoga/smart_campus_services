<?php

declare(strict_types=1);

namespace Domain\Repositori;

use Domain\Entitas\Notifikasi;

interface RepositoriNotifikasi
{
    /** Menyimpan notifikasi baru (id kosong) atau memperbarui status dibacanya. Mengembalikan id. */
    public function simpan(Notifikasi $notifikasi): int;

    public function cariBerdasarkanId(int $id): ?Notifikasi;

    /** @return list<Notifikasi> milik pengguna dengan id lebih besar dari penanda, urut naik, dibatasi */
    public function ambilBaru(int $penggunaId, int $setelahId, int $batas): array;

    /** @return list<Notifikasi> terbaru lebih dulu */
    public function cari(int $penggunaId, int $batas, int $geser): array;

    public function hitung(int $penggunaId): int;

    public function hitungBelumDibaca(int $penggunaId): int;

    /** Id notifikasi terbesar milik pengguna (0 bila belum ada). */
    public function ambilIdTerakhir(int $penggunaId): int;

    /** Mengembalikan jumlah notifikasi yang berubah menjadi sudah dibaca. */
    public function tandaiSemuaDibaca(int $penggunaId): int;
}
