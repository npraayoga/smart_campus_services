# PRD — Smart Campus Service

Aplikasi web layanan kampus terintegrasi. Tugas Akhir Pemrograman Web Lanjut, Soal 1 (bobot 30%).
Universitas 17 Agustus 1945 Surabaya, Semester Gasal 2026/2027.

Dokumen ini adalah sumber kebenaran untuk implementasi bersama Claude Code. Aturan penulisan kode ada di `CLAUDE.md`. Diagram UML ada di `dokumentasi/uml/`.

---

## 1. Ringkasan

**Smart Campus Service** adalah aplikasi web untuk mengelola layanan akademik dan non-akademik di kampus. Mahasiswa dan dosen mengajukan layanan (surat keterangan, permohonan data, keluhan, dan sejenisnya). Admin memverifikasi dan memprosesnya. Pengaju melacak status secara real-time, menerima notifikasi, dan melihat dashboard statistik. Admin mengekspor laporan PDF.

### Tujuan
1. Memenuhi seluruh fitur minimal soal (a sampai e).
2. Kode rapi: SRP dan Clean Architecture, penamaan Bahasa Indonesia.
3. Dapat dijalankan online (hosting) dengan URL aktif dan kode di GitHub.
4. Menghasilkan artefak: analisis kebutuhan, UML (use case, activity, class), dan dokumentasi instalasi.

### Bukan tujuan
Integrasi SIAKAD sungguhan, pembayaran, email/SMS/WhatsApp, aplikasi mobile native, multi-kampus, tanda tangan digital tersertifikasi.

### Pemetaan ke soal

| Soal | Fitur di PRD |
|---|---|
| a. Autentikasi dan manajemen hak akses | FR-01 sampai FR-05 |
| b. Pengajuan layanan | FR-10 sampai FR-14 |
| c. Tracking status real-time | FR-20 sampai FR-22 |
| d. Notifikasi (JavaScript) dan dashboard statistik | FR-30 sampai FR-35 |
| e. Ekspor laporan PDF dengan PHP | FR-40 sampai FR-42 |
| Output: UML, analisis, dokumentasi instalasi | Bagian 12 |

---

## 2. Peran dan Hak Akses

| Kemampuan | Mahasiswa | Dosen | Admin |
|---|:-:|:-:|:-:|
| Registrasi mandiri | Ya | Tidak (dibuat Admin) | Tidak (seed) |
| Login, ubah profil dan kata sandi | Ya | Ya | Ya |
| Ajukan layanan, lihat dan batalkan pengajuan sendiri | Ya | Ya | Tidak |
| Lacak status pengajuan | Milik sendiri | Milik sendiri dan yang disposisikan kepadanya | Semua |
| Setujui atau tolak pengajuan yang didisposisikan | Tidak | Ya | Tidak |
| Verifikasi, disposisi, proses, tandai selesai atau tolak | Tidak | Tidak | Ya |
| Dashboard statistik | Pribadi | Pribadi dan tugas persetujuan | Seluruh sistem |
| Cetak bukti pengajuan PDF | Milik sendiri | Milik sendiri | Semua |
| Ekspor laporan rekap PDF | Tidak | Tidak | Ya |
| Kelola pengguna dan jenis layanan | Tidak | Tidak | Ya |

Hak akses diperiksa di server (perantara otorisasi per rute) dan juga disembunyikan di menu.

---

## 3. Persyaratan Fungsional

Prioritas: **W** = wajib (langsung dari soal), **P** = pendukung (ringan, dikerjakan setelah semua W selesai).

### 3.1 Autentikasi dan Hak Akses (soal a)

