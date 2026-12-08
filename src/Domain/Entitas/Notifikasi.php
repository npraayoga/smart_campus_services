<?php

declare(strict_types=1);

namespace Domain\Entitas;

use DateTimeImmutable;

final class Notifikasi
{
    public function __construct(
        private ?int $id,
        private int $penggunaId,
        private ?int $pengajuanId,
        private string $judul,
        private string $pesan,
        private bool $sudahDibaca,
        private ?DateTimeImmutable $dibuatPada = null,
    ) {
    }

    public function ambilId(): ?int { return $this->id; }
    public function ambilPenggunaId(): int { return $this->penggunaId; }
    public function ambilPengajuanId(): ?int { return $this->pengajuanId; }
    public function ambilJudul(): string { return $this->judul; }
    public function ambilPesan(): string { return $this->pesan; }
    public function sudahDibaca(): bool { return $this->sudahDibaca; }
    public function ambilDibuatPada(): ?DateTimeImmutable { return $this->dibuatPada; }

    public function tandaiDibaca(): void
    {
        $this->sudahDibaca = true;
    }
}
