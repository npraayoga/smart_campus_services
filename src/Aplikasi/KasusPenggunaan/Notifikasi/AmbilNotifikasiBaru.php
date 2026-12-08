<?php

declare(strict_types=1);

namespace Aplikasi\KasusPenggunaan\Notifikasi;

use Aplikasi\Data\HasilNotifikasiBaru;
use Domain\Repositori\RepositoriNotifikasi;

/** Dipakai polling JavaScript: notifikasi yang lebih baru dari penanda milik klien. */
final class AmbilNotifikasiBaru
{
    /** Batas per permintaan; sisanya diambil pada polling berikutnya. */
    private const BATAS = 20;

    public function __construct(private readonly RepositoriNotifikasi $repositoriNotifikasi)
    {
    }

    public function jalankan(int $idPengguna, int $setelahId): HasilNotifikasiBaru
    {
        $setelahId = max(0, $setelahId);
        $notifikasi = $this->repositoriNotifikasi->ambilBaru($idPengguna, $setelahId, self::BATAS);
        $terakhir = $notifikasi === [] ? $setelahId : (int) end($notifikasi)->ambilId();

        return new HasilNotifikasiBaru(
            $notifikasi,
            $this->repositoriNotifikasi->hitungBelumDibaca($idPengguna),
            $terakhir,
        );
    }
}
