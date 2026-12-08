-- Data awal Smart Campus Service. Jalankan setelah skema.sql.
-- Semua akun contoh memakai kata sandi: Rahasia123  (WAJIB diganti di produksi).

SET NAMES utf8mb4;

INSERT INTO pengguna (id, nama_lengkap, email, kata_sandi_hash, peran, nomor_induk, program_studi, no_telepon, aktif, dibuat_pada) VALUES
(1, 'Administrator Kampus', 'admin@kampus.test',     '$2y$10$vmh1hz8riUiYc6NhqmhEauCPQlFpsUi4riZYxNRAqZ/.2wv2jT/Km', 'admin',     NULL,         NULL,                '081200000001', 1, '2026-07-01 08:00:00'),
(2, 'Dr. Budi Santoso, M.T.', 'dosen1@kampus.test', '$2y$10$vmh1hz8riUiYc6NhqmhEauCPQlFpsUi4riZYxNRAqZ/.2wv2jT/Km', 'dosen',     '0710058801', 'Teknik Informatika', '081200000002', 1, '2026-07-01 08:05:00'),
(3, 'Dra. Siti Rahmawati, M.Si.', 'dosen2@kampus.test', '$2y$10$vmh1hz8riUiYc6NhqmhEauCPQlFpsUi4riZYxNRAqZ/.2wv2jT/Km', 'dosen', '0715067502', 'Sistem Informasi',   '081200000003', 1, '2026-07-01 08:10:00'),
(4, 'Andi Pratama',   'mahasiswa1@kampus.test',     '$2y$10$vmh1hz8riUiYc6NhqmhEauCPQlFpsUi4riZYxNRAqZ/.2wv2jT/Km', 'mahasiswa', '1462200001', 'Teknik Informatika', '081200000004', 1, '2026-07-15 09:00:00'),
(5, 'Rina Kusuma',    'mahasiswa2@kampus.test',     '$2y$10$vmh1hz8riUiYc6NhqmhEauCPQlFpsUi4riZYxNRAqZ/.2wv2jT/Km', 'mahasiswa', '1462200002', 'Sistem Informasi',   '081200000005', 1, '2026-07-15 09:10:00'),
(6, 'Dewi Lestari',   'mahasiswa3@kampus.test',     '$2y$10$vmh1hz8riUiYc6NhqmhEauCPQlFpsUi4riZYxNRAqZ/.2wv2jT/Km', 'mahasiswa', '1462200003', 'Teknik Informatika', '081200000006', 1, '2026-07-15 09:20:00');

INSERT INTO jenis_layanan (id, nama, kategori, deskripsi, perlu_persetujuan_dosen, aktif) VALUES
(1, 'Surat Keterangan Aktif Kuliah',            'akademik',     'Surat keterangan bahwa Anda tercatat sebagai mahasiswa aktif.', 1, 1),
(2, 'Surat Pengantar Penelitian atau KP',       'akademik',     'Surat pengantar untuk penelitian atau kerja praktik di instansi luar.', 1, 1),
(3, 'Permohonan Data Nilai atau Transkrip',     'akademik',     'Permintaan salinan data nilai atau transkrip akademik.', 0, 1),
(4, 'Permohonan Cuti Akademik',                 'akademik',     'Pengajuan cuti kuliah pada semester berjalan.', 1, 1),
(5, 'Keluhan Fasilitas Kampus',                 'non_akademik', 'Laporan kerusakan atau kekurangan fasilitas kampus.', 0, 1),
(6, 'Keluhan Layanan Administrasi',             'non_akademik', 'Keluhan terhadap pelayanan bagian administrasi.', 0, 1),
(7, 'Permohonan Peminjaman Ruangan',            'non_akademik', 'Peminjaman ruang kelas, aula, atau laboratorium untuk kegiatan.', 0, 1),
(8, 'Permohonan Data Keuangan atau Keluhan Biaya (UKT)', 'non_akademik', 'Permintaan rincian biaya atau keluhan terkait UKT.', 0, 1);