| ID | Kebutuhan | Prio |
|---|---|:-:|
| FR-01 | Registrasi mandiri Mahasiswa: nama, NIM, program studi, email, kata sandi. Email dan NIM unik. | W |
| FR-02 | Login dengan email dan kata sandi. Kata sandi disimpan dengan `password_hash`. Sesi dibuat ulang (`session_regenerate_id`) setelah login. Akun nonaktif ditolak. | W |
| FR-03 | Logout menghancurkan sesi. | W |
| FR-04 | RBAC tiga peran. Mengakses rute yang bukan haknya menampilkan halaman 403. Pengguna belum login diarahkan ke login. | W |
| FR-05 | Admin mengelola pengguna: tambah (terutama Dosen), ubah, aktif atau nonaktif, reset kata sandi. | W |
| FR-06 | Pengguna mengubah profil dan kata sandi sendiri. | P |
| FR-07 | Pembatasan percobaan login: maksimal 5 gagal per 15 menit per email dan IP, lalu tahan sementara. | P |

### 3.2 Pengajuan Layanan (soal b)

| ID | Kebutuhan | Prio |
|---|---|:-:|
| FR-10 | Admin mengelola katalog **jenis layanan** (nama, kategori akademik atau non-akademik, deskripsi, apakah perlu persetujuan dosen, aktif). Data awal pada bagian 9. | W |
| FR-11 | Mahasiswa dan Dosen membuat pengajuan: pilih jenis layanan, isi judul dan deskripsi, lampiran opsional. Sistem membuat **nomor tiket** unik (format `SCS-YYYYMM-NNNN`) dan status awal **Diajukan**. | W |
| FR-12 | Daftar "Pengajuan Saya" dengan filter status dan jenis, pencarian judul atau tiket, dan paginasi. | W |
| FR-13 | Pengaju dapat membatalkan pengajuan selama status masih **Diajukan**. | W |
| FR-14 | Lampiran: PDF, JPG, PNG, maksimal 2 MB per berkas dan 3 berkas per pengajuan. Disimpan di luar `publik/` dan diunduh lewat rute yang memeriksa hak akses. | W |

### 3.3 Alur Status dan Tracking (soal c)

| ID | Kebutuhan | Prio |
|---|---|:-:|
| FR-20 | Admin mengelola pengajuan: lihat semua, verifikasi, disposisi ke Dosen (jika jenis layanan memerlukannya), proses, tandai selesai, atau tolak (alasan wajib). | W |
| FR-21 | Dosen penyetuju melihat pengajuan yang didisposisikan kepadanya, lalu menyetujui atau menolak (alasan wajib untuk penolakan). | W |
| FR-22 | Halaman detail pengajuan menampilkan **stepper status** dan **linimasa riwayat** (status, catatan, siapa, kapan). JavaScript memperbarui halaman otomatis setiap 5 detik lewat endpoint JSON (polling) tanpa reload. Polling berhenti saat status final atau tab tersembunyi. | W |
| FR-23 | Setiap perubahan status tercatat di tabel riwayat. Transisi tidak valid ditolak oleh aturan domain. | W |

Aturan transisi status (satu-satunya sumber kebenaran, diimplementasikan di enum `StatusPengajuan`):

```
DIAJUKAN ──► DIVERIFIKASI ──► MENUNGGU_PERSETUJUAN ──► DIPROSES ──► SELESAI
   │              │ │                   │                 │
   │              │ └─(tanpa persetujuan)─────────────────┘
   │              └──► DITOLAK ◄─────────┴─────────────────┘
   └──► DIBATALKAN (hanya oleh pengaju)  /  DIAJUKAN ──► DITOLAK (Admin)
```

Daftar transisi yang sah:
- DIAJUKAN → DIVERIFIKASI, DITOLAK, DIBATALKAN
- DIVERIFIKASI → MENUNGGU_PERSETUJUAN (jika jenis layanan perlu persetujuan dosen), DIPROSES (jika tidak), DITOLAK
- MENUNGGU_PERSETUJUAN → DIPROSES (dosen setuju), DITOLAK (dosen tolak)
- DIPROSES → SELESAI, DITOLAK
- SELESAI, DITOLAK, DIBATALKAN adalah status final.

### 3.4 Notifikasi dan Dashboard (soal d)

