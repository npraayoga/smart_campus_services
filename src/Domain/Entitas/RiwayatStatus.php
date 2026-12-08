<?php

declare(strict_types=1);

namespace Domain\Entitas;

use DateTimeImmutable;
use Domain\NilaiEnum\StatusPengajuan;

final class RiwayatStatus
{
    public function __construct(
        private ?int $id,
        private int $pengajuanId,
        private int $diubahOleh,
        private ?StatusPengajuan $statusLama,
        private StatusPengajuan $statusBaru,
        private ?string $catatan,
        private ?DateTimeImmutable $dibuatPada = null,
        private ?string $namaPengubah = null,
    ) {
    }

    public function ambilId(): ?int { return $this->id; }
    public function ambilPengajuanId(): int { return $this->pengajuanId; }
    public function ambilDiubahOleh(): int { return $this->diubahOleh; }
    public function ambilStatusLama(): ?StatusPengajuan { return $this->statusLama; }
    public function ambilStatusBaru(): StatusPengajuan { return $this->statusBaru; }
    public function ambilCatatan(): ?string { return $this->catatan; }
    public function ambilDibuatPada(): ?DateTimeImmutable { return $this->dibuatPada; }
    public function ambilNamaPengubah(): ?string { return $this->namaPengubah; }

    public function tetapkanPengajuanId(int $pengajuanId): void
    {
        $this->pengajuanId = $pengajuanId;
    }
}
