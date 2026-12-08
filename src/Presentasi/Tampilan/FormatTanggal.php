<?php

declare(strict_types=1);

namespace Presentasi\Tampilan;

use DateTimeInterface;

/** Format tanggal Bahasa Indonesia untuk tampilan, misalnya "08 Des 2026, 14:00". */
final class FormatTanggal
{
    private const BULAN = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    public static function tanggal(?DateTimeInterface $waktu): string
    {
        return $waktu === null ? '-' : $waktu->format('d') . ' ' . self::BULAN[(int) $waktu->format('n') - 1] . ' ' . $waktu->format('Y');
    }

    public static function tanggalWaktu(?DateTimeInterface $waktu): string
    {
        return $waktu === null ? '-' : self::tanggal($waktu) . ', ' . $waktu->format('H:i');
    }
}
