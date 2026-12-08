<?php

declare(strict_types=1);

namespace Infrastruktur\Keamanan;

/**
 * Token CSRF per sesi. Dibandingkan dengan hash_equals agar aman dari serangan waktu.
 */
final class TokenCsrf
{
    private const KUNCI = 'token_csrf';

    public function ambil(): string
    {
        if (empty($_SESSION[self::KUNCI]) || !is_string($_SESSION[self::KUNCI])) {
            $_SESSION[self::KUNCI] = bin2hex(random_bytes(32));
        }

        return $_SESSION[self::KUNCI];
    }

    public function valid(?string $tokenDikirim): bool
    {
        return is_string($tokenDikirim) && $tokenDikirim !== '' && hash_equals($this->ambil(), $tokenDikirim);
    }
}
