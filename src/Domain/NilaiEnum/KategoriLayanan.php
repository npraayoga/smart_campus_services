<?php

declare(strict_types=1);

namespace Domain\NilaiEnum;

enum KategoriLayanan: string
{
    case AKADEMIK = 'akademik';
    case NON_AKADEMIK = 'non_akademik';

    public function label(): string
    {
        return match ($this) {
            self::AKADEMIK => 'Akademik',
            self::NON_AKADEMIK => 'Non-akademik',
        };
    }
}
