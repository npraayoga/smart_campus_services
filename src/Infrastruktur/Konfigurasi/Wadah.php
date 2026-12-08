<?php

declare(strict_types=1);

namespace Infrastruktur\Konfigurasi;

use Aplikasi\Kontrak\PembatasPercobaanLogin;
use Aplikasi\Kontrak\PenghashKataSandi;
use Aplikasi\KasusPenggunaan\Autentikasi\LoginPengguna;
use Aplikasi\KasusPenggunaan\Autentikasi\LogoutPengguna;
use Aplikasi\KasusPenggunaan\Autentikasi\RegistrasiMahasiswa;
use Aplikasi\KasusPenggunaan\Autentikasi\UbahKataSandi;
use Aplikasi\KasusPenggunaan\Pengguna\AmbilDaftarPengguna;
use Aplikasi\KasusPenggunaan\Pengguna\AmbilPengguna;
use Aplikasi\KasusPenggunaan\Pengguna\AturStatusAktifPengguna;
use Aplikasi\KasusPenggunaan\Pengguna\ResetKataSandi;
use Aplikasi\KasusPenggunaan\Pengguna\TambahPengguna;
use Aplikasi\KasusPenggunaan\Pengguna\UbahPengguna;
use Aplikasi\KasusPenggunaan\Pengguna\UbahProfil;
use Aplikasi\Validasi\PemeriksaDataPengguna;
use Domain\Repositori\RepositoriPengguna;
use Infrastruktur\BasisData\Koneksi;
use Infrastruktur\Keamanan\PembatasPercobaanLoginMySQL;
use Infrastruktur\Keamanan\PengelolaSesiPhp;
use Infrastruktur\Keamanan\PenghashKataSandiBawaan;
use Infrastruktur\Keamanan\TokenCsrf;
use Infrastruktur\Repositori\RepositoriPenggunaMySQL;
use InvalidArgumentException;
use Presentasi\Pengendali\PengendaliAutentikasi;
use Presentasi\Pengendali\PengendaliBeranda;
use Presentasi\Pengendali\PengendaliContoh;
use Presentasi\Pengendali\PengendaliDashboard;
use Presentasi\Pengendali\PengendaliGalat;
use Presentasi\Pengendali\PengendaliPengguna;
use Presentasi\Pengendali\PengendaliProfil;
use Presentasi\Perantara\Perantara;
use Presentasi\Perantara\PerantaraAutentikasi;
use Presentasi\Perantara\PerantaraCsrf;
use Presentasi\Perantara\PerantaraOtorisasi;
use Presentasi\Perantara\PerantaraTamu;
use Presentasi\Sesi\PenggunaSaatIni;

/**
 * Satu-satunya tempat yang merakit objek dan menyuntikkan dependensinya.
 * Objek yang dipakai bersama dibuat sekali (lazy) lewat tanda ??= .
 */
final class Wadah
{
    /** @var array<string, object> */
    private array $bersama = [];

    public function __construct(private readonly Konfigurasi $konfigurasi)
    {
    }

    public function pengelolaSesi(): PengelolaSesiPhp
    {
        return $this->bersama[PengelolaSesiPhp::class] ??= new PengelolaSesiPhp();
    }

    public function tokenCsrf(): TokenCsrf
    {
        return $this->bersama[TokenCsrf::class] ??= new TokenCsrf();
    }

    public function penggunaSaatIni(): PenggunaSaatIni
    {
        return $this->bersama[PenggunaSaatIni::class] ??= new PenggunaSaatIni(
            $this->pengelolaSesi(),
            new AmbilPengguna($this->repositoriPengguna()),
        );
    }

    public function buatPengendali(string $namaClass): object
    {
        return match ($namaClass) {
            PengendaliBeranda::class => new PengendaliBeranda($this->penggunaSaatIni()),
            PengendaliContoh::class => new PengendaliContoh(),
            PengendaliGalat::class => $this->pengendaliGalat(),
            PengendaliAutentikasi::class => new PengendaliAutentikasi(
                new LoginPengguna(
                    $this->repositoriPengguna(),
                    $this->penghashKataSandi(),
                    $this->pengelolaSesi(),
                    $this->pembatasPercobaanLogin(),
                ),
                new LogoutPengguna($this->pengelolaSesi()),
                new RegistrasiMahasiswa($this->repositoriPengguna(), $this->penghashKataSandi(), $this->pemeriksaDataPengguna()),
            ),
            PengendaliDashboard::class => new PengendaliDashboard($this->penggunaSaatIni()),
            PengendaliProfil::class => new PengendaliProfil(
                $this->penggunaSaatIni(),
                new UbahProfil($this->repositoriPengguna()),
                new UbahKataSandi($this->repositoriPengguna(), $this->penghashKataSandi(), $this->pemeriksaDataPengguna()),
            ),
            PengendaliPengguna::class => new PengendaliPengguna(
                $this->penggunaSaatIni(),
                new AmbilDaftarPengguna($this->repositoriPengguna()),
                new AmbilPengguna($this->repositoriPengguna()),
                new TambahPengguna($this->repositoriPengguna(), $this->penghashKataSandi(), $this->pemeriksaDataPengguna()),
                new UbahPengguna($this->repositoriPengguna(), $this->pemeriksaDataPengguna()),
                new AturStatusAktifPengguna($this->repositoriPengguna()),
                new ResetKataSandi($this->repositoriPengguna(), $this->penghashKataSandi()),
                $this->pengendaliGalat(),
            ),
            default => throw new InvalidArgumentException("Pengendali tidak dikenal: {$namaClass}"),
        };
    }

    /** @param string $spesifikasi misalnya "csrf", "masuk", "tamu", atau "peran:admin,dosen" */
    public function buatPerantara(string $spesifikasi): Perantara
    {
        [$nama, $argumen] = array_pad(explode(':', $spesifikasi, 2), 2, '');

        return match ($nama) {
            'csrf' => new PerantaraCsrf($this->tokenCsrf(), $this->pengendaliGalat()),
            'masuk' => new PerantaraAutentikasi($this->penggunaSaatIni(), new LogoutPengguna($this->pengelolaSesi())),
            'tamu' => new PerantaraTamu($this->penggunaSaatIni()),
            'peran' => new PerantaraOtorisasi($this->penggunaSaatIni(), explode(',', $argumen), $this->pengendaliGalat()),
            default => throw new InvalidArgumentException("Perantara tidak dikenal: {$nama}"),
        };
    }

    private function pengendaliGalat(): PengendaliGalat
    {
        return $this->bersama[PengendaliGalat::class] ??= new PengendaliGalat($this->penggunaSaatIni());
    }

    private function koneksi(): Koneksi
    {
        return $this->bersama[Koneksi::class] ??= new Koneksi($this->konfigurasi);
    }

    private function repositoriPengguna(): RepositoriPengguna
    {
        return $this->bersama[RepositoriPengguna::class] ??= new RepositoriPenggunaMySQL($this->koneksi());
    }

    private function penghashKataSandi(): PenghashKataSandi
    {
        return $this->bersama[PenghashKataSandi::class] ??= new PenghashKataSandiBawaan();
    }

    private function pembatasPercobaanLogin(): PembatasPercobaanLogin
    {
        return $this->bersama[PembatasPercobaanLogin::class] ??= new PembatasPercobaanLoginMySQL($this->koneksi());
    }

    private function pemeriksaDataPengguna(): PemeriksaDataPengguna
    {
        return $this->bersama[PemeriksaDataPengguna::class] ??= new PemeriksaDataPengguna($this->repositoriPengguna());
    }
}