| ID | Kebutuhan | Prio |
|---|---|:-:|
| FR-30 | Notifikasi dibuat otomatis: pengajuan baru (ke Admin), disposisi (ke Dosen), setiap perubahan status (ke pengaju), keputusan dosen (ke Admin). | W |
| FR-31 | **JavaScript** memeriksa notifikasi baru setiap 10 detik (polling `fetch`), memperbarui angka pada ikon lonceng, dan menampilkan **toast** untuk notifikasi baru. | W |
| FR-32 | Menu lonceng membuka daftar notifikasi terbaru. Klik satu notifikasi membuka pengajuan terkait dan menandainya dibaca. Ada tombol "Tandai semua dibaca". | W |
| FR-33 | **Dashboard Admin**: total pengajuan, jumlah per status (kartu), grafik batang pengajuan per jenis layanan, grafik garis tren 6 bulan terakhir, rata-rata lama penyelesaian (hari), 5 pengajuan terbaru. | W |
| FR-34 | **Dashboard Mahasiswa dan Dosen**: jumlah pengajuan saya per status, pengajuan terakhir. Dosen juga melihat jumlah tugas persetujuan yang menunggu. | W |
| FR-35 | Grafik memakai Chart.js yang dipasang lokal. Dashboard diperbarui ulang datanya via JSON tanpa reload halaman. | P |

### 3.5 Ekspor PDF (soal e)

| ID | Kebutuhan | Prio |
|---|---|:-:|
| FR-40 | Admin mengekspor **laporan rekap pengajuan** ke PDF dengan filter periode tanggal, status, dan jenis layanan. Isi: kop (nama kampus dan fakultas), judul, periode filter, ringkasan jumlah per status, tabel daftar pengajuan (tiket, tanggal, pengaju, jenis, status), tanggal dan pencetak. Dibuat di server dengan PHP. | W |
| FR-41 | Pengaju mencetak **bukti pengajuan** PDF per tiket: nomor tiket, data pengaju, jenis, judul, tanggal, status saat ini. | W |
| FR-42 | Jika filter menghasilkan data kosong, tampilkan pesan, bukan PDF kosong. | W |

### 3.6 Fitur pendukung lain (ringan)

| ID | Kebutuhan | Prio |
|---|---|:-:|
| FR-50 | Pesan kesalahan dan sukses yang jelas dalam Bahasa Indonesia (alert pada halaman, bukan `alert()` bawaan browser). | P |
| FR-51 | Dialog konfirmasi untuk aksi penting (batalkan, tolak, nonaktifkan). | P |
| FR-52 | Halaman 403, 404, dan 500 yang ramah. | P |

Yang **tidak** dibuat: dark mode, login sosial, 2FA, email, chat, WebSocket, multi-bahasa, PWA, dan tanda tangan digital.

---

## 4. Persyaratan Non-Fungsional

| Aspek | Persyaratan |
|---|---|
| Keamanan | PDO prepared statement, `password_hash`, CSRF token, escape output, validasi berkas, cek peran server-side, cookie sesi `HttpOnly` dan `SameSite=Lax`, tidak ada kredensial di Git. |
| Real-time | Polling AJAX: status 5 detik, notifikasi 10 detik. Dipilih karena kompatibel dengan hosting PHP biasa. Cukup ringan: endpoint JSON memakai query berindeks. |
| Kinerja | Halaman utama termuat di bawah 2 detik pada hosting standar. Tabel diberi indeks pada kolom yang difilter. Semua daftar dipaginasi. |
| Responsif | Dapat dipakai di layar 360px sampai desktop. |
| Aksesibilitas | Ukuran huruf dasar 16px, kontras teks minimal 4.5:1, target sentuh minimal 44px, status memakai teks selain warna, navigasi keyboard dan fokus terlihat, label pada semua input. |
| Portabilitas | PHP 8.1+, MySQL 5.7+ atau MariaDB 10.4+, Apache dengan `mod_rewrite`. Berjalan di shared hosting (cPanel). |
| Pemeliharaan | SRP, Clean Architecture, penamaan Indonesia, README dan panduan instalasi. |

---

## 5. Arsitektur

Clean Architecture empat lapis. Dependensi mengarah ke dalam: **Presentasi → Aplikasi → Domain ← Infrastruktur**.

### Struktur folder

