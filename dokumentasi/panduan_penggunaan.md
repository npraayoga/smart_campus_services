# Panduan Penggunaan Aplikasi

Panduan untuk pengguna dan penguji. Alamat lokal: `http://smart-campus-services.test`. Alamat online mengikuti hosting InfinityFree Anda.

## 1. Akun untuk masuk (login)

Semua akun contoh memakai kata sandi **`Rahasia123`**.

| Peran | Email | Nama | Keterangan |
|---|---|---|---|
| **Admin** | `admin@kampus.test` | Administrator Kampus | Akses penuh ke pengelolaan |
| **Dosen** | `dosen1@kampus.test` | Dr. Budi Santoso, M.T. | Sudah punya 1 pengajuan menunggu persetujuan |
| **Dosen** | `dosen2@kampus.test` | Dra. Siti Rahmawati, M.Si. | |
| **Mahasiswa** | `mahasiswa1@kampus.test` | Andi Pratama | |
| **Mahasiswa** | `mahasiswa2@kampus.test` | Rina Kusuma | |
| **Mahasiswa** | `mahasiswa3@kampus.test` | Dewi Lestari | |

**Cara masuk:** buka alamat aplikasi, isi *Email* dan *Kata sandi*, lalu tekan **Masuk**. Setelah masuk, Anda diarahkan ke Dashboard sesuai peran. Tombol **Keluar** ada di bagian bawah menu samping.

**Mendaftar (khusus Mahasiswa):** pada halaman login pilih tautan *Buat akun mahasiswa*, isi nama lengkap, email, NIM, program studi, kata sandi (minimal 8 karakter), dan ulangi kata sandi, lalu tekan **Daftar**. Setelah berhasil, masuk dengan akun baru. Akun **Dosen dan Admin dibuat oleh Admin** (lihat bagian 4).

**Salah kata sandi 5 kali** dalam 15 menit menutup login sementara; tunggu 15 menit lalu coba lagi.

## 2. Mengenal tampilan

- **Menu samping** (di HP: tombol tiga garis di kiri atas) berisi menu sesuai peran. Menu yang sedang dibuka ditandai warna pink.
- **Ikon lonceng** di kanan atas menampilkan jumlah notifikasi belum dibaca. Klik untuk melihat notifikasi terbaru tanpa pindah halaman.
- **Status pengajuan** selalu berupa teks dengan titik warna, misalnya `Diproses`, jadi tetap terbaca tanpa membedakan warna.
- Seluruh aplikasi dapat dipakai dengan **keyboard** (Tab, Shift+Tab, Enter, Esc). Tautan "Lewati ke konten" muncul saat Tab pertama ditekan.

### Arti status pengajuan

| Status | Arti |
|---|---|
| Diajukan | Pengajuan diterima, menunggu Admin |
| Diverifikasi | Admin sudah memeriksa kelengkapan |
| Menunggu Persetujuan | Menunggu keputusan dosen penyetuju (hanya jenis layanan tertentu) |
| Diproses | Sedang dikerjakan |
| Selesai | Layanan selesai (ada catatan penyelesaian) |
| Ditolak | Ditolak beserta alasan |
| Dibatalkan | Dibatalkan oleh pengaju |

Alurnya: **Diajukan → Diverifikasi → (Menunggu Persetujuan →) Diproses → Selesai.** Penolakan dapat terjadi sebelum Selesai. Status yang sudah final (Selesai, Ditolak, Dibatalkan) tidak dapat diubah lagi.

## 3. Mahasiswa dan Dosen: mengajukan dan memantau layanan

Mahasiswa dan Dosen sama-sama dapat mengajukan layanan.

### Mengajukan layanan
1. Menu **Ajukan Layanan**.
2. Pilih **Jenis layanan** (keterangannya muncul di bawah pilihan), isi **Judul pengajuan** dan **Uraian**.
3. (Opsional) Pilih **lampiran**: PDF, JPG, atau PNG, maksimal 3 berkas dan 2 MB per berkas. Berkas yang tidak sesuai ditolak sebelum dikirim.
4. Tekan **Kirim pengajuan**. Anda diarahkan ke halaman detail dengan **nomor tiket** (contoh `SCS-202612-0005`). Simpan nomor ini.

