<?php

declare(strict_types=1);

namespace Presentasi\Tampilan;

/**
 * Daftar menu sidebar menurut peran. Hanya untuk tampilan; hak akses tetap diperiksa di server per rute.
 */
final class MenuNavigasi
{
    /**
     * @return list<array{kunci: string, label: string, alamat: string, ikon: string}>
     */
    public static function untukPeran(string $peran): array
    {
        $dashboard = self::butir('dashboard', 'Dashboard', '/dashboard', 'dashboard');
        $notifikasi = self::butir('notifikasi', 'Notifikasi', '/notifikasi', 'notifikasi');

        return match ($peran) {
            'admin' => [
                $dashboard,
                self::butir('admin-pengajuan', 'Semua Pengajuan', '/admin/pengajuan', 'daftar-pengajuan'),
                self::butir('admin-pengguna', 'Kelola Pengguna', '/admin/pengguna', 'pengguna'),
                self::butir('admin-jenis-layanan', 'Jenis Layanan', '/admin/jenis-layanan', 'jenis-layanan'),
                self::butir('laporan', 'Laporan', '/laporan', 'laporan'),
                $notifikasi,
            ],
            'dosen' => [
                $dashboard,
                self::butir('persetujuan', 'Persetujuan', '/persetujuan', 'persetujuan'),
                self::butir('pengajuan-buat', 'Ajukan Layanan', '/pengajuan/buat', 'ajukan'),
                self::butir('pengajuan', 'Status Layanan Saya', '/pengajuan', 'daftar-pengajuan'),
                $notifikasi,
            ],
            default => [
                $dashboard,
                self::butir('pengajuan-buat', 'Ajukan Layanan', '/pengajuan/buat', 'ajukan'),
                self::butir('pengajuan', 'Status Layanan Saya', '/pengajuan', 'daftar-pengajuan'),
                $notifikasi,
            ],
        };
    }

    public static function labelPeran(string $peran): string
    {
        return match ($peran) {
            'admin' => 'Administrator',
            'dosen' => 'Dosen',
            default => 'Mahasiswa',
        };
    }

    /** @return array{kunci: string, label: string, alamat: string, ikon: string} */
    private static function butir(string $kunci, string $label, string $alamat, string $ikon): array
    {
        return ['kunci' => $kunci, 'label' => $label, 'alamat' => $alamat, 'ikon' => $ikon];
    }
}
