<?php

declare(strict_types=1);

namespace Domain\Repositori;

use DateTimeImmutable;

/** Pertanyaan agregat untuk dashboard. Semua hasil berupa angka, bukan entitas. */
interface RepositoriStatistik
{
    /**
     * Jumlah pengajuan per status; semua status selalu ada (0 bila kosong).
     * Bila $pengajuId diisi, hanya pengajuan milik pengguna tersebut.
     *
     * @return array<string, int> kunci = nilai status
     */
    public function hitungPerStatus(?int $pengajuId): array;

    /** Jumlah pengajuan berstatus menunggu persetujuan yang ditugaskan ke dosen ini. */
    public function hitungMenungguPersetujuan(int $dosenId): int;

    /** @return list<array{nama: string, jumlah: int}> jumlah terbanyak lebih dulu */
    public function hitungPerJenisLayanan(): array;

    /**
     * Jumlah pengajuan dibuat per bulan sejak tanggal mulai; bulan tanpa data tidak disertakan.
     *
     * @return array<string, int> kunci = "YYYY-MM"
     */
    public function hitungPerBulan(DateTimeImmutable $mulai): array;

    /** Rata-rata hari dari pengajuan dibuat sampai selesai; null bila belum ada yang selesai. */
    public function hitungRataRataHariPenyelesaian(): ?float;
}