```
smart-campus-service/
├── publik/
│   ├── index.php                    # pintu masuk tunggal (front controller)
│   ├── .htaccess                    # rewrite semua rute ke index.php
│   └── aset/
│       ├── css/                     # dasar.css, komponen.css, halaman.css
│       ├── js/                      # pollingStatus.js, notifikasi.js, grafikDashboard.js,
│       │                            # dialogKonfirmasi.js, toast.js, klienApi.js
│       ├── pustaka/                 # chart.umd.min.js (lokal)
│       └── gambar/
├── src/
│   ├── Domain/
│   │   ├── Entitas/                 # Pengguna, JenisLayanan, PengajuanLayanan,
│   │   │                            # RiwayatStatus, Lampiran, Notifikasi
│   │   ├── NilaiEnum/               # PeranPengguna, StatusPengajuan, KategoriLayanan
│   │   ├── Repositori/              # RepositoriPengguna, RepositoriJenisLayanan,
│   │   │                            # RepositoriPengajuan, RepositoriRiwayatStatus,
│   │   │                            # RepositoriLampiran, RepositoriNotifikasi,
│   │   │                            # RepositoriStatistik   (semuanya interface)
│   │   └── Pengecualian/            # TransisiStatusTidakValid, AkunNonaktif, DataTidakDitemukan
│   ├── Aplikasi/
│   │   ├── KasusPenggunaan/
│   │   │   ├── Autentikasi/         # RegistrasiMahasiswa, LoginPengguna, LogoutPengguna, UbahKataSandi
│   │   │   ├── Pengguna/            # TambahPengguna, UbahPengguna, AturStatusAktifPengguna, ResetKataSandi
│   │   │   ├── JenisLayanan/        # TambahJenisLayanan, UbahJenisLayanan, AmbilJenisLayananAktif
│   │   │   ├── Pengajuan/           # AjukanLayanan, BatalkanPengajuan, AmbilDaftarPengajuan,
│   │   │   │                        # AmbilDetailPengajuan, VerifikasiPengajuan,
│   │   │   │                        # DisposisikanKeDosen, PutuskanPersetujuan,
│   │   │   │                        # ProsesPengajuan, SelesaikanPengajuan, TolakPengajuan
│   │   │   ├── Notifikasi/          # BuatNotifikasi, AmbilNotifikasiBaru, TandaiNotifikasiDibaca
│   │   │   ├── Dashboard/           # AmbilStatistikAdmin, AmbilStatistikPribadi
│   │   │   └── Laporan/             # SusunLaporanRekap, SusunBuktiPengajuan
│   │   ├── Kontrak/                 # PenghasilPdf, PenyimpananBerkas, PenghashKataSandi,
│   │   │                            # PengelolaSesi, PembuatKodeTiket
│   │   └── Data/                    # objek data masuk/keluar: DataPengajuanBaru, FilterLaporan, dst.
│   ├── Infrastruktur/
│   │   ├── BasisData/               # Koneksi.php (PDO)
│   │   ├── Repositori/              # implementasi MySQL dari tiap interface Domain
│   │   ├── Pdf/                     # PenghasilPdfFpdf (+ templat laporan)
│   │   ├── Berkas/                  # PenyimpananBerkasLokal
│   │   ├── Keamanan/                # PenghashKataSandiBawaan, PengelolaSesiPhp, TokenCsrf,
│   │   │                            # PembatasPercobaanLogin
│   │   └── Konfigurasi/             # Konfigurasi.php (baca .env), Wadah.php (perakit objek)
│   └── Presentasi/
│       ├── Pengendali/              # PengendaliAutentikasi, PengendaliDashboard, PengendaliPengajuan,
│       │                            # PengendaliPersetujuan, PengendaliAdminPengajuan,
│       │                            # PengendaliPengguna, PengendaliJenisLayanan,
│       │                            # PengendaliLaporan, PengendaliProfil, PengendaliApi
│       ├── Perantara/               # PerantaraAutentikasi, PerantaraOtorisasi, PerantaraCsrf
│       ├── Rute/                    # Penghubung.php, daftar rute (web.php, api.php)
│       └── Tampilan/                # tata_letak/, halaman/, komponen/ (templat PHP)
├── basis_data/                      # skema.sql, data_awal.sql
├── penyimpanan/                     # unggahan/, log/  (di luar publik, di-ignore Git)
├── dokumentasi/                     # analisis, uml/, panduan_instalasi.md
├── composer.json                    # autoload PSR-4: namespace Domain, Aplikasi, Infrastruktur, Presentasi => src/<Lapisan>/
├── .env.contoh
├── .gitignore
└── README.md
```

