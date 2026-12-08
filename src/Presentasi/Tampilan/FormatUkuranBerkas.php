<?php

declare(strict_types=1);

namespace Presentasi\Tampilan;

final class FormatUkuranBerkas
{
    public static function bacaan(int $byte): string
    {
        if ($byte >= 1024 * 1024) {
            return number_format($byte / (1024 * 1024), 1, ',', '.') . ' MB';
        }

        return max(1, (int) round($byte / 1024)) . ' KB';
    }
}
