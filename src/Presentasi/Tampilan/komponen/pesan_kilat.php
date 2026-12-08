<?php
use Presentasi\Tampilan\Penampil;

/** @var array<int, array{jenis: string, judul: string, pesan: string}> $pesanKilat */
$pesanKilat ??= [];
?>
<?php if ($pesanKilat !== []): ?>
    <div class="tumpukan pesan-kilat">
        <?php foreach ($pesanKilat as $pesan): ?>
            <?= Penampil::komponen('pemberitahuan', $pesan) ?>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
