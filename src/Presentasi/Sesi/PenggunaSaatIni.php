<?php

declare(strict_types=1);

namespace Presentasi\Sesi;

use Aplikasi\Kontrak\PengelolaSesi;
use Aplikasi\KasusPenggunaan\Pengguna\AmbilPengguna;
use Domain\Entitas\Pengguna;
use Domain\Pengecualian\DataTidakDitemukan;

/**
 * Pengguna yang sedang masuk, dimuat dari basis data sekali per permintaan.
 * Dimuat ulang tiap permintaan agar penonaktifan akun atau perubahan peran langsung berlaku.
 */
final class PenggunaSaatIni
{
    private bool $sudahDimuat = false;
    private ?Pengguna $pengguna = null;

    public function __construct(
        private readonly PengelolaSesi $pengelolaSesi,
        private readonly AmbilPengguna $ambilPengguna,
    ) {
    }

    public function ambil(): ?Pengguna
    {
        if (!$this->sudahDimuat) {
            $this->pengguna = $this->muat();
            $this->sudahDimuat = true;
        }

        return $this->pengguna;
    }

    /** @return array{nama: string, peran: string}|null */
    public function untukTampilan(): ?array
    {
        $pengguna = $this->ambil();

        return $pengguna === null ? null : [
            'nama' => $pengguna->ambilNamaLengkap(),
            'peran' => $pengguna->ambilPeran()->value,
        ];
    }

    private function muat(): ?Pengguna
    {
        $id = $this->pengelolaSesi->idPenggunaSaatIni();
        if ($id === null) {
            return null;
        }
        try {
            $pengguna = $this->ambilPengguna->jalankan($id);
        } catch (DataTidakDitemukan) {
            return null;
        }

        return $pengguna->apakahAktif() ? $pengguna : null;
    }
}
