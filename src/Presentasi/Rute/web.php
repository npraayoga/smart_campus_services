<?php

declare(strict_types=1);

use Presentasi\Pengendali\PengendaliBeranda;
use Presentasi\Pengendali\PengendaliContoh;
use Presentasi\Rute\Penghubung;

/**
 * Daftar rute halaman. Rute fitur lain ditambahkan pada fase berikutnya.
 */
return static function (Penghubung $penghubung): void {
    $penghubung->daftarkan('GET', '/', PengendaliBeranda::class, 'tampilkan');
    $penghubung->daftarkan('GET', '/contoh-komponen', PengendaliContoh::class, 'tampilkan');
};
