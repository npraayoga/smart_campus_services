<?php

declare(strict_types=1);

namespace Domain\Entitas;

use DateTimeImmutable;
use Domain\NilaiEnum\PeranPengguna;

final class Pengguna
{
    public function __construct(
        private ?int $id,
        private string $namaLengkap,
        private string $email,
        private string $kataSandiHash,
        private PeranPengguna $peran,
        private ?string $nomorInduk,
        private ?string $programStudi,
        private ?string $noTelepon,
        private bool $aktif,
        private ?DateTimeImmutable $dibuatPada = null,
    ) {
    }

    public function ambilId(): ?int { return $this->id; }
    public function ambilNamaLengkap(): string { return $this->namaLengkap; }
    public function ambilEmail(): string { return $this->email; }
    public function ambilKataSandiHash(): string { return $this->kataSandiHash; }
    public function ambilPeran(): PeranPengguna { return $this->peran; }
    public function ambilNomorInduk(): ?string { return $this->nomorInduk; }
    public function ambilProgramStudi(): ?string { return $this->programStudi; }
    public function ambilNoTelepon(): ?string { return $this->noTelepon; }
    public function ambilDibuatPada(): ?DateTimeImmutable { return $this->dibuatPada; }
    public function apakahAktif(): bool { return $this->aktif; }

    public function apakahAdmin(): bool { return $this->peran === PeranPengguna::ADMIN; }
    public function apakahDosen(): bool { return $this->peran === PeranPengguna::DOSEN; }
    public function apakahMahasiswa(): bool { return $this->peran === PeranPengguna::MAHASISWA; }

    public function bolehMengajukanLayanan(): bool
    {
        return !$this->apakahAdmin();
    }

    public function tetapkanId(int $id): void
    {
        $this->id = $id;
    }

    public function ubahProfil(string $namaLengkap, ?string $programStudi, ?string $noTelepon): void
    {
        $this->namaLengkap = $namaLengkap;
        $this->programStudi = $programStudi;
        $this->noTelepon = $noTelepon;
    }

    public function ubahDataOlehAdmin(
        string $namaLengkap,
        string $email,
        PeranPengguna $peran,
        ?string $nomorInduk,
        ?string $programStudi,
        ?string $noTelepon,
    ): void {
        $this->email = $email;
        $this->peran = $peran;
        $this->nomorInduk = $nomorInduk;
        $this->ubahProfil($namaLengkap, $programStudi, $noTelepon);
    }

    public function ubahKataSandiHash(string $kataSandiHash): void
    {
        $this->kataSandiHash = $kataSandiHash;
    }

    public function aturAktif(bool $aktif): void
    {
        $this->aktif = $aktif;
    }
}