INSERT INTO pengajuan_layanan (id, kode_tiket, pengaju_id, jenis_layanan_id, dosen_penyetuju_id, penangan_id, judul, deskripsi, status, catatan_akhir, dibuat_pada, diperbarui_pada, selesai_pada) VALUES
(1,  'SCS-202608-0001', 4, 1, 2,    1,    'Surat aktif kuliah untuk beasiswa',      'Diperlukan untuk melengkapi berkas beasiswa semester ini.',          'selesai',              'Surat dapat diambil di ruang administrasi.', '2026-08-05 09:00:00', '2026-08-08 14:00:00', '2026-08-08 14:00:00'),
(2,  'SCS-202609-0001', 5, 3, NULL, 1,    'Transkrip nilai semester 1 sampai 4',    'Untuk keperluan pendaftaran magang.',                                'selesai',              'Transkrip telah dikirim ke akun Anda.',      '2026-09-10 10:00:00', '2026-09-12 11:00:00', '2026-09-12 11:00:00'),
(3,  'SCS-202610-0001', 6, 5, NULL, 1,    'AC ruang kelas B203 rusak',              'Pendingin ruangan tidak berfungsi sejak dua minggu lalu.',           'ditolak',              'Laporan duplikat, sudah ditangani pada tiket lain.', '2026-10-03 08:30:00', '2026-10-04 09:00:00', NULL),
(4,  'SCS-202610-0002', 4, 2, 3,    1,    'Pengantar penelitian ke PT Mitra Digital','Penelitian tugas akhir tentang sistem informasi layanan.',          'selesai',              'Surat pengantar sudah diterbitkan.',         '2026-10-15 09:30:00', '2026-10-20 15:00:00', '2026-10-20 15:00:00'),
(5,  'SCS-202611-0001', 5, 4, 2,    1,    'Cuti akademik semester genap',           'Mengajukan cuti karena alasan kesehatan.',                           'menunggu_persetujuan', NULL,                                         '2026-11-10 10:15:00', '2026-11-11 08:00:00', NULL),
(6,  'SCS-202611-0002', 6, 6, NULL, 1,    'Antrean layanan administrasi terlalu lama','Antrean pengurusan berkas mencapai tiga jam.',                     'diproses',             NULL,                                         '2026-11-18 13:00:00', '2026-11-19 09:00:00', NULL),
(7,  'SCS-202612-0001', 4, 7, NULL, 1,    'Peminjaman aula untuk seminar himpunan', 'Seminar sehari pada pekan depan, sekitar 80 peserta.',               'diverifikasi',         NULL,                                         '2026-12-02 09:00:00', '2026-12-03 10:00:00', NULL),
(8,  'SCS-202612-0002', 5, 8, NULL, NULL, 'Rincian biaya UKT semester ganjil',      'Mohon rincian komponen UKT yang dibayarkan.',                        'diajukan',             NULL,                                         '2026-12-06 11:00:00', '2026-12-06 11:00:00', NULL),
(9,  'SCS-202612-0003', 6, 5, NULL, NULL, 'Lampu koridor lantai 2 mati',            'Lampu koridor gedung A lantai 2 mati.',                              'dibatalkan',           NULL,                                         '2026-12-04 15:00:00', '2026-12-04 15:30:00', NULL),
(10, 'SCS-202612-0004', 2, 3, NULL, NULL, 'Data nilai mahasiswa bimbingan',         'Permohonan rekap nilai mahasiswa bimbingan akademik.',               'diajukan',             NULL,                                         '2026-12-07 08:45:00', '2026-12-07 08:45:00', NULL);

