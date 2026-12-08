<?php
use Presentasi\Tampilan\FormatTanggal;

/**
 * Daftar notifikasi yang dipakai halaman Notifikasi dan panel lonceng (dikirim juga lewat API).
 *
 * @var callable $aman
 * @var list<\Domain\Entitas\Notifikasi> $daftar
 * @var bool $denganTombolBaca tampilkan tombol "Tandai dibaca" pada setiap notifikasi yang belum dibaca
 */
$denganTombolBaca ??= false;
?>
<?php if ($daftar === []): ?>
    <p class="teks-redup kosong-notifikasi">Belum ada notifikasi.</p>
<?php else: ?>
    <ul class="daftar-notifikasi">
        <?php foreach ($daftar as $notifikasi): ?>
            <li class="butir-notifikasi<?= $notifikasi->sudahDibaca() ? '' : ' belum-dibaca' ?>" data-id-notifikasi="<?= $aman($notifikasi->ambilId()) ?>">
                <a class="isi-notifikasi" href="/notifikasi/<?= $aman($notifikasi->ambilId()) ?>/buka">
                    <span class="judul-notifikasi">
                        <?php if (!$notifikasi->sudahDibaca()): ?><span class="penanda-baru">Baru</span><?php endif; ?>
                        <?= $aman($notifikasi->ambilJudul()) ?>
                    </span>
                    <span class="pesan-notifikasi"><?= $aman($notifikasi->ambilPesan()) ?></span>
                    <span class="waktu-notifikasi"><?= $aman(FormatTanggal::tanggalWaktu($notifikasi->ambilDibuatPada())) ?></span>
                </a>
                <?php if ($denganTombolBaca && !$notifikasi->sudahDibaca()): ?>
                    <button type="button" class="tombol tombol-sekunder" data-baca-notifikasi="<?= $aman($notifikasi->ambilId()) ?>">Tandai dibaca</button>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
