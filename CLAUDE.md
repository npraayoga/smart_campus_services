# CLAUDE.md — Aturan Pengembangan Smart Campus Service

Proyek tugas kuliah Pemrograman Web Lanjut. Kebutuhan lengkap ada di `PRD.md`; baca dulu sebelum menulis kode.
Aturan di sini sengaja ringan. Tiga hal yang wajib dipatuhi: **SRP**, **Clean Architecture**, dan **penamaan Bahasa Indonesia**. Selebihnya gunakan penilaian yang wajar.

## Stack

HTML, CSS, JavaScript (tanpa framework), PHP 8.1+, MySQL (akses lewat PDO). Library pihak ketiga seperlunya saja:
Chart.js (grafik) dan FPDF (PDF), keduanya lewat Composer atau berkas lokal, tanpa CDN pada produksi.

## 1. Single Responsibility Principle (SRP)

- Satu class, satu alasan untuk berubah. Satu use case = satu class dengan satu method publik `jalankan()`.
- Controller hanya menerima request, memanggil use case, lalu memilih respons. Tidak ada query SQL atau aturan bisnis di controller.
- Aturan bisnis (misalnya transisi status) berada di Domain atau Aplikasi, bukan di view atau repositori.
- View hanya menampilkan data. Query SQL hanya ada di repositori.
- Method pendek dan bernama jelas. Jika sebuah method butuh kata "dan" untuk menjelaskannya, pecah.
- Di JavaScript, satu modul untuk satu tugas (misalnya `pollingStatus.js`, `notifikasi.js`, `grafikDashboard.js`).

## 2. Clean Architecture

Dependensi hanya boleh mengarah ke dalam: **Presentasi → Aplikasi → Domain ← Infrastruktur**.

| Lapisan | Isi | Boleh bergantung pada |
|---|---|---|
| `Domain` | Entitas, nilai enum, antarmuka repositori, pengecualian domain | Tidak ada (PHP murni) |
| `Aplikasi` | Use case, kontrak (port), objek data masuk/keluar | Domain |
| `Infrastruktur` | Repositori MySQL, PDF, penyimpanan berkas, sesi, konfigurasi | Domain, Aplikasi |
| `Presentasi` | Controller, perantara (middleware), rute, tampilan | Aplikasi, Domain |

Aturan praktis:
- Domain dan Aplikasi tidak boleh memakai `$_SESSION`, `$_POST`, PDO, FPDF, atau `header()`.
- Use case menerima antarmuka lewat constructor (dependency injection manual). Perakitan objek dilakukan di satu tempat: `Infrastruktur/Konfigurasi/Wadah.php`.
- Entry point tunggal: `publik/index.php`. Hanya folder `publik/` yang bisa diakses dari web.

## 3. Penamaan Bahasa Indonesia

Semua nama buatan sendiri memakai Bahasa Indonesia: **class, file, folder, method, variabel, tabel dan kolom DB, class CSS, id elemen, fungsi JS**.
- PHP class dan file: `PascalCase` (`AjukanLayanan.php`). Method dan variabel: `camelCase` (`ambilSemua`, `$kodeTiket`).
- Tabel dan kolom DB: `snake_case` (`pengajuan_layanan`, `dibuat_pada`).
- Class CSS: `kebab-case` (`.kartu-statistik`, `.tombol-utama`). Variabel CSS: `--warna-pink`.
- Folder non-class: huruf kecil (`publik`, `basis_data`, `dokumentasi`).
- Pengecualian yang wajar: kata kunci bahasa, API bawaan (`__construct`, `fetch`, `PDO`), properti HTML/CSS, dan nama library.
- Komentar dan pesan commit juga memakai Bahasa Indonesia. Hindari singkatan yang membingungkan.

## 4. Struktur Folder

```
smart-campus-service/
├── publik/                  # document root: index.php, .htaccess, aset/ (css, js, gambar)
├── src/
│   ├── Domain/              # Entitas/, NilaiEnum/, Repositori/, Pengecualian/
│   ├── Aplikasi/            # KasusPenggunaan/<Fitur>/, Kontrak/, Data/
│   ├── Infrastruktur/       # BasisData/, Repositori/, Pdf/, Berkas/, Keamanan/, Konfigurasi/
│   └── Presentasi/          # Pengendali/, Perantara/, Rute/, Tampilan/
├── basis_data/              # skema.sql, data_awal.sql
├── penyimpanan/             # unggahan/, log/ (di luar publik, tidak masuk Git)
├── dokumentasi/             # analisis, uml, panduan instalasi
├── composer.json
├── .env.contoh
└── README.md
```

## 5. Keamanan Dasar (tidak ditawar)

PDO prepared statement untuk semua query. `password_hash` / `password_verify`. Token CSRF pada setiap form POST dan permintaan API yang mengubah data. Escape semua output di view (`htmlspecialchars`). Validasi tipe dan ukuran berkas unggahan; simpan di luar `publik/`. Cek peran di server pada setiap rute, bukan hanya menyembunyikan menu. Jangan commit `.env` atau kredensial.

## 6. Frontend

Ikuti bagian "Spesifikasi UI/UX" di `PRD.md`. Ringkasnya: bersih, modern, elegan, pink hangat hanya sebagai aksen, tanpa gradien mencolok, tanpa emoji sebagai dekorasi, tanpa animasi berlebihan. Pakai variabel CSS untuk warna dan jarak. Ramah semua usia: huruf cukup besar, kontras baik, target sentuh minimal 44px, status selalu berupa teks (bukan hanya warna).

## 7. Cara Kerja

- Kerjakan per fase sesuai "Rencana Implementasi" di `PRD.md`. Selesaikan dan jalankan satu fase sebelum lanjut.
- Fitur wajib dari soal (autentikasi/RBAC, pengajuan, tracking, notifikasi + dashboard, ekspor PDF) didahulukan. Fitur pendukung dikerjakan setelahnya dan tidak boleh mengganggu yang wajib.
- Jika PRD ambigu, pilih solusi paling sederhana yang memenuhi kebutuhan lalu catat asumsinya di `README.md`.
- Jangan menambah fitur atau library di luar PRD tanpa alasan kuat. Ini tugas kuliah, bukan produk komersial.
- Commit kecil dan sering, pesan dalam Bahasa Indonesia, misalnya `fitur: tambah pengajuan layanan`, `perbaikan: validasi lampiran`.
- Setelah tiap fase, uji alur utamanya secara manual dan pastikan tidak ada error PHP di log.


## 8. Hosting 
- Dosen mengharuskan untuk hosting online, dan akan dihosting di infinity free