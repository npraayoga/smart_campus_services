<?php
use Presentasi\Tampilan\FormatTanggal;

/**
 * @var callable $aman
 * @var list<\Domain\Entitas\RiwayatStatus> $riwayat terbaru lebih dulu
 */
?>
<ul class="linimasa">
    <?php foreach ($riwayat as $butir): ?>
        <li>
            <strong><?= $aman($butir->ambilStatusBaru()->label()) ?></strong>
            <span class="waktu"><?= $aman(FormatTanggal::tanggalWaktu($butir->ambilDibuatPada())) ?> oleh <?= $aman($butir->ambilNamaPengubah() ?? '-') ?></span>
            <?php if ($butir->ambilCatatan() !== null && $butir->ambilCatatan() !== ''): ?>
                <?= $aman($butir->ambilCatatan()) ?>
            <?php endif; ?>
        </li>
    <?php endforeach; ?>
</ul>
