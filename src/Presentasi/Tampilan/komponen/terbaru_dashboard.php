<?php
use Presentasi\Tampilan\Penampil;

/**
 * Daftar pengajuan terbaru pada dashboard (dirender juga untuk pembaruan lewat API).
 *
 * @var callable $aman
 * @var \Aplikasi\Data\StatistikDashboard $statistik
 */
?>
<?php if ($statistik->terbaru === []): ?>
    <p class="teks-redup">Belum ada pengajuan.</p>
<?php else: ?>
    <?= Penampil::komponen('tabel_pengajuan', ['daftar' => $statistik->terbaru, 'tampilkanPengaju' => $statistik->untukAdmin]) ?>
<?php endif; ?>
