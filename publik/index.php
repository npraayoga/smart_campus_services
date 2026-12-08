<?php

declare(strict_types=1);

/**
 * Pintu masuk tunggal aplikasi. Hanya merakit dan menjalankan; tidak ada logika bisnis di sini.
 */

use Infrastruktur\Konfigurasi\Konfigurasi;
use Infrastruktur\Konfigurasi\Wadah;
use Presentasi\Http\Permintaan;
use Presentasi\Http\PesanKilat;
use Presentasi\Http\Respons;
use Presentasi\Rute\Penghubung;
use Presentasi\Tampilan\Penampil;

const AKAR_PROYEK = __DIR__ . '/..';

// Autoload PSR-4 sederhana, supaya aplikasi tetap jalan di hosting tanpa Composer.
spl_autoload_register(static function (string $namaClass): void {
    $lapisan = strstr($namaClass, '\\', true);
    if (!in_array($lapisan, ['Domain', 'Aplikasi', 'Infrastruktur', 'Presentasi'], true)) {
        return;
    }
    $berkas = AKAR_PROYEK . '/src/' . str_replace('\\', '/', $namaClass) . '.php';
    if (is_file($berkas)) {
        require $berkas;
    }
});

// Pustaka Composer (misalnya FPDF) dimuat bila folder vendor tersedia.
if (is_file(AKAR_PROYEK . '/vendor/autoload.php')) {
    require AKAR_PROYEK . '/vendor/autoload.php';
}

$konfigurasi = Konfigurasi::muat(AKAR_PROYEK . '/.env');
date_default_timezone_set($konfigurasi->ambil('ZONA_WAKTU', 'Asia/Jakarta'));
$modeDebug = $konfigurasi->ambilBoolean('APLIKASI_DEBUG', false);

ini_set('display_errors', $modeDebug ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', AKAR_PROYEK . '/penyimpanan/log/php-error.log');
error_reporting(E_ALL);

$dataTampilanDasar = ['namaAplikasi' => $konfigurasi->ambil('APLIKASI_NAMA', 'Smart Campus Service')];
Penampil::aturDataBersama($dataTampilanDasar);

try {
    $wadah = new Wadah($konfigurasi, AKAR_PROYEK);
    $wadah->pengelolaSesi()->mulai();

    // Nilai berupa fungsi dihitung hanya saat tampilan membutuhkannya.
    Penampil::aturDataBersama($dataTampilanDasar + [
        'tokenCsrf' => static fn (): string => $wadah->tokenCsrf()->ambil(),
        'pengguna' => static fn (): ?array => $wadah->penggunaSaatIni()->untukTampilan(),
        'pesanKilat' => static fn (): array => PesanKilat::ambilSemua(),
        // Objek yang dapat dipanggil, bukan Closure: query lonceng hanya jalan di halaman yang memakai tata letak aplikasi.
        'ringkasanNotifikasi' => $wadah->penyediaRingkasanNotifikasi(),
    ]);

    $penghubung = new Penghubung();
    (require AKAR_PROYEK . '/src/Presentasi/Rute/web.php')($penghubung);

    $jalur = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $penghubung->kirim(
        $_SERVER['REQUEST_METHOD'] ?? 'GET',
        $jalur,
        [$wadah, 'buatPengendali'],
        [$wadah, 'buatPerantara'],
    );
} catch (Throwable $galat) {
    error_log((string) $galat);
    http_response_code(500);
    if (Permintaan::apakahApi()) {
        Respons::jsonGalat('Terjadi gangguan pada server. Silakan coba lagi.', 500);
        exit;
    }
    // Halaman galat tidak boleh bergantung pada basis data atau sesi yang mungkin sedang bermasalah.
    Penampil::aturDataBersama($dataTampilanDasar);
    Penampil::tampilkan('galat/500', [
        'pesan' => $modeDebug ? $galat->getMessage() : null,
    ]);
}
