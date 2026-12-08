<?php

declare(strict_types=1);

namespace Infrastruktur\Keamanan;

use Aplikasi\Kontrak\PengelolaSesi;

/**
 * Sesi PHP dengan cookie HttpOnly dan SameSite=Lax.
 */
final class PengelolaSesiPhp implements PengelolaSesi
{
    private const NAMA_SESI = 'scs_sesi';
    private const KUNCI_PENGGUNA = 'id_pengguna';

    public function mulai(): void
    {
        if (session_status() !== PHP_SESSION_NONE) {
            return;
        }
        session_name(self::NAMA_SESI);
        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }

    public function masukkanPengguna(int $idPengguna): void
    {
        session_regenerate_id(true);
        $_SESSION[self::KUNCI_PENGGUNA] = $idPengguna;
    }

    public function idPenggunaSaatIni(): ?int
    {
        $id = $_SESSION[self::KUNCI_PENGGUNA] ?? null;

        return is_int($id) ? $id : null;
    }

    public function hancurkan(): void
    {
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) {
            $cookie = session_get_cookie_params();
            setcookie(self::NAMA_SESI, '', [
                'expires' => time() - 3600,
                'path' => $cookie['path'],
                'secure' => $cookie['secure'],
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
            session_destroy();
        }
    }
}
