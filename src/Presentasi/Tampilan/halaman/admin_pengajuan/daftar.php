<?php
use Presentasi\Tampilan\Penampil;

/** @var callable $aman */
/** @var callable $ikon */
/** @var \Aplikasi\Data\HalamanHasil $hasil */
/** @var list<\Domain\Entitas\JenisLayanan> $daftarJenis */
/** @var list<\Domain\NilaiEnum\StatusPengajuan> $daftarStatus */
/** @var array<string, string> $saringan */
/** @var array<string, string> $parameterKueri */
?>
<div class="tumpukan-besar">
    <p class="teks-redup"><?= $aman($hasil->total) ?> pengajuan ditemukan.</p>

    <form class="kartu tumpukan" method="get" action="/admin/pengajuan">
        <div class="grid-saringan">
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
            <div class="kolom-isian">
                <label for="filter-tanggal-mulai">Dari tanggal</label>
                <input type="date" id="filter-tanggal-mulai" name="tanggal_mulai" value="<?= $aman($saringan['tanggal_mulai']) ?>">
            </div>
            <div class="kolom-isian">
                <label for="filter-tanggal-akhir">Sampai tanggal</label>
                <input type="date" id="filter-tanggal-akhir" name="tanggal_akhir" value="<?= $aman($saringan['tanggal_akhir']) ?>">
            </div>
        </div>
        <div class="baris">
            <button type="submit" class="tombol tombol-utama">Terapkan</button>
            <?php if ($parameterKueri !== []): ?><a class="tombol tombol-sekunder" href="/admin/pengajuan">Hapus saringan</a><?php endif; ?>
        </div>
    </form>

    <?php if ($hasil->butir === []): ?>
        <section class="kartu keadaan-kosong">
            <?= $ikon('kosong', 40) ?>
            <h2>Tidak ada pengajuan</h2>
            <p class="teks-redup">Belum ada pengajuan yang cocok dengan saringan ini.</p>
        </section>
    <?php else: ?>
        <section class="kartu">
            <?= Penampil::komponen('tabel_pengajuan', ['daftar' => $hasil->butir, 'tampilkanPengaju' => true]) ?>
        </section>

        <?= Penampil::komponen('paginasi', [
            'halaman' => $hasil->halaman,
            'totalHalaman' => $hasil->totalHalaman(),
            'alamatDasar' => '/admin/pengajuan',
            'parameterKueri' => $parameterKueri,
        ]) ?>
    <?php endif; ?>
</div>
