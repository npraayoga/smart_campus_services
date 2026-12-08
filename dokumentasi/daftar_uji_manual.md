# Daftar Uji dan Hasilnya

Mengacu pada kriteria penerimaan di `PRD.md` bagian 11. Setiap fase diuji sebelum lanjut ke fase berikutnya; hasil dicatat di sini.

Tanggal pengujian terakhir: 8 Desember 2026. Lingkungan: Laragon (Apache 2.4, PHP 8.3, MariaDB/MySQL 8), Chrome terbaru.

## Kriteria penerimaan (PRD bagian 11)

| No | Kriteria | Cara menguji secara manual | Hasil |
|---|---|---|---|
| 1 | Mahasiswa mendaftar, login, mengajukan layanan dengan lampiran, dan menerima nomor tiket | Panduan penggunaan, bagian 3 | Lulus |
| 2 | Admin menerima notifikasi, memverifikasi, mendisposisikan ke Dosen | Demo langkah 2 sampai 4 | Lulus |
| 3 | Dosen menerima notifikasi, menyetujui; Admin memproses lalu menyelesaikan | Demo langkah 5 dan 6 | Lulus |
| 4 | Halaman detail mahasiswa (di browser lain) berubah otomatis dan menampilkan toast | Demo langkah 3 sampai 6, dua jendela | Lulus (uji browser otomatis, perubahan tampil dalam sekitar 5 detik) |
| 5 | Penolakan tanpa alasan ditolak; transisi tidak sah ditolak | Tolak dengan alasan kosong; kirim ulang aksi pada pengajuan yang sudah Selesai | Lulus |
| 6 | Mahasiswa tidak bisa membuka pengajuan orang lain (403) maupun `/admin/*` | Buka alamatnya langsung | Lulus |
| 7 | Dashboard Admin sama dengan data di basis data | Bandingkan kartu dan grafik dengan `SELECT` per status | Lulus (total, 7 status, per jenis, tren, rata-rata hari cocok) |
| 8 | Admin mengunduh laporan PDF berfilter; filter kosong menampilkan pesan | Menu Laporan | Lulus |
| 9 | Bukti pengajuan PDF dapat diunduh pemilik | Tombol "Unduh bukti PDF" | Lulus |
| 10 | Dapat dipakai di layar HP 360px dan semua halaman dapat dioperasikan dengan keyboard | Persempit jendela ke 360px; operasikan dengan Tab dan Enter | Lulus (audit 64 tampilan halaman, 0 masalah) |
| 11 | Tidak ada kredensial di repositori; berjalan online dengan URL aktif | `git ls-files` tanpa `.env`; buka URL hosting | Repositori: lulus. URL aktif: lihat catatan deploy di bawah |

## Uji per peran (ringkas)

**Admin:** login; dashboard (kartu, dua grafik, pengajuan terbaru); semua pengajuan dengan pencarian dan filter; verifikasi, disposisi, proses, selesai, tolak; tambah, ubah, reset sandi, nonaktifkan pengguna; tambah dan ubah jenis layanan; laporan PDF; notifikasi dan lonceng; profil.

**Dosen:** login; dashboard dengan kartu tugas persetujuan; menu Persetujuan (menunggu dan riwayat); setujui dan tolak (alasan wajib); ajukan layanan sendiri; hanya melihat pengajuan yang ditugaskan; tidak dapat membuka `/admin/*` atau `/laporan`.

**Mahasiswa:** daftar dan login; ajukan dengan lampiran; daftar dan detail pengajuan sendiri; batalkan saat Diajukan; pembaruan status otomatis; notifikasi; bukti PDF; tidak dapat membuka pengajuan orang lain.

## Uji keamanan

| Uji | Hasil |
|---|---|
| Form POST tanpa token CSRF ditolak (403) | Lulus |
| API pengubah data (tandai notifikasi dibaca) tanpa header CSRF ditolak | Lulus |
| Rute `/admin/*` dan `/laporan` untuk non-Admin: 403 | Lulus |
| Pengajuan, lampiran, bukti PDF milik orang lain: 403 atau 404 | Lulus |
| Akses langsung ke `/.env`, `/src/...`, `/penyimpanan/...`, `/basis_data/...` tidak menampilkan isi | Lulus (403 atau 404) |
| Karakter `<script>`/`<img onerror>` pada judul pengajuan tampil sebagai teks (di-escape) di dashboard, daftar, detail, notifikasi, respons API, dan PDF | Lulus |
| Injeksi SQL pada parameter filter tidak berdampak | Lulus |
| Lampiran dengan tipe palsu (isi bukan PDF/JPG/PNG) ditolak; ukuran dan jumlah dibatasi | Lulus |
| Login: 5 kali gagal dalam 15 menit menutup percobaan berikutnya | Lulus |
| Akun dinonaktifkan langsung tidak bisa melanjutkan sesi | Lulus |

## Hasil uji otomatis selama pengembangan

Skrip uji (curl untuk alur dan keamanan; Chrome headless untuk perilaku JavaScript) dijalankan di setiap fase dan diulang sebagai regresi pada fase berikutnya.

| Fase | Cakupan | Hasil |
|---|---|---|
| 2 | Autentikasi, RBAC, CSRF, profil, kelola pengguna | 46 dari 46 |
| 3 | Jenis layanan, pengajuan, lampiran | 95 dari 96 |
| 4 | Alur status, persetujuan dosen, aturan transisi | 117 dari 118 |
| 5 | API tracking dan polling (+ browser) | 73 dari 73 (+ 24 dari 24) |
| 6 | Notifikasi (+ browser) | 120 dari 120 (+ 36 dari 36) |
| 7 | Dashboard dan grafik (browser) | 25 dari 25 |
| 8 | Ekspor PDF | 100 dari 100 |
| 9 | Penerimaan PRD bagian 11 dan audit aksesibilitas | 59 dari 60; audit 64 tampilan halaman, 0 masalah |

Dua kegagalan pada fase 3 dan 4, dan satu pada uji penerimaan, adalah **kesalahan ekspektasi di skrip uji, bukan cacat aplikasi**: `/penyimpanan/...` memang dijawab 403 (diblokir `.htaccess`, bukan 404); jumlah riwayat satu pengajuan memang 5; dan `penyimpanan/.htaccess` memang sengaja dilacak git.

Log galat PHP (`penyimpanan/log/php-error.log`) kosong setelah seluruh rangkaian uji.

## Catatan deploy

Hasil uji di atas dijalankan di lingkungan lokal. Pemeriksaan di hosting InfinityFree (URL aktif, HTTPS, ekstensi PHP, unggahan lampiran, unduhan PDF) dilakukan mengikuti langkah 7 dan 8 pada `panduan_instalasi.md`. Isi URL aktif di sini setelah deploy:

- URL aplikasi: _(isi setelah deploy)_