Namespace mengikuti folder (PSR-4), misalnya `Domain\Entitas\Pengguna`, `Aplikasi\KasusPenggunaan\Pengajuan\AjukanLayanan`, `Infrastruktur\Repositori\RepositoriPengajuanMySQL`.

### Prinsip penting
- Controller tipis: validasi bentuk input, panggil satu use case, pilih tampilan atau JSON.
- Satu use case = satu class dengan method `jalankan()`.
- Interface repositori hidup di Domain. Implementasi MySQL hidup di Infrastruktur.
- `Wadah.php` merakit semua objek di satu tempat. Tidak ada `new` Infrastruktur di dalam use case.
- Aturan transisi status berada di `StatusPengajuan::bolehBerpindahKe()` dan dipakai oleh `PengajuanLayanan::ubahStatus()`.
- Pembuatan notifikasi dipanggil dari use case yang mengubah status (lewat `BuatNotifikasi`), bukan dari controller.

---

## 6. Model Data

Mesin InnoDB, charset `utf8mb4`. Waktu disimpan dalam `DATETIME` (zona waktu Asia/Jakarta di konfigurasi).

**pengguna**: `id` PK, `nama_lengkap`, `email` UNIQUE, `kata_sandi_hash`, `peran` ENUM(admin, dosen, mahasiswa), `nomor_induk` (NIM atau NIDN, UNIQUE bila terisi), `program_studi`, `no_telepon`, `aktif` TINYINT, `dibuat_pada`.

**jenis_layanan**: `id` PK, `nama`, `kategori` ENUM(akademik, non_akademik), `deskripsi`, `perlu_persetujuan_dosen` TINYINT, `aktif` TINYINT.

**pengajuan_layanan**: `id` PK, `kode_tiket` UNIQUE, `pengaju_id` FK pengguna, `jenis_layanan_id` FK, `dosen_penyetuju_id` FK pengguna NULL, `penangan_id` FK pengguna NULL, `judul`, `deskripsi`, `status` ENUM(diajukan, diverifikasi, menunggu_persetujuan, diproses, selesai, ditolak, dibatalkan), `catatan_akhir` NULL, `dibuat_pada`, `diperbarui_pada`, `selesai_pada` NULL. Indeks: `status`, `pengaju_id`, `dosen_penyetuju_id`, `dibuat_pada`.

**riwayat_status**: `id` PK, `pengajuan_id` FK, `diubah_oleh` FK pengguna, `status_lama` NULL, `status_baru`, `catatan` NULL, `dibuat_pada`.

**lampiran**: `id` PK, `pengajuan_id` FK, `nama_berkas`, `jalur_berkas`, `ukuran`, `tipe_mime`.

**notifikasi**: `id` PK, `pengguna_id` FK, `pengajuan_id` FK NULL, `judul`, `pesan`, `sudah_dibaca` TINYINT, `dibuat_pada`. Indeks gabungan: (`pengguna_id`, `sudah_dibaca`, `id`).

**percobaan_login** (untuk FR-07): `id`, `email`, `alamat_ip`, `dibuat_pada`.

Diagram ERD ada di `dokumentasi/uml/04_erd.png`.

---

## 7. Rute dan Endpoint

### Halaman (server-rendered)

