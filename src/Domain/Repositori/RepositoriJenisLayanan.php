<?php

declare(strict_types=1);

namespace Domain\Repositori;

use Domain\Entitas\JenisLayanan;

interface RepositoriJenisLayanan
{
    public function cariBerdasarkanId(int $id): ?JenisLayanan;

    /** @return list<JenisLayanan> diurutkan menurut kategori lalu nama */
    public function ambilSemua(bool $hanyaAktif): array;

    /** Menyimpan jenis baru (id kosong) atau memperbarui yang ada. Mengembalikan id. */
    public function simpan(JenisLayanan $jenisLayanan): int;
}
