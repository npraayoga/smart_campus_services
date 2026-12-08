# Smart Campus Service

Aplikasi web layanan kampus terintegrasi. Mahasiswa dan dosen mengajukan layanan (surat keterangan, permohonan data, keluhan, peminjaman ruangan), Admin memverifikasi dan memprosesnya, dan pengaju melacak status secara langsung, menerima notifikasi, serta melihat dashboard statistik. Admin dapat mengekspor laporan PDF.

Tugas Akhir mata kuliah **Pemrograman Web Lanjut**, Universitas 17 Agustus 1945 Surabaya, Semester Gasal 2026/2027.

## Fitur

| Kebutuhan soal | Yang tersedia |
|---|---|
| a. Autentikasi dan RBAC | Registrasi mahasiswa, login, logout, tiga peran (Admin, Dosen, Mahasiswa), pembatasan akses di server pada setiap rute, kelola pengguna oleh Admin, profil dan ubah kata sandi |
| b. Pengajuan layanan | Kelola jenis layanan, formulir pengajuan dengan lampiran (PDF/JPG/PNG, maks. 3 berkas, 2 MB), nomor tiket otomatis, daftar, detail, dan pembatalan |
| c. Tracking status | Alur status dengan aturan transisi di domain (Diajukan, Diverifikasi, Menunggu Persetujuan, Diproses, Selesai, Ditolak, Dibatalkan), stepper, linimasa riwayat, dan pembaruan otomatis tanpa memuat ulang halaman |
| d. Notifikasi dan dashboard | Notifikasi otomatis, ikon lonceng dengan penghitung, toast, daftar dan tandai dibaca (JavaScript, polling 10 detik); dashboard statistik per peran dengan grafik Chart.js |
| e. Ekspor PDF | Laporan rekap berfilter (periode, status, jenis layanan) dan bukti pengajuan per tiket, dibuat dengan FPDF di server |

Persetujuan dosen untuk jenis layanan tertentu, riwayat status lengkap, pembatasan percobaan login, dan antarmuka ramah semua usia (huruf besar, kontras tinggi, dapat dioperasikan dengan keyboard, nyaman di layar HP 360px) ikut tersedia.

## Teknologi

- HTML, CSS, JavaScript murni (tanpa framework)
- PHP 8.1 atau lebih baru, MySQL/MariaDB lewat PDO
- Chart.js 4.6.3 (grafik) dan FPDF 1.9.0 (PDF), keduanya dipasang **lokal** tanpa CDN dan tanpa Composer saat produksi

## Arsitektur

Clean Architecture empat lapis. Dependensi hanya mengarah ke dalam: **Presentasi → Aplikasi → Domain ← Infrastruktur**.

| Lapisan | Isi |
|---|---|
| `Domain` | Entitas, enum status dan peran, antarmuka repositori, pengecualian domain (PHP murni) |
| `Aplikasi` | Use case (satu class, satu method `jalankan()`), kontrak/port, objek data, validasi |
| `Infrastruktur` | Repositori MySQL, sesi, keamanan, penyimpanan berkas, pembuat PDF, konfigurasi, dan `Wadah.php` (satu-satunya tempat merakit objek) |
| `Presentasi` | Pengendali tipis, perantara (autentikasi, otorisasi, CSRF), rute, dan tampilan |

Prinsip yang dipegang: SRP, penamaan Bahasa Indonesia, query SQL hanya di repositori, aturan bisnis hanya di Domain/Aplikasi. Diagram ada di [`dokumentasi/uml/`](dokumentasi/uml/).

## Struktur folder

```
smart-campus-services/
├── publik/            # satu-satunya folder yang dilayani web: index.php, aset/ (css, js, pustaka)
├── src/               # Domain, Aplikasi, Infrastruktur, Presentasi
├── basis_data/        # skema.sql, data_awal.sql
├── penyimpanan/       # unggahan/ dan log/ (di luar publik, tidak masuk Git)
├── dokumentasi/       # panduan instalasi, panduan penggunaan, daftar uji, diagram UML
├── PRD.md             # kebutuhan produk
├── CLAUDE.md          # aturan pengembangan
├── .env.contoh        # contoh konfigurasi (salin menjadi .env)
└── .htaccess          # mengarahkan semua permintaan ke publik/index.php
```

## Mulai cepat (lokal dengan Laragon)

1. Letakkan folder proyek di `C:\laragon\www\smart-campus-services` (Laragon otomatis membuat alamat `http://smart-campus-services.test`).
2. Buat basis data `smart_campus_services` di phpMyAdmin, lalu impor `basis_data/skema.sql` dan `basis_data/data_awal.sql`.
3. Salin `.env.contoh` menjadi `.env` (nilai bawaan sudah cocok untuk Laragon).
4. Buka `http://smart-campus-services.test` dan masuk dengan akun contoh di bawah.

Langkah rinci, termasuk **hosting di InfinityFree**, ada di [`dokumentasi/panduan_instalasi.md`](dokumentasi/panduan_instalasi.md).

