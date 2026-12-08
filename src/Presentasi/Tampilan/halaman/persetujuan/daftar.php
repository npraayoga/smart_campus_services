<?php
use Presentasi\Tampilan\Penampil;

/** @var callable $aman */
/** @var callable $ikon */
/** @var \Aplikasi\Data\HalamanHasil $hasil */
/** @var bool $semuaRiwayat */
/** @var array<string, string> $parameterKueri */
?>
<div class="tumpukan-besar">
    <div class="kepala-halaman">
        <p class="teks-redup">
            <?= $semuaRiwayat
                ? $aman($hasil->total) . ' pengajuan yang pernah didisposisikan kepada Anda.'
                : $aman($hasil->total) . ' pengajuan menunggu keputusan Anda.' ?>
        </p>
        <div class="baris">
            <a class="tombol <?= $semuaRiwayat ? 'tombol-sekunder' : 'tombol-utama' ?>" href="/persetujuan"<?= $semuaRiwayat ? '' : ' aria-current="true"' ?>>Menunggu keputusan</a>
            <a class="tombol <?= $semuaRiwayat ? 'tombol-utama' : 'tombol-sekunder' ?>" href="/persetujuan?tampilkan=semua"<?= $semuaRiwayat ? ' aria-current="true"' : '' ?>>Semua riwayat</a>
        </div>
    </div>

    <?php if ($hasil->butir === []): ?>
        <section class="kartu keadaan-kosong">
            <?= $ikon('persetujuan', 40) ?>
            <h2><?= $semuaRiwayat ? 'Belum ada riwayat persetujuan' : 'Tidak ada pengajuan yang menunggu' ?></h2>
            <p class="teks-redup">Pengajuan yang didisposisikan admin kepada Anda akan muncul di sini.</p>
        </section>
    <?php else: ?>
        <section class="kartu">
            <?= Penampil::komponen('tabel_pengajuan', ['daftar' => $hasil->butir, 'tampilkanPengaju' => true]) ?>
        </section>

        <?= Penampil::komponen('paginasi', [
            'halaman' => $hasil->halaman,
            'totalHalaman' => $hasil->totalHalaman(),
            'alamatDasar' => '/persetujuan',
            'parameterKueri' => $parameterKueri,
        ]) ?>
    <?php endif; ?>
</div>
