<?php
/**
 * @var callable $aman
 * @var string $nama
 * @var string $label
 * @var string $nilai
 * @var string $galat
 * @var string $bantuan
 * @var bool $wajib
 * @var array<string, string> $atribut
 */
$nilai ??= '';
$galat ??= '';
$bantuan ??= '';
$wajib ??= true;
$atribut ??= [];
$idIsian = 'isian-' . $nama;
$idDeskripsi = trim(($bantuan !== '' ? $idIsian . '-bantuan ' : '') . $idIsian . '-galat');
?>
<div class="kolom-isian">
    <label for="<?= $aman($idIsian) ?>"><?= $aman($label) ?><?php if ($wajib): ?> <span class="wajib" aria-hidden="true">*</span><?php endif; ?></label>
    <textarea id="<?= $aman($idIsian) ?>" name="<?= $aman($nama) ?>" <?= $wajib ? 'required' : '' ?>
        <?= $galat !== '' ? 'aria-invalid="true"' : '' ?> aria-describedby="<?= $aman($idDeskripsi) ?>"
        <?php foreach ($atribut as $kunci => $isi): ?><?= $aman($kunci) ?>="<?= $aman($isi) ?>" <?php endforeach; ?>><?= $aman($nilai) ?></textarea>
    <?php if ($bantuan !== ''): ?><span class="teks-bantuan" id="<?= $aman($idIsian) ?>-bantuan"><?= $aman($bantuan) ?></span><?php endif; ?>
    <p class="pesan-galat" id="<?= $aman($idIsian) ?>-galat"><?= $aman($galat) ?></p>
</div>
