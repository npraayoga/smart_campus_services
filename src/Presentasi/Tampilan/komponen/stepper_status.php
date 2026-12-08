<?php
/**
 * @var callable $aman
 * @var list<array{label: string, keadaan: string}> $langkah
 */
$kelas = ['selesai' => 'langkah-selesai', 'aktif' => 'langkah-aktif', 'menunggu' => ''];
?>
<ol class="stepper" aria-label="Tahapan status pengajuan">
    <?php foreach ($langkah as $butir): ?>
        <li class="<?= $aman($kelas[$butir['keadaan']] ?? '') ?>"<?= $butir['keadaan'] === 'aktif' ? ' aria-current="step"' : '' ?>>
            <?= $aman($butir['label']) ?>
            <?php if ($butir['keadaan'] === 'selesai'): ?><span class="hanya-pembaca-layar"> (sudah dilalui)</span><?php endif; ?>
            <?php if ($butir['keadaan'] === 'aktif'): ?><span class="hanya-pembaca-layar"> (tahap saat ini)</span><?php endif; ?>
        </li>
    <?php endforeach; ?>
</ol>
