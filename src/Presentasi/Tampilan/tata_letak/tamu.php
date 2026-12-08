<?php
use Presentasi\Tampilan\Penampil;

/** @var callable $aman */
/** @var callable $ikon */
/** @var string $namaAplikasi */
/** @var string $isi */
require __DIR__ . '/kepala.php';
?>
<body>
    <a class="lompat-ke-konten" href="#konten">Lewati ke konten</a>
    <div class="halaman-tamu">
        <main id="konten" class="kartu-tamu">
            <div class="merek">
                <span class="tanda"><?= $ikon('logo', 28) ?></span>
                <strong><?= $aman($namaAplikasi) ?></strong>
            </div>
            <?= Penampil::komponen('pesan_kilat') ?>
            <?= $isi ?>
        </main>
    </div>
    <div id="wadah-toast" class="wadah-toast" aria-live="polite"></div>
    <script src="/aset/js/toast.js" defer></script>
    <script src="/aset/js/dialogKonfirmasi.js" defer></script>
    <script src="/aset/js/validasiFormulir.js" defer></script>
    <script src="/aset/js/cegahKirimGanda.js" defer></script>
</body>
</html>
