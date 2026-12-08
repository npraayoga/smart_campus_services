<?php

declare(strict_types=1);

namespace Domain\Repositori;

use Domain\Entitas\PengajuanLayanan;

interface RepositoriPengajuan
{
    /** Menyimpan pengajuan baru (id kosong) atau memperbarui yang ada. Mengembalikan id. */
    public function simpan(PengajuanLayanan $pengajuan): int;

    /** Hasil sudah menyertakan nama relasi (jenis layanan, pengaju, dosen, penangan). */
    public function cariBerdasarkanId(int $id): ?PengajuanLayanan;

    /** @return list<PengajuanLayanan> terbaru lebih dulu */
    public function cari(FilterPengajuan $filter, int $batas, int $geser): array;

    public function hitung(FilterPengajuan $filter): int;
}
