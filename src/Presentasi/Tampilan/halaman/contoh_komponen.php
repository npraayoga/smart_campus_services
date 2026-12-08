<?php
use Presentasi\Tampilan\Penampil;

/** @var callable $aman */
/** @var callable $ikon */
$semuaStatus = ['diajukan', 'diverifikasi', 'menunggu_persetujuan', 'diproses', 'selesai', 'ditolak', 'dibatalkan'];
$baris = [
    ['SCS-202612-0001', '02 Des 2026', 'Peminjaman aula untuk seminar', 'diverifikasi'],
    ['SCS-202611-0002', '18 Nov 2026', 'Antrean layanan administrasi', 'diproses'],
    ['SCS-202608-0001', '05 Agu 2026', 'Surat aktif kuliah', 'selesai'],
];
?>
<div class="tumpukan-besar">
    <div class="kepala-halaman">
        <div>
            <h2>Peraga komponen</h2>
            <p class="teks-redup">Ganti peran menu:
                <a href="?peran=admin">Admin</a> |
                <a href="?peran=dosen">Dosen</a> |
                <a href="?peran=mahasiswa">Mahasiswa</a></p>
        </div>
        <a class="tombol tombol-utama" href="/pengajuan/buat"><?= $ikon('ajukan') ?> Ajukan Layanan</a>
    </div>

    <section class="grid-statistik" aria-label="Kartu statistik">
        <div class="kartu-statistik"><span class="angka">24</span><span class="label">Total pengajuan</span></div>
        <div class="kartu-statistik"><span class="angka">5</span><span class="label">Sedang diproses</span></div>
        <div class="kartu-statistik"><span class="angka">3</span><span class="label">Menunggu persetujuan</span></div>
        <div class="kartu-statistik"><span class="angka">14</span><span class="label">Selesai</span></div>
    </section>

    <section class="kartu">
        <h2>Tombol</h2>
        <div class="baris">
            <button type="button" class="tombol tombol-utama">Simpan</button>
            <button type="button" class="tombol tombol-sekunder">Batal</button>
            <button type="button" class="tombol tombol-bahaya">Hapus</button>
            <button type="button" class="tombol tombol-utama" disabled>Dinonaktifkan</button>
        </div>
    </section>

    <section class="kartu">
        <h2>Badge status</h2>
        <div class="baris">
            <?php foreach ($semuaStatus as $status): ?>
                <?= Penampil::komponen('badge_status', ['status' => $status]) ?>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="kartu">
        <h2>Stepper status</h2>
        <ol class="stepper" aria-label="Tahapan status pengajuan">
            <li class="langkah-selesai">Diajukan</li>
            <li class="langkah-selesai">Diverifikasi</li>
            <li class="langkah-aktif" aria-current="step">Menunggu Persetujuan</li>
            <li>Diproses</li>
            <li>Selesai</li>
        </ol>
    </section>

    <div class="grid-dua">
        <section class="kartu">
            <h2>Formulir</h2>
            <form class="tumpukan" method="post" action="#" data-validasi onsubmit="return false;">
                <div class="kolom-isian">
                    <label for="contoh-email">Email <span class="wajib" aria-hidden="true">*</span></label>
                    <input type="email" id="contoh-email" name="email" required autocomplete="email">
                    <span class="teks-bantuan">Gunakan email kampus Anda.</span>
                    <p class="pesan-galat"></p>
                </div>
                <div class="kolom-isian">
                    <label for="contoh-judul">Judul <span class="wajib" aria-hidden="true">*</span></label>
                    <input type="text" id="contoh-judul" name="judul" required minlength="5">
                    <p class="pesan-galat"></p>
                </div>
                <button type="submit" class="tombol tombol-utama">Kirim</button>
            </form>
        </section>

        <section class="kartu">
            <h2>Pemberitahuan dan aksi</h2>
            <div class="tumpukan">
                <?= Penampil::komponen('pemberitahuan', ['jenis' => 'sukses', 'judul' => 'Berhasil.', 'pesan' => 'Pengajuan Anda sudah terkirim.']) ?>
                <?= Penampil::komponen('pemberitahuan', ['jenis' => 'bahaya', 'judul' => 'Gagal.', 'pesan' => 'Berkas terlalu besar. Pilih berkas di bawah 2 MB.']) ?>
                <?= Penampil::komponen('pemberitahuan', ['jenis' => 'peringatan', 'judul' => 'Perhatian.', 'pesan' => 'Pengajuan hanya bisa dibatalkan saat berstatus Diajukan.']) ?>
                <?= Penampil::komponen('pemberitahuan', ['jenis' => 'info', 'judul' => 'Info.', 'pesan' => 'Status diperbarui otomatis setiap beberapa detik.']) ?>
                <div class="baris">
                    <button type="button" class="tombol tombol-sekunder" data-toast="Status pengajuan diperbarui." data-jenis="sukses">Tampilkan toast</button>
                    <button type="button" class="tombol tombol-bahaya" data-konfirmasi="Pengajuan yang dibatalkan tidak dapat dikembalikan." data-judul-konfirmasi="Batalkan pengajuan?" data-label-konfirmasi="Ya, batalkan" data-toast="Pengajuan dibatalkan." data-jenis="sukses">Uji dialog konfirmasi</button>
                </div>
            </div>
        </section>
    </div>

    <section class="kartu">
        <h2>Tabel (menjadi kartu di layar kecil)</h2>
        <div class="tabel-gulir">
            <table class="tabel tabel-responsif">
                <thead><tr><th scope="col">Tiket</th><th scope="col">Tanggal</th><th scope="col">Judul</th><th scope="col">Status</th></tr></thead>
                <tbody>
                <?php foreach ($baris as [$tiket, $tanggal, $judul, $status]): ?>
                    <tr>
                        <td data-label="Tiket"><a href="#"><?= $aman($tiket) ?></a></td>
                        <td data-label="Tanggal"><?= $aman($tanggal) ?></td>
                        <td data-label="Judul"><?= $aman($judul) ?></td>
                        <td data-label="Status"><?= Penampil::komponen('badge_status', ['status' => $status]) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <div class="grid-dua">
        <section class="kartu">
            <h2>Linimasa riwayat</h2>
            <ul class="linimasa">
                <li><strong>Diverifikasi</strong><span class="waktu">03 Des 2026, 10:00 oleh Administrator</span>Menunggu jadwal aula.</li>
                <li><strong>Diajukan</strong><span class="waktu">02 Des 2026, 09:00 oleh Andi Pratama</span>Pengajuan dibuat.</li>
            </ul>
        </section>
        <section class="kartu keadaan-kosong">
            <?= $ikon('kosong', 40) ?>
            <h2>Belum ada pengajuan</h2>
            <p class="teks-redup">Pengajuan yang Anda buat akan muncul di sini.</p>
            <a class="tombol tombol-utama" href="/pengajuan/buat">Ajukan Layanan</a>
            <span class="pemuat" role="status" aria-label="Memuat"></span>
        </section>
    </div>
</div>
