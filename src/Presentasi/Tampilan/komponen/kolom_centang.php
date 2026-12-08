<?php
/**
 * @var callable $aman
 * @var string $nama
 * @var string $label
 * @var bool $tercentang
 * @var string $bantuan
 */
$tercentang ??= false;
$bantuan ??= '';
$idIsian = 'isian-' . $nama;
?>
<div class="kolom-centang">
    <input type="checkbox" id="<?= $aman($idIsian) ?>" name="<?= $aman($nama) ?>" value="1"<?= $tercentang ? ' checked' : '' ?>
        <?= $bantuan !== '' ? 'aria-describedby="' . $aman($idIsian) . '-bantuan"' : '' ?>>
    <div>
        <label for="<?= $aman($idIsian) ?>"><?= $aman($label) ?></label>
        <?php if ($bantuan !== ''): ?><span class="teks-bantuan" id="<?= $aman($idIsian) ?>-bantuan"><?= $aman($bantuan) ?></span><?php endif; ?>
    </div>
</div>
