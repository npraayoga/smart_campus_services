# Panduan Instalasi dan Deploy

Dua skenario: **A. lokal dengan Laragon** (pengembangan dan demo) dan **B. hosting online di InfinityFree** (kewajiban tugas).

## Kebutuhan sistem

| Komponen | Kebutuhan |
|---|---|
| PHP | 8.1 atau lebih baru |
| Ekstensi PHP | `pdo_mysql`, `mbstring`, `fileinfo`, `session`, `ctype`, `json` (semuanya bawaan di Laragon) |
| Basis data | MySQL 5.7+ atau MariaDB 10.4+ |
| Web server | Apache dengan `mod_rewrite` dan dukungan `.htaccess` |
| Composer | **Tidak diperlukan.** Chart.js dan FPDF sudah ada di dalam proyek. |

---

## A. Instalasi lokal (Laragon)

1. **Salin proyek** ke `C:\laragon\www\smart-campus-services`.
2. **Jalankan Laragon** (Start All). Laragon otomatis membuat alamat `http://smart-campus-services.test` (bila tidak muncul: menu Laragon, Apache, Reload).
3. **Buat basis data.** Buka phpMyAdmin (`http://localhost/phpmyadmin`), buat basis data `smart_campus_services` dengan collation `utf8mb4_unicode_ci`.
4. **Impor data.** Pilih basis data itu, tab *Import*, lalu impor berurutan:
   1. `basis_data/skema.sql` (membuat 7 tabel; aman diulang karena memakai `DROP TABLE IF EXISTS`)
   2. `basis_data/data_awal.sql` (6 akun contoh, 8 jenis layanan, 10 pengajuan, riwayat, 5 notifikasi)

   Atau lewat terminal:
   ```
   mysql -uroot smart_campus_services < basis_data/skema.sql
   mysql -uroot smart_campus_services < basis_data/data_awal.sql
   ```
5. **Buat berkas konfigurasi.** Salin `.env.contoh` menjadi `.env`. Untuk Laragon nilai bawaan sudah cocok (host `localhost`, pengguna `root`, kata sandi kosong).
6. **Buka** `http://smart-campus-services.test` dan masuk dengan `admin@kampus.test` / `Rahasia123`.

Jika halaman putih atau galat 500, lihat `penyimpanan/log/php-error.log` dan setel `APLIKASI_DEBUG=true` di `.env`.

> Tanpa Laragon (PHP built-in server): arahkan document root ke folder `publik/`, misalnya `php -S localhost:8000 -t publik`.

### Isi `.env`

| Kunci | Arti | Contoh |
|---|---|---|
| `APLIKASI_NAMA` | Nama aplikasi (judul halaman, kop PDF) | `Smart Campus Service` |
| `APLIKASI_DEBUG` | `true` menampilkan galat di layar. **Wajib `false` di hosting.** | `false` |
| `ZONA_WAKTU` | Zona waktu | `Asia/Jakarta` |
| `BASIS_DATA_HOST` / `PORT` / `NAMA` / `PENGGUNA` / `KATA_SANDI` | Koneksi MySQL | lihat bagian B |
| `KAMPUS_NAMA` | Nama kampus pada kop PDF | `Universitas 17 Agustus 1945 Surabaya` |
| `KAMPUS_FAKULTAS` | Nama fakultas pada kop PDF | `Fakultas Teknik` |

Nilai yang mengandung spasi ditulis dalam tanda kutip ganda. **Jangan pernah meng-commit `.env`** (sudah ada di `.gitignore`).

---

## B. Hosting di InfinityFree

Panduan ini mengikuti tampilan InfinityFree pada umumnya; nama menu dapat sedikit berbeda, cari menu yang sepadan.

### 1. Siapkan akun dan situs

1. Daftar di infinityfree.com, lalu buat akun hosting baru (*Create Account*) dengan subdomain gratis (misalnya `namaanda.infinityfreeapp.com`) atau domain sendiri.
2. Tunggu akun berstatus *Active*, lalu buka **Control Panel**.

### 2. Buat basis data

1. Di Control Panel, buka **MySQL Databases**, buat basis data baru (misalnya nama `smartcampus`).
2. Catat empat nilai yang tampil: **nama basis data** (berawalan `if0_...`), **nama pengguna** (`if0_...`), **kata sandi** (sama dengan kata sandi akun hosting/vPanel), dan **MySQL hostname** (misalnya `sql123.infinityfree.com`). Host bukan `localhost`.
3. Buka **phpMyAdmin** dari panel, pilih basis data tersebut, dan impor `basis_data/skema.sql` lalu `basis_data/data_awal.sql`.

> `skema.sql` sengaja tidak memakai `CREATE DATABASE`/`USE` agar cocok dengan hosting bersama.

### 3. Atur versi PHP

Pada pengaturan akun (menu seperti *PHP Config* atau pilihan versi PHP), pilih **PHP 8.1 atau lebih baru**. Pastikan ekstensi `pdo_mysql`, `mbstring`, dan `fileinfo` aktif (lihat langkah 7 untuk cara memeriksa).

### 4. Unggah berkas

Gunakan **FTP** (FileZilla; data FTP ada di Control Panel) atau *Online File Manager*.

1. Buka folder **`htdocs`**. Hapus berkas bawaan seperti `index2.html` jika ada.
2. Unggah **seluruh isi proyek** ke dalam `htdocs/`, sehingga strukturnya menjadi:
   ```
   htdocs/
   ├── .htaccess          <- wajib ikut terunggah (berkas tersembunyi)
   ├── publik/
   ├── src/
   ├── basis_data/        (boleh tidak diunggah setelah impor selesai)
   ├── penyimpanan/
   └── .env               <- dibuat pada langkah 5
   ```
