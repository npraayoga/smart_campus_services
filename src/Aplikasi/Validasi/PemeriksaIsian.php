<?php

declare(strict_types=1);

namespace Aplikasi\Validasi;

use Domain\Pengecualian\DataTidakValid;

/**
 * Mengumpulkan galat validasi per isian (hanya galat pertama per isian yang disimpan).
 */
final class PemeriksaIsian
{
    /** @var array<string, string> */
    private array $galat = [];

    public function tambahGalat(string $kunci, string $pesan): void
    {
        $this->galat[$kunci] ??= $pesan;
    }

    public function adaGalat(string $kunci): bool
    {
        return isset($this->galat[$kunci]);
    }

    public function wajib(string $kunci, string $nilai, string $label): void
    {
        if (trim($nilai) === '') {
            $this->tambahGalat($kunci, "{$label} wajib diisi.");
        }
    }

    public function panjangMinimal(string $kunci, string $nilai, int $minimal, string $label): void
    {
        if ($nilai !== '' && mb_strlen($nilai) < $minimal) {
            $this->tambahGalat($kunci, "{$label} minimal {$minimal} karakter.");
        }
    }

    public function panjangMaksimal(string $kunci, string $nilai, int $maksimal, string $label): void
    {
        if (mb_strlen($nilai) > $maksimal) {
            $this->tambahGalat($kunci, "{$label} maksimal {$maksimal} karakter.");
        }
    }

    public function email(string $kunci, string $nilai): void
    {
        if ($nilai !== '' && filter_var($nilai, FILTER_VALIDATE_EMAIL) === false) {
            $this->tambahGalat($kunci, 'Masukkan alamat email yang benar, misalnya nama@kampus.ac.id.');
        }
    }

    public function cocokDenganPola(string $kunci, string $nilai, string $pola, string $pesan): void
    {
        if ($nilai !== '' && preg_match($pola, $nilai) !== 1) {
            $this->tambahGalat($kunci, $pesan);
        }
    }

    public function sama(string $kunci, string $nilai, string $pembanding, string $pesan): void
    {
        if ($nilai !== $pembanding) {
            $this->tambahGalat($kunci, $pesan);
        }
    }

    /** @throws DataTidakValid bila ada isian yang gagal */
    public function lemparBilaGagal(): void
    {
        if ($this->galat !== []) {
            throw new DataTidakValid($this->galat);
        }
    }
}