### Memantau status
1. Menu **Status Layanan Saya** menampilkan semua pengajuan Anda; gunakan kolom pencarian dan saringan status bila perlu.
2. Klik nomor tiket untuk membuka **detail**: stepper tahapan, rincian, catatan Admin/dosen, lampiran, dan riwayat status lengkap.
3. Halaman detail **berubah sendiri** (sekitar 5 detik) ketika Admin atau dosen memproses pengajuan, dan muncul pemberitahuan singkat (toast). Tidak perlu memuat ulang.
4. **Notifikasi** muncul di lonceng pada setiap perubahan; klik notifikasi untuk membuka pengajuannya, atau gunakan **Tandai dibaca** / **Tandai semua dibaca**.

### Membatalkan dan mencetak bukti
- **Batalkan pengajuan** hanya tersedia saat status masih *Diajukan* (ada konfirmasi).
- **Unduh bukti PDF** pada halaman detail mencetak bukti pengajuan (data pengaju, jenis, judul, tanggal, status saat ini).

### Khusus Dosen: menyetujui pengajuan
1. Menu **Persetujuan** berisi pengajuan yang ditugaskan kepada Anda (tampilan *Menunggu* atau *Semua riwayat*). Dashboard juga menampilkan jumlah tugas yang menunggu.
2. Buka pengajuan, baca rincian dan lampiran, lalu:
   - **Setujui pengajuan** (catatan boleh dikosongkan), atau
   - **Tolak pengajuan** dengan **alasan** (wajib diisi; ada konfirmasi).
3. Pengaju dan Admin otomatis mendapat notifikasi atas keputusan Anda.

### Profil
Menu **Profil** (di bawah menu samping): ubah data diri dan **ubah kata sandi**.

## 4. Admin: mengelola layanan

Admin memiliki menu **Dashboard, Semua Pengajuan, Kelola Pengguna, Jenis Layanan, Laporan, Notifikasi**.

### Dashboard
Menampilkan total pengajuan, jumlah per status, rata-rata hari penyelesaian, grafik batang pengajuan per jenis layanan, grafik garis tren 6 bulan, dan 5 pengajuan terbaru. Angka diperbarui otomatis tiap 30 detik. Setiap grafik juga disertai ringkasan angka dalam bentuk teks.

### Menangani pengajuan
1. Menu **Semua Pengajuan**: cari menurut judul atau nomor tiket, saring menurut status, jenis layanan, dan periode tanggal.
2. Buka pengajuan. Panel tindakan menampilkan hanya tindakan yang sah untuk status saat ini:

| Status saat ini | Tindakan Admin |
|---|---|
| Diajukan | **Verifikasi pengajuan** atau **Tolak pengajuan** |
| Diverifikasi, jenis perlu persetujuan | **Disposisikan ke dosen** (pilih *Dosen penyetuju*) atau Tolak |
| Diverifikasi, jenis tanpa persetujuan | **Mulai proses** atau Tolak |
| Menunggu Persetujuan | Menunggu keputusan dosen; Admin tetap dapat **Tolak pengajuan** |
| Diproses | **Tandai selesai** (isi *Catatan penyelesaian*) atau Tolak |

Penolakan wajib disertai alasan. Setiap tindakan tercatat di riwayat dan otomatis mengirim notifikasi ke pihak terkait.

### Kelola Pengguna
- **Tambah Pengguna**: buat akun Admin, Dosen, atau Mahasiswa dengan kata sandi awal.
- **Ubah**: perbarui data dan peran.
- **Reset sandi**: membuat kata sandi sementara yang **hanya tampil sekali**; catat dan berikan kepada pengguna.
- **Nonaktifkan / Aktifkan**: akun nonaktif tidak bisa masuk dan langsung terputus dari sesinya. Anda tidak dapat menonaktifkan akun Anda sendiri maupun mengubah peran akun Anda sendiri.

