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
    <div class="keadaan-kosong">
        <?php if ($statistik->untukAdmin): ?>
            <p class="teks-redup">Belum ada pengajuan yang masuk. Pengajuan baru dari mahasiswa dan dosen akan muncul di sini.</p>
        <?php else: ?>
            <p class="teks-redup">Anda belum pernah mengajukan layanan. Mulai dengan mengajukan surat, permohonan data, atau keluhan.</p>
            <a class="tombol tombol-utama" href="/pengajuan/buat">Ajukan Layanan</a>
        <?php endif; ?>
    </div>
<?php else: ?>
    <?= Penampil::komponen('tabel_pengajuan', ['daftar' => $statistik->terbaru, 'tampilkanPengaju' => $statistik->untukAdmin]) ?>
<?php endif; ?>