3. **Tidak perlu** mengunggah: `.git/`, `PRD.md`, `CLAUDE.md`, `dokumentasi/`.
4. Pastikan `.htaccess` di `htdocs/` dan di `htdocs/publik/` benar-benar ada. Jika klien FTP tidak menampilkan berkas tersembunyi, aktifkan opsi *show hidden files*.
5. Pastikan folder `penyimpanan/unggahan/` dan `penyimpanan/log/` ada dan dapat ditulis oleh PHP (izin 755 atau 775).

Struktur ini aman: `.htaccess` di akar mengarahkan semua permintaan ke `publik/index.php`, dan folder `src/`, `penyimpanan/`, `basis_data/` serta berkas `.env` tidak pernah dilayani langsung ke browser.

### 5. Buat `.env` di server

Buat berkas `htdocs/.env` (di File Manager: *New File*, atau unggah dari komputer setelah diubah namanya) dengan isi:

```
APLIKASI_NAMA="Smart Campus Service"
APLIKASI_DEBUG=false
ZONA_WAKTU=Asia/Jakarta

BASIS_DATA_HOST=sql123.infinityfree.com
BASIS_DATA_PORT=3306
BASIS_DATA_NAMA=if0_12345678_smartcampus
BASIS_DATA_PENGGUNA=if0_12345678
BASIS_DATA_KATA_SANDI=isi_kata_sandi_anda

KAMPUS_NAMA="Universitas 17 Agustus 1945 Surabaya"
KAMPUS_FAKULTAS="Fakultas Teknik"
```

Ganti nilai `sql123...`, `if0_...` dan kata sandi dengan yang tercatat pada langkah 2.

### 6. HTTPS

Di Control Panel, buka **Free SSL Certificates** dan terbitkan sertifikat untuk domain Anda (butuh waktu hingga beberapa jam). Setelah aktif, akses aplikasi lewat `https://`. Aplikasi otomatis menandai cookie sesi sebagai *secure* saat memakai HTTPS.

### 7. Uji

1. Buka alamat situs. Anda harus diarahkan ke halaman login.
2. Masuk sebagai `admin@kampus.test` / `Rahasia123`, buka Dashboard, Laporan (unduh PDF), dan buat pengajuan dengan lampiran sebagai Mahasiswa.
3. **Periksa ekstensi PHP bila ada galat** (misalnya "Call to undefined function mb_..." atau `finfo`): buat berkas sementara `htdocs/publik/cek.php` berisi `<?php phpinfo();`, buka `/cek.php`, cari `pdo_mysql`, `mbstring`, `fileinfo`, lalu **hapus berkas itu segera**.

### 8. Keamanan setelah deploy

- Ubah kata sandi semua akun contoh (menu **Profil**, lalu *Ubah kata sandi*; untuk akun lain pakai **Kelola Pengguna**, lalu *Reset sandi*), atau nonaktifkan akun yang tidak dipakai.
- Pastikan `APLIKASI_DEBUG=false`.
- Pastikan `https://situsanda/src/Domain/Entitas/Pengguna.php`, `https://situsanda/.env`, dan `https://situsanda/penyimpanan/log/php-error.log` menghasilkan galat **403/404**, bukan isi berkas.

### Hal yang perlu diperhatikan di InfinityFree

- **Batas hit harian** (sekitar 50.000 hit per hari per akun). Polling JavaScript ikut dihitung. Aplikasi sudah menjedanya saat tab tersembunyi dan memperlambatnya saat gagal, tetapi jangan membiarkan banyak tab terbuka saat demo.
- **Ukuran unggahan.** Batas aplikasi 2 MB per lampiran (maksimal 3 berkas). Jika unggahan gagal pada berkas kecil, periksa nilai `upload_max_filesize` dan `post_max_size` di pengaturan PHP hosting.
- **Halaman pemeriksaan browser.** Hosting gratis kadang menampilkan halaman JavaScript sebelum situs terbuka untuk klien non-browser (misalnya `curl`). Browser biasa tidak terpengaruh.
- **Waktu proses terbatas.** Ekspor PDF dibatasi 1000 baris per laporan agar tetap ringan.
- **Pembaruan situs**: unggah ulang hanya berkas yang berubah. Jika `skema.sql` diimpor ulang, semua data lama terhapus.

---

## Pemecahan masalah

| Gejala | Penyebab dan tindakan |
|---|---|
| Halaman 500 / "Terjadi kesalahan" | Lihat `penyimpanan/log/php-error.log`. Penyebab umum: `.env` salah (host, nama DB, kata sandi), ekstensi PHP belum aktif, atau versi PHP di bawah 8.1. |
| Semua alamat selain `/` menghasilkan 404 bawaan server | `.htaccess` belum terunggah atau `mod_rewrite` mati. |
| Tampilan tanpa gaya (CSS tidak termuat) | Folder `publik/aset/` belum terunggah lengkap, atau `.htaccess` di akar hilang. |
| "Formulir sudah kedaluwarsa" | Halaman terlalu lama terbuka atau sesi berakhir. Muat ulang halaman lalu kirim ulang. |
| Tidak bisa login setelah beberapa kali salah | Pembatasan 5 percobaan gagal per 15 menit. Tunggu 15 menit. |
| Lampiran ditolak | Hanya PDF, JPG, PNG; maksimal 2 MB per berkas dan 3 berkas. |
| Lampiran/unggahan gagal disimpan | Folder `penyimpanan/unggahan/` belum ada atau tidak dapat ditulis. |
| Grafik dashboard tidak muncul | `publik/aset/pustaka/chart.umd.min.js` belum terunggah. |
| PDF tidak terunduh | Pastikan ekstensi `mbstring` aktif dan folder `src/Infrastruktur/Pdf/Fpdf/` (termasuk `font/`) terunggah. |
