<?php

declare(strict_types=1);

namespace Infrastruktur\Keamanan;

use Aplikasi\Kontrak\PenghashKataSandi;

final class PenghashKataSandiBawaan implements PenghashKataSandi
{
    public function hash(string $kataSandi): string
    {
        return password_hash($kataSandi, PASSWORD_DEFAULT);
    }

    public function cocok(string $kataSandi, string $hash): bool
    {
        return password_verify($kataSandi, $hash);
    }
}
