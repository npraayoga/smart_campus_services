<?php
/**
 * @var callable $aman
 * @var string $nama
 * @var string $label
 * @var array<string, string> $opsi nilai => teks
 * @var string $nilai nilai terpilih
 * @var string $galat
 * @var bool $wajib
 */
$nilai ??= '';
$galat ??= '';
$wajib ??= true;
$idIsian = 'isian-' . $nama;
?>
<div class="kolom-isian">
    <label for="<?= $aman($idIsian) ?>"><?= $aman($label) ?><?php if ($wajib): ?> <span class="wajib" aria-hidden="true">*</span><?php endif; ?></label>
    <select id="<?= $aman($idIsian) ?>" name="<?= $aman($nama) ?>" <?= $wajib ? 'required' : '' ?>
        <?= $galat !== '' ? 'aria-invalid="true"' : '' ?> aria-describedby="<?= $aman($idIsian) ?>-galat">
        <?php foreach ($opsi as $nilaiOpsi => $teks): ?>
            <option value="<?= $aman($nilaiOpsi) ?>"<?= (string) $nilaiOpsi === $nilai ? ' selected' : '' ?>><?= $aman($teks) ?></option>
        <?php endforeach; ?>
    </select>
    <p class="pesan-galat" id="<?= $aman($idIsian) ?>-galat"><?= $aman($galat) ?></p>
</div>
