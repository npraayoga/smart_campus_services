<?php

declare(strict_types=1);

namespace Domain\Entitas;

use DateTimeImmutable;
use Domain\NilaiEnum\AksiPengajuan;
use Domain\NilaiEnum\StatusPengajuan;
use Domain\Pengecualian\AksesDitolak;
use Domain\Pengecualian\TransisiStatusTidakValid;

final class PengajuanLayanan
{
    private ?RelasiPengajuan $relasi = null;

    public function __construct(
        private ?int $id,
        private string $kodeTiket,
        private int $pengajuId,
        private int $jenisLayananId,
        private ?int $dosenPenyetujuId,
        private ?int $penanganId,
        private string $judul,
        private string $deskripsi,
        private StatusPengajuan $status,
        private ?string $catatanAkhir,
        private ?DateTimeImmutable $dibuatPada = null,
        private ?DateTimeImmutable $diperbaruiPada = null,
        private ?DateTimeImmutable $selesaiPada = null,
    ) {
    }

    public static function baru(string $kodeTiket, int $pengajuId, int $jenisLayananId, string $judul, string $deskripsi): self
    {
        return new self(null, $kodeTiket, $pengajuId, $jenisLayananId, null, null, $judul, $deskripsi, StatusPengajuan::DIAJUKAN, null);
    }

    public function ambilId(): ?int { return $this->id; }
    public function ambilKodeTiket(): string { return $this->kodeTiket; }
    public function ambilPengajuId(): int { return $this->pengajuId; }
    public function ambilJenisLayananId(): int { return $this->jenisLayananId; }
    public function ambilDosenPenyetujuId(): ?int { return $this->dosenPenyetujuId; }
    public function ambilPenanganId(): ?int { return $this->penanganId; }
    public function ambilJudul(): string { return $this->judul; }
    public function ambilDeskripsi(): string { return $this->deskripsi; }
    public function ambilStatus(): StatusPengajuan { return $this->status; }
    public function ambilCatatanAkhir(): ?string { return $this->catatanAkhir; }
    public function ambilDibuatPada(): ?DateTimeImmutable { return $this->dibuatPada; }
    public function ambilDiperbaruiPada(): ?DateTimeImmutable { return $this->diperbaruiPada; }
    public function ambilSelesaiPada(): ?DateTimeImmutable { return $this->selesaiPada; }
    public function ambilRelasi(): ?RelasiPengajuan { return $this->relasi; }

    public function tetapkanId(int $id): void
    {
        $this->id = $id;
    }

    public function sertakanRelasi(RelasiPengajuan $relasi): void
    {
        $this->relasi = $relasi;
    }

    /**
     * Mengubah status sesuai aturan transisi.
     *
     * @throws TransisiStatusTidakValid bila transisi tidak diperbolehkan
     */
    public function ubahStatus(StatusPengajuan $statusBaru, ?string $catatan = null): void
    {
        if (!$this->status->bolehBerpindahKe($statusBaru)) {
            throw new TransisiStatusTidakValid($this->status, $statusBaru);
        }
        $this->status = $statusBaru;

        if ($statusBaru === StatusPengajuan::SELESAI || $statusBaru === StatusPengajuan::DITOLAK) {
            $this->catatanAkhir = $catatan;
        }
        if ($statusBaru === StatusPengajuan::SELESAI) {
            $this->selesaiPada = new DateTimeImmutable();
        }
    }

    public function tetapkanPenangan(int $idPenangan): void
    {
        $this->penanganId = $idPenangan;
    }

    public function disposisikanKe(int $idDosenPenyetuju): void
    {
        $this->dosenPenyetujuId = $idDosenPenyetuju;
    }

    public function perluPersetujuanDosen(): bool
    {
        return $this->relasi?->jenisPerluPersetujuanDosen ?? false;
    }

    /**
     * Tindakan yang boleh dilakukan pengguna pada pengajuan ini saat ini.
     *
     * @return list<AksiPengajuan>
     */
    public function aksiTersediaUntuk(Pengguna $pengguna): array
    {
        $aksi = $pengguna->apakahAdmin() ? $this->aksiAdmin() : [];

        if ($this->status === StatusPengajuan::MENUNGGU_PERSETUJUAN && $this->apakahDosenPenyetuju($pengguna)) {
            array_push($aksi, AksiPengajuan::SETUJUI, AksiPengajuan::TOLAK_PERSETUJUAN);
        }
        if ($this->bolehDibatalkanOleh($pengguna)) {
            $aksi[] = AksiPengajuan::BATALKAN;
        }

        return $aksi;
    }

    /**
     * @throws AksesDitolak bila pengguna bukan pihak yang berhak atas aksi ini
     * @throws TransisiStatusTidakValid bila aksi tidak sesuai dengan status saat ini
     */
    public function pastikanBolehMelakukan(AksiPengajuan $aksi, Pengguna $pengguna): void
    {
        $berhak = match ($aksi->pelaku()) {
            'admin' => $pengguna->apakahAdmin(),
            'penyetuju' => $this->apakahDosenPenyetuju($pengguna),
            default => $this->pengajuId === $pengguna->ambilId(),
        };
        if (!$berhak) {
            throw new AksesDitolak('Anda tidak berhak melakukan tindakan ini.');
        }
        if (!in_array($aksi, $this->aksiTersediaUntuk($pengguna), true)) {
            throw new TransisiStatusTidakValid($this->status, $aksi->statusTujuan());
        }
    }

    public function apakahFinal(): bool
    {
        return $this->status->apakahFinal();
    }

    private function apakahDosenPenyetuju(Pengguna $pengguna): bool
    {
        return $this->dosenPenyetujuId !== null && $this->dosenPenyetujuId === $pengguna->ambilId();
    }

    /** @return list<AksiPengajuan> */
    private function aksiAdmin(): array
    {
        return match ($this->status) {
            StatusPengajuan::DIAJUKAN => [AksiPengajuan::VERIFIKASI, AksiPengajuan::TOLAK],
            StatusPengajuan::DIVERIFIKASI => [
                $this->perluPersetujuanDosen() ? AksiPengajuan::DISPOSISI : AksiPengajuan::PROSES,
                AksiPengajuan::TOLAK,
            ],
            StatusPengajuan::MENUNGGU_PERSETUJUAN => [AksiPengajuan::TOLAK],
            StatusPengajuan::DIPROSES => [AksiPengajuan::SELESAI, AksiPengajuan::TOLAK],
            default => [],
        };
    }

    /** Pembatalan hanya boleh selama status masih Diajukan. */
    public function bolehDibatalkan(): bool
    {
        return $this->status->bolehBerpindahKe(StatusPengajuan::DIBATALKAN);
    }

    public function bolehDibatalkanOleh(Pengguna $pengguna): bool
    {
        return $this->bolehDibatalkan() && $this->pengajuId === $pengguna->ambilId();
    }

    /** Bukti PDF hanya untuk pemilik pengajuan dan Admin (dosen penyetuju tidak termasuk). */
    public function bolehDicetakBuktiOleh(Pengguna $pengguna): bool
    {
        return $pengguna->apakahAdmin() || $this->pengajuId === $pengguna->ambilId();
    }

    /** Pemilik, dosen penyetuju yang ditunjuk, dan Admin boleh melihat pengajuan. */
    public function bolehDilihatOleh(Pengguna $pengguna): bool
    {
        return $pengguna->apakahAdmin()
            || $this->pengajuId === $pengguna->ambilId()
            || ($this->dosenPenyetujuId !== null && $this->dosenPenyetujuId === $pengguna->ambilId());
    }
}
