<?php
/**
 * @var callable $aman
 * @var string $nama nama isian sekaligus kunci galat
 * @var string $label
 * @var string $jenis      text|email|password|tel|...
 * @var string $nilai      nilai awal (tidak dipakai untuk password)
 * @var string $galat      pesan galat dari server
 * @var string $bantuan    teks bantuan di bawah isian
 * @var bool   $wajib
 * @var array<string, string|bool> $atribut atribut HTML tambahan, mis. ['autocomplete' => 'email']
 */
$jenis ??= 'text';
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
    <input type="<?= $aman($jenis) ?>" id="<?= $aman($idIsian) ?>" name="<?= $aman($nama) ?>"
        <?php if ($jenis !== 'password'): ?>value="<?= $aman($nilai) ?>"<?php endif; ?>
        <?= $wajib ? 'required' : '' ?>
        <?= $galat !== '' ? 'aria-invalid="true"' : '' ?>
        aria-describedby="<?= $aman($idDeskripsi) ?>"
        <?php foreach ($atribut as $kunci => $isi): ?>
            <?= $isi === true ? $aman($kunci) : $aman($kunci) . '="' . $aman($isi) . '"' ?>
        <?php endforeach; ?>>
    <?php if ($bantuan !== ''): ?><span class="teks-bantuan" id="<?= $aman($idIsian) ?>-bantuan"><?= $aman($bantuan) ?></span><?php endif; ?>
    <p class="pesan-galat" id="<?= $aman($idIsian) ?>-galat"><?= $aman($galat) ?></p>
</div>
