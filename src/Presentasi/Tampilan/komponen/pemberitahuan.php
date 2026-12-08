<?php
/** @var callable $aman */
/** @var callable $ikon */
/** @var string $jenis sukses|bahaya|peringatan|info */
/** @var string $judul */
/** @var string $pesan */
?>
<div class="pemberitahuan pemberitahuan-<?= $aman($jenis) ?>" role="<?= $jenis === 'bahaya' ? 'alert' : 'status' ?>">
    <?= $ikon($jenis) ?>
    <div>
        <strong><?= $aman($judul) ?></strong>
        <?= $aman($pesan) ?>
    </div>
</div>
