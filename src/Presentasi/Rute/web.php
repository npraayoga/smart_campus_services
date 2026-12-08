<?php

declare(strict_types=1);

use Presentasi\Pengendali\PengendaliAdminPengajuan;
use Presentasi\Pengendali\PengendaliApi;
use Presentasi\Pengendali\PengendaliAutentikasi;
use Presentasi\Pengendali\PengendaliNotifikasi;
use Presentasi\Pengendali\PengendaliLaporan;
use Presentasi\Pengendali\PengendaliPersetujuan;
use Presentasi\Pengendali\PengendaliStatistik;
use Presentasi\Pengendali\PengendaliBeranda;
use Presentasi\Pengendali\PengendaliContoh;
use Presentasi\Pengendali\PengendaliDashboard;
use Presentasi\Pengendali\PengendaliJenisLayanan;
use Presentasi\Pengendali\PengendaliPengajuan;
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

    // Katalog jenis layanan (Admin)
    $penghubung->daftarkan('GET', '/admin/jenis-layanan', PengendaliJenisLayanan::class, 'daftar', $admin);
    $penghubung->daftarkan('GET', '/admin/jenis-layanan/tambah', PengendaliJenisLayanan::class, 'formTambah', $admin);
    $penghubung->daftarkan('POST', '/admin/jenis-layanan', PengendaliJenisLayanan::class, 'tambah', $adminPost);
    $penghubung->daftarkan('GET', '/admin/jenis-layanan/{id}/ubah', PengendaliJenisLayanan::class, 'formUbah', $admin);
    $penghubung->daftarkan('POST', '/admin/jenis-layanan/{id}', PengendaliJenisLayanan::class, 'ubah', $adminPost);

    // Pengajuan layanan: daftar dan formulir untuk Mahasiswa dan Dosen; detail juga untuk Admin dan dosen penyetuju
    $pengaju = ['masuk', 'peran:mahasiswa,dosen'];
    $pengajuPost = ['csrf', 'masuk', 'peran:mahasiswa,dosen'];
    $penghubung->daftarkan('GET', '/pengajuan', PengendaliPengajuan::class, 'daftar', $pengaju);
    $penghubung->daftarkan('GET', '/pengajuan/buat', PengendaliPengajuan::class, 'formBuat', $pengaju);
    $penghubung->daftarkan('POST', '/pengajuan', PengendaliPengajuan::class, 'simpan', $pengajuPost);
    $penghubung->daftarkan('GET', '/pengajuan/{id}', PengendaliPengajuan::class, 'detail', $masuk);
    $penghubung->daftarkan('GET', '/pengajuan/{id}/bukti', PengendaliLaporan::class, 'bukti', $masuk);
    $penghubung->daftarkan('POST', '/pengajuan/{id}/batal', PengendaliPengajuan::class, 'batalkan', $pengajuPost);
    $penghubung->daftarkan('GET', '/pengajuan/{id}/lampiran/{idLampiran}', PengendaliPengajuan::class, 'unduhLampiran', $masuk);

    // Penanganan pengajuan oleh Admin
    // Laporan rekap PDF (Admin)
    $penghubung->daftarkan('GET', '/laporan', PengendaliLaporan::class, 'formulir', $admin);
    $penghubung->daftarkan('GET', '/laporan/unduh', PengendaliLaporan::class, 'unduhRekap', $admin);

    $penghubung->daftarkan('GET', '/admin/pengajuan', PengendaliAdminPengajuan::class, 'daftar', $admin);
    $penghubung->daftarkan('POST', '/admin/pengajuan/{id}/verifikasi', PengendaliAdminPengajuan::class, 'verifikasi', $adminPost);
    $penghubung->daftarkan('POST', '/admin/pengajuan/{id}/disposisi', PengendaliAdminPengajuan::class, 'disposisi', $adminPost);
    $penghubung->daftarkan('POST', '/admin/pengajuan/{id}/proses', PengendaliAdminPengajuan::class, 'proses', $adminPost);
    $penghubung->daftarkan('POST', '/admin/pengajuan/{id}/selesai', PengendaliAdminPengajuan::class, 'selesai', $adminPost);
    $penghubung->daftarkan('POST', '/admin/pengajuan/{id}/tolak', PengendaliAdminPengajuan::class, 'tolak', $adminPost);

    // API JSON untuk JavaScript (polling)
    $penghubung->daftarkan('GET', '/api/pengajuan/{id}/status', PengendaliApi::class, 'statusPengajuan', $masuk);
    $penghubung->daftarkan('GET', '/api/dashboard/statistik', PengendaliStatistik::class, 'tampilkan', $masuk);
    $penghubung->daftarkan('GET', '/api/notifikasi', PengendaliApi::class, 'notifikasiBaru', $masuk);
    $penghubung->daftarkan('GET', '/api/notifikasi/terbaru', PengendaliApi::class, 'notifikasiTerbaru', $masuk);
    $penghubung->daftarkan('POST', '/api/notifikasi/baca-semua', PengendaliApi::class, 'bacaSemuaNotifikasi', $masukPost);
    $penghubung->daftarkan('POST', '/api/notifikasi/{id}/baca', PengendaliApi::class, 'bacaNotifikasi', $masukPost);

    // Notifikasi (halaman)
    $penghubung->daftarkan('GET', '/notifikasi', PengendaliNotifikasi::class, 'daftar', $masuk);
    $penghubung->daftarkan('GET', '/notifikasi/{id}/buka', PengendaliNotifikasi::class, 'buka', $masuk);
    $penghubung->daftarkan('POST', '/notifikasi/baca-semua', PengendaliNotifikasi::class, 'bacaSemua', $masukPost);

    // Persetujuan oleh Dosen penyetuju
    $dosen = ['masuk', 'peran:dosen'];
    $dosenPost = ['csrf', 'masuk', 'peran:dosen'];
    $penghubung->daftarkan('GET', '/persetujuan', PengendaliPersetujuan::class, 'daftar', $dosen);
    $penghubung->daftarkan('POST', '/persetujuan/{id}/setuju', PengendaliPersetujuan::class, 'setuju', $dosenPost);
    $penghubung->daftarkan('POST', '/persetujuan/{id}/tolak', PengendaliPersetujuan::class, 'tolak', $dosenPost);
};