| Metode | Rute | Peran | Keterangan |
|---|---|---|---|
| GET | `/masuk`, `/daftar` | Tamu | Login dan registrasi mahasiswa |
| POST | `/masuk`, `/daftar`, `/keluar` | Tamu / Semua | |
| GET | `/dashboard` | Semua | Isi sesuai peran |
| GET | `/pengajuan`, `/pengajuan/buat`, `/pengajuan/{id}` | Mahasiswa, Dosen (detail juga Admin) | Daftar, formulir, detail dan tracking |
| POST | `/pengajuan`, `/pengajuan/{id}/batal` | Mahasiswa, Dosen | |
| GET | `/pengajuan/{id}/lampiran/{idLampiran}` | Pemilik, penyetuju, Admin | Unduh lampiran |
| GET | `/admin/pengajuan` | Admin | Semua pengajuan, filter |
| POST | `/admin/pengajuan/{id}/verifikasi`, `/disposisi`, `/proses`, `/selesai`, `/tolak` | Admin | |
| GET | `/persetujuan` | Dosen | Tugas persetujuan |
| POST | `/persetujuan/{id}/setuju`, `/persetujuan/{id}/tolak` | Dosen | |
| GET/POST | `/admin/pengguna`, `/admin/jenis-layanan` (+ tambah, ubah) | Admin | |
| GET | `/laporan`, `/laporan/unduh` | Admin | Filter lalu unduh PDF |
| GET | `/pengajuan/{id}/bukti` | Pemilik, Admin | Bukti PDF |
| GET/POST | `/profil` | Semua | |

### API JSON (dipakai JavaScript)

| Metode | Rute | Keterangan |
|---|---|---|
| GET | `/api/pengajuan/{id}/status` | Status terbaru dan riwayat (polling 5 detik) |
| GET | `/api/notifikasi?setelah={idTerakhir}` | Notifikasi baru dan jumlah belum dibaca (polling 10 detik) |
| POST | `/api/notifikasi/{id}/baca`, `/api/notifikasi/baca-semua` | Tandai dibaca |
| GET | `/api/dashboard/statistik` | Data kartu dan grafik sesuai peran |

Format respons JSON seragam: `{ "berhasil": true, "data": { ... } }` atau `{ "berhasil": false, "pesan": "..." }`.

---

## 8. Spesifikasi UI/UX

### Karakter desain
Modern, bersih, elegan, hangat. **Pink hanya sentuhan aksen**, bukan warna dominan. Latar dan permukaan netral hangat. Tidak norak: tanpa gradien mencolok, tanpa glassmorphism, tanpa neon, tanpa emoji dekoratif, tanpa ilustrasi besar yang tidak perlu, tanpa animasi memantul. Terasa seperti aplikasi layanan kampus yang tenang dan rapi.

### Token desain (variabel CSS)

```css
:root {
  --warna-latar: #FBF8F6;          /* latar halaman, putih hangat */
  --warna-permukaan: #FFFFFF;      /* kartu, sidebar, form */
  --warna-teks: #2A2528;
  --warna-teks-redup: #6B6368;
  --warna-garis: #EBE3E0;
  --warna-pink: #BE4A68;           /* aksen utama (kontras 4.8:1 di atas putih) */
  --warna-pink-hover: #A63D58;
  --warna-pink-lembut: #FBE9EE;    /* latar menu aktif, badge lembut, sorotan */
  --warna-sukses: #2F7D5B;   --warna-sukses-lembut: #E6F3EC;
  --warna-peringatan: #9A6700; --warna-peringatan-lembut: #FFF3D6;
  --warna-bahaya: #B42318;   --warna-bahaya-lembut: #FDECEA;
  --warna-info: #3A5F8F;     --warna-info-lembut: #E8EFF8;
  --radius-kartu: 12px;  --radius-kontrol: 10px;
  --bayangan-kartu: 0 1px 2px rgba(42,37,40,.06);
  --font-utama: "Inter", system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
}
```

Ukuran huruf dasar 16px, tinggi baris 1.6. Judul halaman 24px semibold, judul kartu 18px semibold, teks meta minimal 14px. Satu keluarga huruf (Inter, dipasang lokal atau fallback sistem).

Penggunaan pink: tombol utama, menu aktif (latar `--warna-pink-lembut`, teks pink), tautan, fokus input, aksen tipis di stepper dan grafik. Selain itu netral (abu hangat, hitam lembut). Jangan memberi latar pink pada area besar.