## Akun contoh

Semua akun contoh memakai kata sandi **`Rahasia123`**.

| Peran | Email | Keterangan |
|---|---|---|
| Admin | `admin@kampus.test` | Mengelola pengguna, jenis layanan, pengajuan, dan laporan |
| Dosen | `dosen1@kampus.test` | Dr. Budi Santoso, M.T. (punya satu pengajuan menunggu persetujuan) |
| Dosen | `dosen2@kampus.test` | Dra. Siti Rahmawati, M.Si. |
| Mahasiswa | `mahasiswa1@kampus.test` | Andi Pratama |
| Mahasiswa | `mahasiswa2@kampus.test` | Rina Kusuma |
| Mahasiswa | `mahasiswa3@kampus.test` | Dewi Lestari |

Data awal juga berisi 8 jenis layanan dan 10 pengajuan dengan status beragam agar dashboard tidak kosong saat didemokan. **Ganti kata sandi akun contoh sebelum aplikasi dipublikasikan.**

## Dokumentasi

- [Panduan instalasi dan deploy](dokumentasi/panduan_instalasi.md)
- [Panduan penggunaan aplikasi](dokumentasi/panduan_penggunaan.md) (login, alur tiap peran, skenario demo)
- [Daftar uji manual dan hasilnya](dokumentasi/daftar_uji_manual.md)
- [PRD.md](PRD.md) dan [diagram UML](dokumentasi/uml/)

## Asumsi dan keputusan desain

PRD memberi ruang pada beberapa hal; pilihan yang diambil (paling sederhana yang memenuhi kebutuhan):

1. **Registrasi publik hanya untuk Mahasiswa.** Akun Dosen dan Admin dibuat oleh Admin lewat menu Kelola Pengguna. Setelah mendaftar, pengguna diarahkan ke halaman login (tidak otomatis masuk).
2. **Satu dosen penyetuju per pengajuan**, ditunjuk Admin saat disposisi. Dosen hanya melihat pengajuan yang ditugaskan kepadanya, dan tidak dapat mencetak bukti pengajuan milik orang lain.
3. **Jenis layanan tanpa persetujuan dosen** tetap melewati langkah "Mulai proses" terpisah (Diverifikasi, Diproses, Selesai). Setelah dosen menyetujui, status langsung menjadi Diproses.
4. **Pembatalan** hanya oleh pengaju dan hanya saat status Diajukan. Pembatalan tidak mengirim notifikasi karena dilakukan sendiri oleh pengaju.
5. **Notifikasi dibuat dalam transaksi yang sama dengan perubahan status**, dan pelaku tidak diberi notifikasi atas tindakannya sendiri.
6. **Nomor tiket** berformat `SCS-TTTTBB-NNNN` (tahun, bulan, urutan). Kemungkinan bentrok pada pengajuan serentak sangat kecil dan tidak ditangani dengan percobaan ulang otomatis.
7. **Sesi hanya menyimpan id pengguna.** Peran dan status aktif dimuat ulang pada setiap permintaan, sehingga penonaktifan akun langsung berlaku.
8. **Polling, bukan WebSocket**, karena hosting gratis tidak mendukung proses panjang: status 5 detik, notifikasi 10 detik, dashboard 30 detik. Semuanya dijeda saat tab tersembunyi dan melambat otomatis bila server gagal, untuk menghemat batas hit harian InfinityFree.
9. **Laporan PDF** difilter berdasarkan tanggal pengajuan dibuat, dibatasi 1000 baris, dan memakai font standar FPDF (karakter di luar Windows-1252, misalnya emoji, tercetak sebagai `?`). Nama fakultas pada kop dapat diatur lewat `KAMPUS_FAKULTAS` di `.env` (bawaan: Fakultas Teknik).
10. **Pembatasan login:** 5 kali gagal dalam 15 menit untuk satu akun menutup percobaan berikutnya sementara.
11. **Daftar Jenis Layanan Admin tidak dipaginasi** karena jumlahnya kecil.
12. **Lampiran** divalidasi dari isi berkas (bukan hanya ekstensi), disimpan di `penyimpanan/unggahan/` dan hanya dapat diunduh lewat rute yang memeriksa hak akses.

## Keamanan

Query memakai PDO prepared statement; kata sandi disimpan dengan `password_hash`; token CSRF pada setiap form POST dan permintaan API pengubah data; semua keluaran di-escape; peran diperiksa di server pada setiap rute; berkas unggahan divalidasi dan disimpan di luar `publik/`; `src/`, `penyimpanan/`, dan `.env` tidak dapat diakses dari web; `.env` tidak masuk Git.

## Lisensi pihak ketiga

- [Chart.js](https://www.chartjs.org) 4.6.3 (MIT), di `publik/aset/pustaka/`
- [FPDF](http://www.fpdf.org) 1.9.0 (lisensi bebas pakai, lihat `src/Infrastruktur/Pdf/Fpdf/license.txt`)
