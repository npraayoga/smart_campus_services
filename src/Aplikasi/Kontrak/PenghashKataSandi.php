<?php

declare(strict_types=1);

namespace Aplikasi\Kontrak;

interface PenghashKataSandi
{
    public function hash(string $kataSandi): string;

    public function cocok(string $kataSandi, string $hash): bool;
}
