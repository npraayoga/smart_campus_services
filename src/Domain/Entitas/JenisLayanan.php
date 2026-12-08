<?php

declare(strict_types=1);

namespace Domain\Entitas;

use Domain\NilaiEnum\KategoriLayanan;

final class JenisLayanan
{
    public function __construct(
        private ?int $id,
        private string $nama,
        private KategoriLayanan $kategori,
        private ?string $deskripsi,
        private bool $perluPersetujuanDosen,
        private bool $aktif,
    ) {
    }

    public function ambilId(): ?int { return $this->id; }
    public function ambilNama(): string { return $this->nama; }
    public function ambilKategori(): KategoriLayanan { return $this->kategori; }
    public function ambilDeskripsi(): ?string { return $this->deskripsi; }
    public function perluPersetujuanDosen(): bool { return $this->perluPersetujuanDosen; }
    public function apakahAktif(): bool { return $this->aktif; }

    public function tetapkanId(int $id): void
    {
        $this->id = $id;
    }

    public function ubah(string $nama, KategoriLayanan $kategori, ?string $deskripsi, bool $perluPersetujuanDosen, bool $aktif): void
    {
        $this->nama = $nama;
        $this->kategori = $kategori;
        $this->deskripsi = $deskripsi;
        $this->perluPersetujuanDosen = $perluPersetujuanDosen;
        $this->aktif = $aktif;
    }
}
