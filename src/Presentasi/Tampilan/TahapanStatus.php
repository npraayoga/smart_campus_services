<?php

declare(strict_types=1);

namespace Presentasi\Tampilan;

use Domain\NilaiEnum\StatusPengajuan;

/**
 * Menyusun langkah-langkah stepper dari status dan riwayat pengajuan.
 * Langkah "Menunggu Persetujuan" hanya muncul untuk jenis layanan yang memerlukan persetujuan dosen.
 */
final class TahapanStatus
{
    /**
     * @param list<StatusPengajuan> $statusYangPernahDicapai
     * @return list<array{label: string, keadaan: 'selesai'|'aktif'|'menunggu'}>
     */
    public static function susun(StatusPengajuan $statusSaatIni, bool $perluPersetujuan, array $statusYangPernahDicapai): array
    {
        $langkah = [StatusPengajuan::DIAJUKAN, StatusPengajuan::DIVERIFIKASI];
        if ($perluPersetujuan) {
            $langkah[] = StatusPengajuan::MENUNGGU_PERSETUJUAN;
        }
        array_push($langkah, StatusPengajuan::DIPROSES, StatusPengajuan::SELESAI);

        $hasil = [];
        foreach ($langkah as $status) {
            $hasil[] = ['label' => $status->label(), 'keadaan' => self::tentukanKeadaan($status, $statusSaatIni, $statusYangPernahDicapai)];
        }

        return $hasil;
    }

    /** @param list<StatusPengajuan> $dicapai */
    private static function tentukanKeadaan(StatusPengajuan $langkah, StatusPengajuan $saatIni, array $dicapai): string
    {
        if ($langkah === $saatIni && !$saatIni->apakahFinal()) {
            return 'aktif';
        }

        return in_array($langkah, $dicapai, true) ? 'selesai' : 'menunggu';
    }
}
