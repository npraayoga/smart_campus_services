<?php
use Presentasi\Tampilan\FormatTanggal;
use Presentasi\Tampilan\Penampil;

/** @var callable $aman */
/** @var callable $ikon */
/** @var \Aplikasi\Data\HalamanHasil $hasil */
/** @var list<\Domain\Entitas\JenisLayanan> $daftarJenis */
/** @var list<\Domain\NilaiEnum\StatusPengajuan> $daftarStatus */
/** @var array{status: string, jenis: string, cari: string} $saringan */
/** @var array<string, string> $parameterKueri */
$adaSaringan = $parameterKueri !== [];
?>
<div class="tumpukan-besar">
    <div class="kepala-halaman">
        <p class="teks-redup"><?= $aman($hasil->total) ?> pengajuan ditemukan.</p>
        <a class="tombol tombol-utama" href="/pengajuan/buat"><?= $ikon('ajukan') ?> Ajukan Layanan</a>
    </div>

    <form class="kartu bilah-filter bilah-filter-pengajuan" method="get" action="/pengajuan">
        <div class="kolom-isian">
            <label for="filter-cari">Cari</label>
            <input type="search" id="filter-cari" name="cari" value="<?= $aman($saringan['cari']) ?>" placeholder="Judul atau nomor tiket">
        </div>
        <div class="kolom-isian">
            <label for="filter-status">Status</label>
            <select id="filter-status" name="status">
                <option value="">Semua status</option>
                <?php foreach ($daftarStatus as $status): ?>
                    <option value="<?= $aman($status->value) ?>"<?= $status->value === $saringan['status'] ? ' selected' : '' ?>><?= $aman($status->label()) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="kolom-isian">
            <label for="filter-jenis">Jenis layanan</label>
            <select id="filter-jenis" name="jenis">
                <option value="">Semua jenis</option>
                <?php foreach ($daftarJenis as $jenis): ?>
                    <option value="<?= $aman($jenis->ambilId()) ?>"<?= (string) $jenis->ambilId() === $saringan['jenis'] ? ' selected' : '' ?>><?= $aman($jenis->ambilNama()) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="tombol tombol-sekunder">Terapkan</button>
    </form>

    <?php if ($hasil->butir === []): ?>
        <section class="kartu keadaan-kosong">
            <?= $ikon('kosong', 40) ?>
            <?php if ($adaSaringan): ?>
                <h2>Tidak ada pengajuan yang cocok</h2>
                <p class="teks-redup">Coba ubah kata kunci atau pilihan saringan.</p>
                <a class="tombol tombol-sekunder" href="/pengajuan">Hapus saringan</a>
            <?php else: ?>
                <h2>Belum ada pengajuan</h2>
                <p class="teks-redup">Pengajuan yang Anda buat akan muncul di sini.</p>
                <a class="tombol tombol-utama" href="/pengajuan/buat">Ajukan Layanan</a>
            <?php endif; ?>
        </section>
    <?php else: ?>
        <section class="kartu">
            <div class="tabel-gulir">
                <table class="tabel tabel-responsif">
                    <thead>
                        <tr><th scope="col">Nomor tiket</th><th scope="col">Tanggal</th><th scope="col">Jenis layanan</th><th scope="col">Judul</th><th scope="col">Status</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($hasil->butir as $pengajuan): ?>
                        <tr>
                            <td data-label="Nomor tiket"><a href="/pengajuan/<?= $aman($pengajuan->ambilId()) ?>"><?= $aman($pengajuan->ambilKodeTiket()) ?></a></td>
                            <td data-label="Tanggal"><?= $aman(FormatTanggal::tanggal($pengajuan->ambilDibuatPada())) ?></td>
                            <td data-label="Jenis layanan"><?= $aman($pengajuan->ambilRelasi()?->namaJenisLayanan) ?></td>
                            <td data-label="Judul"><?= $aman($pengajuan->ambilJudul()) ?></td>
                            <td data-label="Status"><?= Penampil::komponen('badge_status', ['status' => $pengajuan->ambilStatus()->value]) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <?= Penampil::komponen('paginasi', [
            'halaman' => $hasil->halaman,
            'totalHalaman' => $hasil->totalHalaman(),
            'alamatDasar' => '/pengajuan',
            'parameterKueri' => $parameterKueri,
        ]) ?>
    <?php endif; ?>
</div>
