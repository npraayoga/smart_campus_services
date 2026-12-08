<?php

declare(strict_types=1);

use Presentasi\Pengendali\PengendaliAutentikasi;
use Presentasi\Pengendali\PengendaliBeranda;
use Presentasi\Pengendali\PengendaliContoh;
use Presentasi\Pengendali\PengendaliDashboard;
use Presentasi\Pengendali\PengendaliPengguna;
use Presentasi\Pengendali\PengendaliProfil;
use Presentasi\Rute\Penghubung;

/**
 * Daftar rute halaman. Rute fitur lain ditambahkan pada fase berikutnya.
 * Perantara dijalankan berurutan: csrf, lalu masuk (login), lalu peran.
 */
return static function (Penghubung $penghubung): void {
    $tamu = ['tamu'];
    $tamuPost = ['csrf', 'tamu'];
    $masuk = ['masuk'];
    $masukPost = ['csrf', 'masuk'];
    $admin = ['masuk', 'peran:admin'];
    $adminPost = ['csrf', 'masuk', 'peran:admin'];

    $penghubung->daftarkan('GET', '/', PengendaliBeranda::class, 'arahkan');
    $penghubung->daftarkan('GET', '/contoh-komponen', PengendaliContoh::class, 'tampilkan');

    // Autentikasi
    $penghubung->daftarkan('GET', '/masuk', PengendaliAutentikasi::class, 'formMasuk', $tamu);
    $penghubung->daftarkan('POST', '/masuk', PengendaliAutentikasi::class, 'masuk', $tamuPost);
    $penghubung->daftarkan('GET', '/daftar', PengendaliAutentikasi::class, 'formDaftar', $tamu);
    $penghubung->daftarkan('POST', '/daftar', PengendaliAutentikasi::class, 'daftar', $tamuPost);
    $penghubung->daftarkan('POST', '/keluar', PengendaliAutentikasi::class, 'keluar', ['csrf']);

    // Dashboard dan profil (semua peran yang sudah masuk)
    $penghubung->daftarkan('GET', '/dashboard', PengendaliDashboard::class, 'tampilkan', $masuk);
    $penghubung->daftarkan('GET', '/profil', PengendaliProfil::class, 'tampilkan', $masuk);
    $penghubung->daftarkan('POST', '/profil', PengendaliProfil::class, 'simpan', $masukPost);
    $penghubung->daftarkan('POST', '/profil/kata-sandi', PengendaliProfil::class, 'ubahKataSandi', $masukPost);

    // Kelola pengguna (Admin)
    $penghubung->daftarkan('GET', '/admin/pengguna', PengendaliPengguna::class, 'daftar', $admin);
    $penghubung->daftarkan('GET', '/admin/pengguna/tambah', PengendaliPengguna::class, 'formTambah', $admin);
    $penghubung->daftarkan('POST', '/admin/pengguna', PengendaliPengguna::class, 'tambah', $adminPost);
    $penghubung->daftarkan('GET', '/admin/pengguna/{id}/ubah', PengendaliPengguna::class, 'formUbah', $admin);
    $penghubung->daftarkan('POST', '/admin/pengguna/{id}', PengendaliPengguna::class, 'ubah', $adminPost);
    $penghubung->daftarkan('POST', '/admin/pengguna/{id}/status', PengendaliPengguna::class, 'aturStatus', $adminPost);
    $penghubung->daftarkan('POST', '/admin/pengguna/{id}/reset-kata-sandi', PengendaliPengguna::class, 'resetKataSandi', $adminPost);
};