INSERT INTO riwayat_status (pengajuan_id, diubah_oleh, status_lama, status_baru, catatan, dibuat_pada) VALUES
(1, 4, NULL,                   'diajukan',             'Pengajuan dibuat.',                 '2026-08-05 09:00:00'),
(1, 1, 'diajukan',             'diverifikasi',         'Berkas lengkap.',                   '2026-08-05 13:00:00'),
(1, 1, 'diverifikasi',         'menunggu_persetujuan', 'Didisposisikan ke Dr. Budi Santoso.', '2026-08-06 09:00:00'),
(1, 2, 'menunggu_persetujuan', 'diproses',             'Disetujui.',                        '2026-08-07 10:00:00'),
(1, 1, 'diproses',             'selesai',              'Surat dapat diambil di ruang administrasi.', '2026-08-08 14:00:00'),
(2, 5, NULL,                   'diajukan',             'Pengajuan dibuat.',                 '2026-09-10 10:00:00'),
(2, 1, 'diajukan',             'diverifikasi',         'Berkas lengkap.',                   '2026-09-10 14:00:00'),
(2, 1, 'diverifikasi',         'diproses',             NULL,                                '2026-09-11 09:00:00'),
(2, 1, 'diproses',             'selesai',              'Transkrip telah dikirim ke akun Anda.', '2026-09-12 11:00:00'),
(3, 6, NULL,                   'diajukan',             'Pengajuan dibuat.',                 '2026-10-03 08:30:00'),
(3, 1, 'diajukan',             'ditolak',              'Laporan duplikat, sudah ditangani pada tiket lain.', '2026-10-04 09:00:00'),
(4, 4, NULL,                   'diajukan',             'Pengajuan dibuat.',                 '2026-10-15 09:30:00'),
(4, 1, 'diajukan',             'diverifikasi',         'Berkas lengkap.',                   '2026-10-16 09:00:00'),
(4, 1, 'diverifikasi',         'menunggu_persetujuan', 'Didisposisikan ke Dra. Siti Rahmawati.', '2026-10-16 10:00:00'),
(4, 3, 'menunggu_persetujuan', 'diproses',             'Disetujui.',                        '2026-10-18 11:00:00'),
(4, 1, 'diproses',             'selesai',              'Surat pengantar sudah diterbitkan.', '2026-10-20 15:00:00'),
(5, 5, NULL,                   'diajukan',             'Pengajuan dibuat.',                 '2026-11-10 10:15:00'),
(5, 1, 'diajukan',             'diverifikasi',         'Berkas lengkap.',                   '2026-11-10 15:00:00'),
(5, 1, 'diverifikasi',         'menunggu_persetujuan', 'Didisposisikan ke Dr. Budi Santoso.', '2026-11-11 08:00:00'),
(6, 6, NULL,                   'diajukan',             'Pengajuan dibuat.',                 '2026-11-18 13:00:00'),
(6, 1, 'diajukan',             'diverifikasi',         NULL,                                '2026-11-18 16:00:00'),
(6, 1, 'diverifikasi',         'diproses',             'Sedang ditindaklanjuti kepala bagian.', '2026-11-19 09:00:00'),
(7, 4, NULL,                   'diajukan',             'Pengajuan dibuat.',                 '2026-12-02 09:00:00'),
(7, 1, 'diajukan',             'diverifikasi',         'Menunggu jadwal aula.',             '2026-12-03 10:00:00'),
(8, 5, NULL,                   'diajukan',             'Pengajuan dibuat.',                 '2026-12-06 11:00:00'),
(9, 6, NULL,                   'diajukan',             'Pengajuan dibuat.',                 '2026-12-04 15:00:00'),
(9, 6, 'diajukan',             'dibatalkan',           'Dibatalkan oleh pengaju.',          '2026-12-04 15:30:00'),
(10, 2, NULL,                  'diajukan',             'Pengajuan dibuat.',                 '2026-12-07 08:45:00');

INSERT INTO notifikasi (pengguna_id, pengajuan_id, judul, pesan, sudah_dibaca, dibuat_pada) VALUES
(1, 8,  'Pengajuan baru',          'Rina Kusuma mengajukan "Rincian biaya UKT semester ganjil".', 0, '2026-12-06 11:00:00'),
(1, 10, 'Pengajuan baru',          'Dr. Budi Santoso, M.T. mengajukan "Data nilai mahasiswa bimbingan".', 0, '2026-12-07 08:45:00'),
(2, 5,  'Menunggu persetujuan',    'Pengajuan SCS-202611-0001 menunggu persetujuan Anda.', 0, '2026-11-11 08:00:00'),
(4, 7,  'Status diperbarui',       'Pengajuan SCS-202612-0001 kini berstatus Diverifikasi.', 0, '2026-12-03 10:00:00'),
(6, 6,  'Status diperbarui',       'Pengajuan SCS-202611-0002 kini berstatus Diproses.', 1, '2026-11-19 09:00:00');