### Layout
- **Desktop**: sidebar kiri 248px (logo kecil, menu sesuai peran, profil di bawah), bilah atas dengan judul halaman, lonceng notifikasi, dan menu profil. Konten maksimal lebar 1200px, rata tengah, ruang napas lega.
- **Tablet dan HP**: sidebar menjadi laci yang dibuka tombol menu. Tabel berubah menjadi kartu bertumpuk di layar kecil.
- Halaman login: satu kartu di tengah, logo dan nama aplikasi, form sederhana. Tidak perlu ilustrasi.
- Ikon: satu set garis tipis konsisten (misalnya Lucide, SVG inline), selalu disertai label teks pada menu dan tombol penting.

### Komponen
Tombol (utama pink, sekunder outline netral, bahaya merah), input dengan label di atas dan teks bantuan, kartu statistik (angka besar, label, tanpa dekorasi berat), tabel bersih dengan baris hover, **badge status** (teks + titik warna, bukan warna saja), stepper status horizontal (vertikal di HP), linimasa riwayat, toast di pojok kanan bawah (otomatis hilang 5 detik, dapat ditutup), dialog konfirmasi, alert inline, empty state dengan kalimat ramah dan tombol aksi, indikator memuat sederhana.

### Interaktif tapi tenang
Transisi 150 sampai 200 ms (hover, fokus, buka dialog). Validasi form langsung di sisi klien (pesan di bawah input) sambil tetap divalidasi di server. Tombol dinonaktifkan sementara saat mengirim agar tidak terkirim ganda. Setelah aksi sukses, tampilkan toast singkat.

### Ramah semua usia
Bahasa sederhana ("Ajukan Layanan", "Status Layanan Saya", bukan istilah teknis). Satu tujuan utama per halaman. Tombol besar (tinggi minimal 44px). Konfirmasi sebelum aksi yang tak bisa dibatalkan. Pesan kesalahan menjelaskan apa yang harus dilakukan. Kontras tinggi dan fokus keyboard yang jelas.

### Halaman yang dibuat
Login, Registrasi, Dashboard (3 variasi isi), Ajukan Layanan, Pengajuan Saya, Detail dan Tracking Pengajuan, Admin: Semua Pengajuan, Kelola Pengguna, Kelola Jenis Layanan, Laporan. Dosen: Persetujuan. Semua: Notifikasi, Profil, 403, 404.

---

## 9. Data Awal (Seeder)

- 1 Admin (`admin@kampus.test`), 2 Dosen, 3 Mahasiswa contoh. Kata sandi contoh dicatat di README dan wajib diganti di produksi.
- Jenis layanan:
  - Akademik: Surat Keterangan Aktif Kuliah (perlu persetujuan dosen), Surat Pengantar Penelitian atau KP (perlu persetujuan dosen), Permohonan Data Nilai atau Transkrip, Permohonan Cuti Akademik (perlu persetujuan dosen).
  - Non-akademik: Keluhan Fasilitas Kampus, Keluhan Layanan Administrasi, Permohonan Peminjaman Ruangan, Permohonan Data Keuangan atau Keluhan Biaya (UKT).
- Beberapa pengajuan contoh dengan status beragam agar dashboard tidak kosong saat didemokan.

---

## 10. Rencana Implementasi untuk Claude Code

Kerjakan berurutan. Setiap fase harus bisa dijalankan sebelum lanjut.

