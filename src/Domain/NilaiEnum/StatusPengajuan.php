<?php

declare(strict_types=1);

namespace Domain\NilaiEnum;

/**
 * Status pengajuan beserta aturan transisinya. Ini satu-satunya sumber kebenaran alur status.
 *
 * DIAJUKAN -> DIVERIFIKASI -> (MENUNGGU_PERSETUJUAN) -> DIPROSES -> SELESAI
 * Penolakan dapat terjadi sebelum selesai; pembatalan hanya dari DIAJUKAN.
 */
enum StatusPengajuan: string
{
    case DIAJUKAN = 'diajukan';
    case DIVERIFIKASI = 'diverifikasi';
    case MENUNGGU_PERSETUJUAN = 'menunggu_persetujuan';
    case DIPROSES = 'diproses';
    case SELESAI = 'selesai';
    case DITOLAK = 'ditolak';
    case DIBATALKAN = 'dibatalkan';

    /** @return list<self> */
    public function tujuanSah(): array
    {
        return match ($this) {
            self::DIAJUKAN => [self::DIVERIFIKASI, self::DITOLAK, self::DIBATALKAN],
            self::DIVERIFIKASI => [self::MENUNGGU_PERSETUJUAN, self::DIPROSES, self::DITOLAK],
            self::MENUNGGU_PERSETUJUAN => [self::DIPROSES, self::DITOLAK],
            self::DIPROSES => [self::SELESAI, self::DITOLAK],
            self::SELESAI, self::DITOLAK, self::DIBATALKAN => [],
        };
    }

    public function bolehBerpindahKe(self $tujuan): bool
    {
        return in_array($tujuan, $this->tujuanSah(), true);
    }

    public function apakahFinal(): bool
    {
        return $this->tujuanSah() === [];
    }

    public function label(): string
    {
        return match ($this) {
            self::DIAJUKAN => 'Diajukan',
            self::DIVERIFIKASI => 'Diverifikasi',
            self::MENUNGGU_PERSETUJUAN => 'Menunggu Persetujuan',
            self::DIPROSES => 'Diproses',
            self::SELESAI => 'Selesai',
            self::DITOLAK => 'Ditolak',
            self::DIBATALKAN => 'Dibatalkan',
        };
    }
}
