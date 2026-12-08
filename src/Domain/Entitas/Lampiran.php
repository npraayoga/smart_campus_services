<?php

declare(strict_types=1);

namespace Domain\Entitas;

final class Lampiran
{
    public function __construct(
        private ?int $id,
        private int $pengajuanId,
        private string $namaBerkas,
        private string $jalurBerkas,
        private int $ukuran,
        private string $tipeMime,
    ) {
    }

    public function ambilId(): ?int { return $this->id; }
    public function ambilPengajuanId(): int { return $this->pengajuanId; }
    public function ambilNamaBerkas(): string { return $this->namaBerkas; }
    public function ambilJalurBerkas(): string { return $this->jalurBerkas; }
    public function ambilUkuran(): int { return $this->ukuran; }
    public function ambilTipeMime(): string { return $this->tipeMime; }
}
