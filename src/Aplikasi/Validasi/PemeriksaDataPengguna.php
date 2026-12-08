<?php

declare(strict_types=1);

namespace Aplikasi\Validasi;

use Domain\Repositori\RepositoriPengguna;

/**
 * Aturan validasi identitas pengguna yang dipakai bersama oleh registrasi, tambah, dan ubah pengguna.
 */
final class PemeriksaDataPengguna
{
    public const PANJANG_KATA_SANDI_MINIMAL = 8;

    public function __construct(private readonly RepositoriPengguna $repositoriPengguna)
    {
    }

    public function periksaIdentitas(
        PemeriksaIsian $pemeriksa,
        string $namaLengkap,
        string $email,
        string $nomorInduk,
        bool $nomorIndukWajib,
        string $programStudi,
        bool $programStudiWajib,
        string $noTelepon,
        ?int $kecualiId = null,
    ): void {
        $pemeriksa->wajib('nama_lengkap', $namaLengkap, 'Nama lengkap');
        $pemeriksa->panjangMaksimal('nama_lengkap', $namaLengkap, 100, 'Nama lengkap');

        $this->periksaEmail($pemeriksa, $email, $kecualiId);
        $this->periksaNomorInduk($pemeriksa, $nomorInduk, $nomorIndukWajib, $kecualiId);

        if ($programStudiWajib) {
            $pemeriksa->wajib('program_studi', $programStudi, 'Program studi');
        }
        $pemeriksa->panjangMaksimal('program_studi', $programStudi, 80, 'Program studi');

        $pemeriksa->cocokDenganPola('no_telepon', $noTelepon, '/^[0-9+\-\s]{8,20}$/', 'Nomor telepon hanya berisi angka, spasi, + atau -, sepanjang 8 sampai 20 karakter.');
    }

    public function periksaKataSandiBaru(PemeriksaIsian $pemeriksa, string $kunci, string $kataSandi, string $konfirmasi): void
    {
        $pemeriksa->wajib($kunci, $kataSandi, 'Kata sandi');
        $pemeriksa->panjangMinimal($kunci, $kataSandi, self::PANJANG_KATA_SANDI_MINIMAL, 'Kata sandi');
        $pemeriksa->sama('konfirmasi_kata_sandi', $kataSandi, $konfirmasi, 'Konfirmasi kata sandi tidak sama dengan kata sandi.');
    }

    private function periksaEmail(PemeriksaIsian $pemeriksa, string $email, ?int $kecualiId): void
    {
        $pemeriksa->wajib('email', $email, 'Email');
        $pemeriksa->panjangMaksimal('email', $email, 120, 'Email');
        $pemeriksa->email('email', $email);
        if (!$pemeriksa->adaGalat('email') && $this->repositoriPengguna->emailSudahDipakai($email, $kecualiId)) {
            $pemeriksa->tambahGalat('email', 'Email ini sudah terdaftar. Gunakan email lain atau masuk dengan akun yang ada.');
        }
    }

    private function periksaNomorInduk(PemeriksaIsian $pemeriksa, string $nomorInduk, bool $wajib, ?int $kecualiId): void
    {
        if ($wajib) {
            $pemeriksa->wajib('nomor_induk', $nomorInduk, 'Nomor induk');
        }
        $pemeriksa->cocokDenganPola('nomor_induk', $nomorInduk, '/^[A-Za-z0-9]{5,30}$/', 'Nomor induk hanya berisi huruf dan angka, sepanjang 5 sampai 30 karakter.');
        if ($nomorInduk !== '' && !$pemeriksa->adaGalat('nomor_induk') && $this->repositoriPengguna->nomorIndukSudahDipakai($nomorInduk, $kecualiId)) {
            $pemeriksa->tambahGalat('nomor_induk', 'Nomor induk ini sudah terdaftar.');
        }
    }
}
