<?php

declare(strict_types=1);

namespace Aplikasi\KasusPenggunaan\Pengguna;

use Domain\Pengecualian\AksiTidakDiizinkan;
use Domain\Pengecualian\DataTidakDitemukan;
use Domain\Repositori\RepositoriPengguna;

final class AturStatusAktifPengguna
{
    public function __construct(private readonly RepositoriPengguna $repositoriPengguna)
    {
    }

    public function jalankan(int $idTarget, bool $aktif, int $idPelaku): void
    {
        if ($idTarget === $idPelaku && !$aktif) {
            throw new AksiTidakDiizinkan('Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $pengguna = $this->repositoriPengguna->cariBerdasarkanId($idTarget)
            ?? throw new DataTidakDitemukan('Pengguna tidak ditemukan.');

        $pengguna->aturAktif($aktif);
        $this->repositoriPengguna->simpan($pengguna);
    }
}
