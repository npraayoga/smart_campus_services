<?php

declare(strict_types=1);

namespace Infrastruktur\Konfigurasi;

use Aplikasi\Kontrak\PembatasPercobaanLogin;
use Aplikasi\Kontrak\PengelolaTransaksi;
use Aplikasi\Kontrak\PenghashKataSandi;
use Aplikasi\Kontrak\PenyimpananBerkas;
use Aplikasi\Kontrak\PenghasilPdf;
use Aplikasi\KasusPenggunaan\JenisLayanan\AmbilDaftarJenisLayanan;
use Aplikasi\KasusPenggunaan\Laporan\SusunBuktiPengajuan;
use Aplikasi\KasusPenggunaan\Laporan\SusunLaporanRekap;
use Infrastruktur\Pdf\PenghasilPdfFpdf;
use Presentasi\Pengendali\PengendaliLaporan;
use Aplikasi\KasusPenggunaan\JenisLayanan\AmbilJenisLayanan;
use Aplikasi\KasusPenggunaan\JenisLayanan\AmbilJenisLayananAktif;
use Aplikasi\KasusPenggunaan\JenisLayanan\TambahJenisLayanan;
use Aplikasi\KasusPenggunaan\JenisLayanan\UbahJenisLayanan;
use Aplikasi\KasusPenggunaan\Pengajuan\AjukanLayanan;
use Aplikasi\KasusPenggunaan\Pengajuan\AmbilDaftarPengajuan;
use Aplikasi\KasusPenggunaan\Pengajuan\AmbilDetailPengajuan;
use Aplikasi\KasusPenggunaan\Pengajuan\AmbilLampiranUntukUnduh;
use Aplikasi\KasusPenggunaan\Notifikasi\AmbilDaftarNotifikasi;
use Aplikasi\KasusPenggunaan\Notifikasi\AmbilNotifikasiBaru;
use Aplikasi\KasusPenggunaan\Notifikasi\AmbilRingkasanNotifikasi;
use Aplikasi\KasusPenggunaan\Notifikasi\BuatNotifikasi;
use Aplikasi\KasusPenggunaan\Notifikasi\TandaiNotifikasiDibaca;
use Aplikasi\KasusPenggunaan\Notifikasi\TandaiSemuaNotifikasiDibaca;
use Aplikasi\KasusPenggunaan\Pengajuan\AmbilStatusPengajuan;
use Aplikasi\KasusPenggunaan\Dashboard\AmbilStatistikAdmin;
use Aplikasi\KasusPenggunaan\Dashboard\AmbilStatistikPribadi;
use Domain\Repositori\RepositoriNotifikasi;
use Domain\Repositori\RepositoriStatistik;
use Infrastruktur\Repositori\RepositoriStatistikMySQL;
use Presentasi\Pengendali\PengendaliStatistik;
use Presentasi\Sesi\PenyediaStatistikDashboard;
use Infrastruktur\Repositori\RepositoriNotifikasiMySQL;
use Presentasi\Pengendali\PengendaliNotifikasi;
use Presentasi\Sesi\PenyediaRingkasanNotifikasi;
use Aplikasi\KasusPenggunaan\Pengajuan\BatalkanPengajuan;
use Presentasi\Pengendali\PengendaliApi;
use Aplikasi\KasusPenggunaan\Pengajuan\DisposisikanKeDosen;
use Aplikasi\KasusPenggunaan\Pengajuan\PenerapPerubahanStatus;
use Aplikasi\KasusPenggunaan\Pengajuan\ProsesPengajuan;
use Aplikasi\KasusPenggunaan\Pengajuan\PutuskanPersetujuan;
use Aplikasi\KasusPenggunaan\Pengajuan\SelesaikanPengajuan;
use Aplikasi\KasusPenggunaan\Pengajuan\TolakPengajuan;
use Aplikasi\KasusPenggunaan\Pengajuan\VerifikasiPengajuan;
use Aplikasi\KasusPenggunaan\Pengguna\AmbilDaftarDosenAktif;
use Presentasi\Pengendali\PenjalanAksiPengajuan;
use Presentasi\Pengendali\PengendaliAdminPengajuan;
use Presentasi\Pengendali\PengendaliPersetujuan;
use Aplikasi\Validasi\PemeriksaDataJenisLayanan;
use Aplikasi\Validasi\PemeriksaLampiran;
use Domain\Repositori\RepositoriJenisLayanan;
use Domain\Repositori\RepositoriLampiran;
use Domain\Repositori\RepositoriPengajuan;
use Domain\Repositori\RepositoriRiwayatStatus;
use Infrastruktur\BasisData\PengelolaTransaksiPdo;
use Infrastruktur\Berkas\PenyimpananBerkasLokal;
use Infrastruktur\Repositori\PembuatKodeTiketMySQL;
use Infrastruktur\Repositori\RepositoriJenisLayananMySQL;
use Infrastruktur\Repositori\RepositoriLampiranMySQL;
use Infrastruktur\Repositori\RepositoriPengajuanMySQL;
use Infrastruktur\Repositori\RepositoriRiwayatStatusMySQL;
use Presentasi\Pengendali\PengendaliJenisLayanan;
use Presentasi\Pengendali\PengendaliPengajuan;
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

    public function __construct(
        private readonly Konfigurasi $konfigurasi,
        private readonly string $akarProyek,
    ) {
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
            PengendaliDashboard::class => new PengendaliDashboard($this->penggunaSaatIni(), $this->penyediaStatistikDashboard()),
            PengendaliStatistik::class => new PengendaliStatistik($this->penyediaStatistikDashboard()),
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
            PengendaliJenisLayanan::class => new PengendaliJenisLayanan(
                new AmbilDaftarJenisLayanan($this->repositoriJenisLayanan()),
                new AmbilJenisLayanan($this->repositoriJenisLayanan()),
                new TambahJenisLayanan($this->repositoriJenisLayanan(), new PemeriksaDataJenisLayanan()),
                new UbahJenisLayanan($this->repositoriJenisLayanan(), new PemeriksaDataJenisLayanan()),
                $this->pengendaliGalat(),
            ),
            PengendaliPengajuan::class => new PengendaliPengajuan(
                $this->penggunaSaatIni(),
                new AmbilDaftarPengajuan($this->repositoriPengajuan()),
                new AmbilJenisLayananAktif($this->repositoriJenisLayanan()),
                new AjukanLayanan(
                    $this->repositoriPengajuan(),
                    $this->repositoriJenisLayanan(),
                    $this->repositoriRiwayatStatus(),
                    $this->repositoriLampiran(),
                    $this->penyimpananBerkas(),
                    $this->pengelolaTransaksi(),
                    new PembuatKodeTiketMySQL($this->koneksi()),
                    new PemeriksaLampiran($this->penyimpananBerkas()),
                    $this->buatNotifikasi(),
                ),
                new AmbilDetailPengajuan($this->repositoriPengajuan(), $this->repositoriRiwayatStatus(), $this->repositoriLampiran()),
                new BatalkanPengajuan($this->repositoriPengajuan(), $this->penerapPerubahanStatus()),
                new AmbilLampiranUntukUnduh($this->repositoriPengajuan(), $this->repositoriLampiran(), $this->penyimpananBerkas()),
                new AmbilDaftarDosenAktif($this->repositoriPengguna()),
                $this->pengendaliGalat(),
            ),
            PengendaliAdminPengajuan::class => new PengendaliAdminPengajuan(
                $this->penggunaSaatIni(),
                new AmbilDaftarPengajuan($this->repositoriPengajuan()),
                new AmbilDaftarJenisLayanan($this->repositoriJenisLayanan()),
                new VerifikasiPengajuan($this->repositoriPengajuan(), $this->penerapPerubahanStatus()),
                new DisposisikanKeDosen($this->repositoriPengajuan(), $this->repositoriPengguna(), $this->penerapPerubahanStatus()),
                new ProsesPengajuan($this->repositoriPengajuan(), $this->penerapPerubahanStatus()),
                new SelesaikanPengajuan($this->repositoriPengajuan(), $this->penerapPerubahanStatus()),
                new TolakPengajuan($this->repositoriPengajuan(), $this->penerapPerubahanStatus()),
                new PenjalanAksiPengajuan($this->pengendaliGalat()),
            ),
            PengendaliApi::class => new PengendaliApi(
                $this->penggunaSaatIni(),
                new AmbilStatusPengajuan($this->repositoriPengajuan(), $this->repositoriRiwayatStatus()),
                new AmbilNotifikasiBaru($this->repositoriNotifikasi()),
                new AmbilDaftarNotifikasi($this->repositoriNotifikasi()),
                new AmbilRingkasanNotifikasi($this->repositoriNotifikasi()),
                new TandaiNotifikasiDibaca($this->repositoriNotifikasi()),
                new TandaiSemuaNotifikasiDibaca($this->repositoriNotifikasi()),
                $this->pengendaliGalat(),
            ),
            PengendaliNotifikasi::class => new PengendaliNotifikasi(
                $this->penggunaSaatIni(),
                new AmbilDaftarNotifikasi($this->repositoriNotifikasi()),
                new TandaiNotifikasiDibaca($this->repositoriNotifikasi()),
                new TandaiSemuaNotifikasiDibaca($this->repositoriNotifikasi()),
                $this->pengendaliGalat(),
            ),
            PengendaliPersetujuan::class => new PengendaliPersetujuan(
                $this->penggunaSaatIni(),
                new AmbilDaftarPengajuan($this->repositoriPengajuan()),
                new PutuskanPersetujuan($this->repositoriPengajuan(), $this->penerapPerubahanStatus()),
                new PenjalanAksiPengajuan($this->pengendaliGalat()),
            ),
            PengendaliLaporan::class => new PengendaliLaporan(
                $this->penggunaSaatIni(),
                new AmbilDaftarJenisLayanan($this->repositoriJenisLayanan()),
                new SusunLaporanRekap($this->repositoriPengajuan(), $this->repositoriJenisLayanan(), $this->penghasilPdf()),
                new SusunBuktiPengajuan($this->repositoriPengajuan(), $this->repositoriPengguna(), $this->penghasilPdf()),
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
            'masuk' => new PerantaraAutentikasi($this->penggunaSaatIni(), new LogoutPengguna($this->pengelolaSesi()), $this->pengendaliGalat()),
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

    private function penyediaStatistikDashboard(): PenyediaStatistikDashboard
    {
        return $this->bersama[PenyediaStatistikDashboard::class] ??= new PenyediaStatistikDashboard(
            $this->penggunaSaatIni(),
            new AmbilStatistikAdmin($this->repositoriStatistik(), $this->repositoriPengajuan()),
            new AmbilStatistikPribadi($this->repositoriStatistik(), $this->repositoriPengajuan()),
        );
    }

    private function repositoriStatistik(): RepositoriStatistik
    {
        return $this->bersama[RepositoriStatistik::class] ??= new RepositoriStatistikMySQL($this->koneksi());
    }

    public function penyediaRingkasanNotifikasi(): PenyediaRingkasanNotifikasi
    {
        return $this->bersama[PenyediaRingkasanNotifikasi::class] ??= new PenyediaRingkasanNotifikasi(
            $this->penggunaSaatIni(),
            new AmbilRingkasanNotifikasi($this->repositoriNotifikasi()),
        );
    }

    private function penerapPerubahanStatus(): PenerapPerubahanStatus
    {
        return $this->bersama[PenerapPerubahanStatus::class] ??= new PenerapPerubahanStatus(
            $this->repositoriPengajuan(),
            $this->repositoriRiwayatStatus(),
            $this->pengelolaTransaksi(),
            $this->buatNotifikasi(),
        );
    }

    private function buatNotifikasi(): BuatNotifikasi
    {
        return $this->bersama[BuatNotifikasi::class] ??= new BuatNotifikasi($this->repositoriNotifikasi(), $this->repositoriPengguna());
    }

    private function repositoriNotifikasi(): RepositoriNotifikasi
    {
        return $this->bersama[RepositoriNotifikasi::class] ??= new RepositoriNotifikasiMySQL($this->koneksi());
    }

    private function repositoriJenisLayanan(): RepositoriJenisLayanan
    {
        return $this->bersama[RepositoriJenisLayanan::class] ??= new RepositoriJenisLayananMySQL($this->koneksi());
    }

    private function repositoriPengajuan(): RepositoriPengajuan
    {
        return $this->bersama[RepositoriPengajuan::class] ??= new RepositoriPengajuanMySQL($this->koneksi());
    }

    private function repositoriRiwayatStatus(): RepositoriRiwayatStatus
    {
        return $this->bersama[RepositoriRiwayatStatus::class] ??= new RepositoriRiwayatStatusMySQL($this->koneksi());
    }

    private function repositoriLampiran(): RepositoriLampiran
    {
        return $this->bersama[RepositoriLampiran::class] ??= new RepositoriLampiranMySQL($this->koneksi());
    }

    private function penghasilPdf(): PenghasilPdf
    {
        return $this->bersama[PenghasilPdf::class] ??= new PenghasilPdfFpdf(
            $this->konfigurasi->ambil('KAMPUS_NAMA', 'Universitas 17 Agustus 1945 Surabaya'),
            $this->konfigurasi->ambil('KAMPUS_FAKULTAS', 'Fakultas Teknik'),
            $this->konfigurasi->ambil('APLIKASI_NAMA', 'Smart Campus Service'),
        );
    }

    private function penyimpananBerkas(): PenyimpananBerkas
    {
        return $this->bersama[PenyimpananBerkas::class] ??= new PenyimpananBerkasLokal($this->akarProyek . '/penyimpanan/unggahan');
    }

    private function pengelolaTransaksi(): PengelolaTransaksi
    {
        return $this->bersama[PengelolaTransaksi::class] ??= new PengelolaTransaksiPdo($this->koneksi());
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
