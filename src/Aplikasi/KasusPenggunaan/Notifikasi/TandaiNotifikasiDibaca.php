<?php

declare(strict_types=1);

namespace Aplikasi\KasusPenggunaan\Notifikasi;

use Domain\Entitas\Notifikasi;
use Domain\Pengecualian\DataTidakDitemukan;
use Domain\Repositori\RepositoriNotifikasi;

final class TandaiNotifikasiDibaca
{
    public function __construct(private readonly RepositoriNotifikasi $repositoriNotifikasi)
    {
    }

    /**
     * Notifikasi milik orang lain diperlakukan sama seperti tidak ada, agar id tidak bisa ditebak.
     *
     * @throws DataTidakDitemukan
     */
    public function jalankan(int $idNotifikasi, int $idPengguna): Notifikasi
    {
        $notifikasi = $this->repositoriNotifikasi->cariBerdasarkanId($idNotifikasi);
        if ($notifikasi === null || $notifikasi->ambilPenggunaId() !== $idPengguna) {
            throw new DataTidakDitemukan('Notifikasi tidak ditemukan.');
        }

        if (!$notifikasi->sudahDibaca()) {
            $notifikasi->tandaiDibaca();
            $this->repositoriNotifikasi->simpan($notifikasi);
        }

        return $notifikasi;
    }
}
