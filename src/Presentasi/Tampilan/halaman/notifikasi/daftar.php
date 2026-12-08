<?php
use Presentasi\Tampilan\Penampil;

/** @var callable $aman */
/** @var callable $ikon */
/** @var \Aplikasi\Data\HalamanHasil $hasil */
?>
<div class="tumpukan-besar">
    <div class="kepala-halaman">
        <p class="teks-redup"><?= $aman($hasil->total) ?> notifikasi.</p>
        <?php if ($hasil->butir !== []): ?>
            <form method="post" action="/notifikasi/baca-semua">
                <?= Penampil::komponen('kolom_csrf') ?>
                <button type="submit" class="tombol tombol-sekunder" data-baca-semua>Tandai semua dibaca</button>
            </form>
        <?php endif; ?>
    </div>

    <?php if ($hasil->butir === []): ?>
        <section class="kartu keadaan-kosong">
            <?= $ikon('notifikasi', 40) ?>
            <h2>Belum ada notifikasi</h2>
            <p class="teks-redup">Pemberitahuan tentang pengajuan Anda akan muncul di sini.</p>
        </section>
    <?php else: ?>
        <section class="kartu daftar-notifikasi-halaman">
            <?= Penampil::komponen('daftar_notifikasi', ['daftar' => $hasil->butir, 'denganTombolBaca' => true]) ?>
        </section>

        <?= Penampil::komponen('paginasi', [
            'halaman' => $hasil->halaman,
            'totalHalaman' => $hasil->totalHalaman(),
            'alamatDasar' => '/notifikasi',
            'parameterKueri' => [],
        ]) ?>
    <?php endif; ?>
</div>
