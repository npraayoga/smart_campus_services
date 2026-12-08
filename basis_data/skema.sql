-- Skema basis data Smart Campus Service (MySQL 5.7+ / MariaDB 10.4+)
-- Impor ke basis data yang sudah dibuat (tidak membuat basis data baru, agar cocok dengan hosting bersama).

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS percobaan_login;
DROP TABLE IF EXISTS notifikasi;
DROP TABLE IF EXISTS lampiran;
DROP TABLE IF EXISTS riwayat_status;
DROP TABLE IF EXISTS pengajuan_layanan;
DROP TABLE IF EXISTS jenis_layanan;
DROP TABLE IF EXISTS pengguna;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE pengguna (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL,
    kata_sandi_hash VARCHAR(255) NOT NULL,
    peran ENUM('admin', 'dosen', 'mahasiswa') NOT NULL,
    nomor_induk VARCHAR(30) NULL,
    program_studi VARCHAR(80) NULL,
    no_telepon VARCHAR(20) NULL,
    aktif TINYINT(1) NOT NULL DEFAULT 1,
    dibuat_pada DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_pengguna_email (email),
    UNIQUE KEY uq_pengguna_nomor_induk (nomor_induk),
    KEY idx_pengguna_peran (peran)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE jenis_layanan (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    kategori ENUM('akademik', 'non_akademik') NOT NULL,
    deskripsi TEXT NULL,
    perlu_persetujuan_dosen TINYINT(1) NOT NULL DEFAULT 0,
    aktif TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE pengajuan_layanan (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    kode_tiket VARCHAR(20) NOT NULL,
    pengaju_id INT UNSIGNED NOT NULL,
    jenis_layanan_id INT UNSIGNED NOT NULL,
    dosen_penyetuju_id INT UNSIGNED NULL,
    penangan_id INT UNSIGNED NULL,
    judul VARCHAR(150) NOT NULL,
    deskripsi TEXT NOT NULL,
    status ENUM('diajukan', 'diverifikasi', 'menunggu_persetujuan', 'diproses', 'selesai', 'ditolak', 'dibatalkan')
        NOT NULL DEFAULT 'diajukan',
    catatan_akhir TEXT NULL,
    dibuat_pada DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    diperbarui_pada DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    selesai_pada DATETIME NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_pengajuan_kode_tiket (kode_tiket),
    KEY idx_pengajuan_status (status),
    KEY idx_pengajuan_pengaju (pengaju_id),
    KEY idx_pengajuan_dosen (dosen_penyetuju_id),
    KEY idx_pengajuan_dibuat_pada (dibuat_pada),
    KEY idx_pengajuan_jenis (jenis_layanan_id),
    CONSTRAINT fk_pengajuan_pengaju FOREIGN KEY (pengaju_id) REFERENCES pengguna (id),
    CONSTRAINT fk_pengajuan_jenis FOREIGN KEY (jenis_layanan_id) REFERENCES jenis_layanan (id),
    CONSTRAINT fk_pengajuan_dosen FOREIGN KEY (dosen_penyetuju_id) REFERENCES pengguna (id),
    CONSTRAINT fk_pengajuan_penangan FOREIGN KEY (penangan_id) REFERENCES pengguna (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE riwayat_status (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    pengajuan_id INT UNSIGNED NOT NULL,
    diubah_oleh INT UNSIGNED NOT NULL,
    status_lama VARCHAR(30) NULL,
    status_baru VARCHAR(30) NOT NULL,
    catatan TEXT NULL,
    dibuat_pada DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_riwayat_pengajuan (pengajuan_id, id),
    CONSTRAINT fk_riwayat_pengajuan FOREIGN KEY (pengajuan_id) REFERENCES pengajuan_layanan (id) ON DELETE CASCADE,
    CONSTRAINT fk_riwayat_pengguna FOREIGN KEY (diubah_oleh) REFERENCES pengguna (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE lampiran (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    pengajuan_id INT UNSIGNED NOT NULL,
    nama_berkas VARCHAR(150) NOT NULL,
    jalur_berkas VARCHAR(255) NOT NULL,
    ukuran INT UNSIGNED NOT NULL,
    tipe_mime VARCHAR(80) NOT NULL,
    PRIMARY KEY (id),
    KEY idx_lampiran_pengajuan (pengajuan_id),
    CONSTRAINT fk_lampiran_pengajuan FOREIGN KEY (pengajuan_id) REFERENCES pengajuan_layanan (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE notifikasi (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    pengguna_id INT UNSIGNED NOT NULL,
    pengajuan_id INT UNSIGNED NULL,
    judul VARCHAR(120) NOT NULL,
    pesan VARCHAR(255) NOT NULL,
    sudah_dibaca TINYINT(1) NOT NULL DEFAULT 0,
    dibuat_pada DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_notifikasi_pengguna (pengguna_id, sudah_dibaca, id),
    CONSTRAINT fk_notifikasi_pengguna FOREIGN KEY (pengguna_id) REFERENCES pengguna (id) ON DELETE CASCADE,
    CONSTRAINT fk_notifikasi_pengajuan FOREIGN KEY (pengajuan_id) REFERENCES pengajuan_layanan (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE percobaan_login (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    email VARCHAR(120) NOT NULL,
    alamat_ip VARCHAR(45) NOT NULL,
    dibuat_pada DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_percobaan_login (email, alamat_ip, dibuat_pada)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
