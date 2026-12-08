<?php

declare(strict_types=1);

namespace Domain\NilaiEnum;

/**
 * Tindakan yang dapat dilakukan terhadap pengajuan, beserta status tujuan dan siapa yang berhak.
 */
enum AksiPengajuan: string
{
    case VERIFIKASI = 'verifikasi';
    case DISPOSISI = 'disposisi';
    case PROSES = 'proses';
    case SELESAI = 'selesai';
    case TOLAK = 'tolak';
    case SETUJUI = 'setujui';
    case TOLAK_PERSETUJUAN = 'tolak_persetujuan';
    case BATALKAN = 'batalkan';
    /** Pembuatan pengajuan baru. Tidak pernah muncul sebagai tindakan lanjutan pada pengajuan yang sudah ada. */
    case AJUKAN = 'ajukan';

    public function statusTujuan(): StatusPengajuan
    {
        return match ($this) {
            self::AJUKAN => StatusPengajuan::DIAJUKAN,
            self::VERIFIKASI => StatusPengajuan::DIVERIFIKASI,
            self::DISPOSISI => StatusPengajuan::MENUNGGU_PERSETUJUAN,
            self::PROSES, self::SETUJUI => StatusPengajuan::DIPROSES,
            self::SELESAI => StatusPengajuan::SELESAI,
            self::TOLAK, self::TOLAK_PERSETUJUAN => StatusPengajuan::DITOLAK,
            self::BATALKAN => StatusPengajuan::DIBATALKAN,
        };
    }

    /** @return 'admin'|'penyetuju'|'pemilik' */
    public function pelaku(): string
    {
        return match ($this) {
            self::SETUJUI, self::TOLAK_PERSETUJUAN => 'penyetuju',
            self::BATALKAN, self::AJUKAN => 'pemilik',
            default => 'admin',
        };
    }
}