| Fase | Isi | Hasil yang dicek |
|---|---|---|
| 0 | Kerangka proyek: struktur folder, `composer.json` (autoload), `.env.contoh`, `Koneksi`, `Wadah`, front controller, router sederhana, `.htaccess`, `skema.sql` dan `data_awal.sql` | Halaman awal terbuka, DB tersambung |
| 1 | Desain dasar: token CSS, tata letak sidebar dan bilah atas, komponen (tombol, input, kartu, badge, alert) | Halaman contoh sesuai spesifikasi UI |
| 2 | Autentikasi dan RBAC: registrasi, login, logout, perantara autentikasi, otorisasi, CSRF, profil, kelola pengguna | Tiga peran masuk ke dashboard masing-masing, rute terlarang menampilkan 403 |
| 3 | Jenis layanan dan pengajuan: kelola jenis layanan, buat pengajuan, lampiran, daftar, detail, batal | Pengajuan tersimpan dengan nomor tiket |
| 4 | Alur status: verifikasi, disposisi, persetujuan dosen, proses, selesai, tolak, riwayat, aturan transisi di domain | Seluruh alur di diagram activity 3 berjalan |
| 5 | Tracking real-time: endpoint status JSON, stepper, linimasa, polling | Status berubah di satu browser tampil di browser lain tanpa reload |
| 6 | Notifikasi: pembuatan otomatis, polling JS, lonceng, toast, daftar, tandai dibaca | Notifikasi muncul tanpa reload |
| 7 | Dashboard statistik: kartu, grafik Chart.js, data per peran | Angka cocok dengan data di DB |
| 8 | Ekspor PDF: laporan rekap dan bukti pengajuan dengan FPDF | PDF terunduh dan terbaca rapi |
| 9 | Penyempurnaan: halaman galat, empty state, validasi, responsif, uji manual semua peran | Daftar uji bagian 11 lulus |
| 10 | Dokumentasi: `README.md`, `dokumentasi/panduan_instalasi.md`, deploy ke hosting, push GitHub | URL aktif, repo rapi |

---

## 11. Kriteria Penerimaan dan Uji Manual

1. Mahasiswa mendaftar, login, mengajukan layanan dengan lampiran, dan menerima nomor tiket.
2. Admin menerima notifikasi, memverifikasi, mendisposisikan ke Dosen (untuk jenis yang perlu persetujuan).
3. Dosen menerima notifikasi, menyetujui. Admin memproses lalu menyelesaikan.
4. Selama langkah 2 dan 3, halaman detail milik mahasiswa (dibuka di browser lain) berubah otomatis dan menampilkan toast.
5. Penolakan tanpa alasan ditolak sistem. Transisi tidak sah (misalnya dari Selesai ke Diproses) ditolak.
6. Mahasiswa tidak bisa membuka pengajuan milik orang lain (403), tidak bisa membuka `/admin/*`.
7. Dashboard Admin menampilkan angka dan grafik yang sama dengan data di basis data.
8. Admin mengunduh laporan PDF dengan filter. Filter kosong menampilkan pesan.
9. Bukti pengajuan PDF dapat diunduh oleh pemilik.
10. Aplikasi dapat dipakai di layar HP 360px, dan semua halaman dapat dioperasikan dengan keyboard.
11. Tidak ada kredensial di repositori. Aplikasi berjalan online dengan URL aktif.

---

## 12. Artefak yang Harus Ada (output soal)

| Artefak | Lokasi |
|---|---|
| Aplikasi online | URL hosting (dicatat di README) |
| Kode sumber | Repositori GitHub |
| Analisis kebutuhan | `dokumentasi/Analisis_Kebutuhan_dan_UML` (dokumen terpisah) |
| UML: Use Case, Activity, Class (+ ERD) | `dokumentasi/uml/` (`.puml` dan `.png`) |
| Dokumentasi instalasi | `dokumentasi/panduan_instalasi.md`, berisi: prasyarat, impor `skema.sql` dan `data_awal.sql`, isi `.env`, `composer install`, pengaturan document root ke `publik/`, izin folder `penyimpanan/`, akun contoh, cara deploy ke hosting |

Catatan: jika hosting tidak menyediakan Composer, sertakan folder `vendor/` hasil `composer install --no-dev` pada paket deploy (bukan di Git jika terlalu besar; cukup unggah manual).

---

## 13. Asumsi dan Batasan

- "Real-time" diimplementasikan sebagai polling AJAX berinterval pendek, cukup untuk skala tugas kuliah dan kompatibel dengan hosting biasa.
- Pembuatan surat resmi otomatis (misalnya surat keterangan berformat resmi) tidak diwajibkan. Hasil layanan dicatat pada status dan catatan akhir.
- Dosen penyetuju dipilih Admin pada saat disposisi. Tidak ada relasi dosen wali.
- Pengguna Dosen dan Admin dibuat oleh Admin atau seeder, bukan registrasi mandiri.