### Jenis Layanan
Tambah dan ubah jenis layanan (nama, kategori akademik/non-akademik, deskripsi, **perlu persetujuan dosen**, aktif). Jenis yang dinonaktifkan tidak lagi muncul pada formulir pengajuan, tetapi pengajuan lama tetap utuh.

### Laporan PDF
1. Menu **Laporan**.
2. Pilih **Dari tanggal / Sampai tanggal**, **Status**, dan **Jenis layanan** (boleh dikosongkan untuk semua).
3. Tekan **Unduh PDF**. Isi laporan: kop kampus, periode dan filter, ringkasan jumlah per status, tabel pengajuan, tanggal cetak, dan nama pencetak.
4. Bila tidak ada data, muncul pesan *"Tidak ada data pada periode ini"* dan tidak ada PDF yang dibuat. Tanggal awal tidak boleh melebihi tanggal akhir, dan satu laporan maksimal 1000 pengajuan.

Admin juga dapat mengunduh **bukti PDF** pengajuan siapa pun dari halaman detailnya.

## 5. Skenario demo (sekitar 10 menit)

Siapkan **dua jendela browser** (atau satu biasa dan satu jendela *incognito*) agar dua pengguna aktif bersamaan.

| Langkah | Jendela | Tindakan | Yang terlihat |
|---|---|---|---|
| 1 | A | Masuk sebagai `mahasiswa1@kampus.test`. Menu **Ajukan Layanan**, pilih *Permohonan Cuti Akademik*, isi judul dan uraian, lampirkan satu PDF, kirim | Nomor tiket muncul; status *Diajukan* |
| 2 | B | Masuk sebagai `admin@kampus.test` | Lonceng menampilkan notifikasi baru (dan toast) dalam ±10 detik; Dashboard menambah total |
| 3 | B | Buka pengajuan tadi, **Verifikasi pengajuan** | Di jendela A, status berubah **otomatis** menjadi *Diverifikasi* disertai toast |
| 4 | B | **Disposisikan ke dosen**, pilih Dr. Budi Santoso | Status *Menunggu Persetujuan*; jendela A ikut berubah |
| 5 | A→C | Buka jendela/tab ketiga: masuk sebagai `dosen1@kampus.test`, menu **Persetujuan**, buka pengajuan, **Setujui pengajuan** | Status *Diproses*; Admin dan Mahasiswa menerima notifikasi |
| 6 | B | **Tandai selesai** dengan catatan | Status *Selesai*; stepper penuh di jendela A |
| 7 | A | Klik **Unduh bukti PDF** | PDF bukti terunduh |
| 8 | B | Menu **Laporan**, pilih status *Selesai*, **Unduh PDF**; lalu coba periode tahun 2001 | PDF berisi rekap; periode kosong menampilkan pesan, bukan PDF |
| 9 | B | Buka **Dashboard** | Grafik dan angka sesuai data; ikut bertambah setelah langkah 1 |
| 10 | A | Coba buka `/admin/pengguna` atau pengajuan milik `mahasiswa2` | Halaman **Akses ditolak** (403) |

Uji penolakan: ajukan layanan baru, verifikasi sebagai Admin, lalu tekan **Tolak pengajuan** dengan alasan kosong, sistem meminta alasan dan status tidak berubah.

## 6. Pertanyaan umum

**Notifikasi tidak muncul otomatis?** Pembaruan berjalan tiap 10 detik dan dijeda bila tab tidak aktif; kembali ke tab dan notifikasi langsung menyusul.

**Lampiran ditolak?** Pastikan format PDF/JPG/PNG, tidak lebih dari 2 MB, dan maksimal 3 berkas.

**Muncul "Formulir sudah kedaluwarsa"?** Halaman terlalu lama terbuka. Muat ulang, lalu kirim kembali.

**Lupa kata sandi?** Minta Admin memakai **Kelola Pengguna → Reset sandi**; kata sandi sementara dapat diganti di menu **Profil**.

**Tombol aksi tidak tersedia?** Tindakan hanya muncul bila sah untuk peran dan status saat ini (misalnya Batalkan hanya saat *Diajukan*).
