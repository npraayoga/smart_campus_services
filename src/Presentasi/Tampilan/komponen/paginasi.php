<?php
/**
 * @var callable $aman
 * @var int $halaman halaman sekarang
 * @var int $totalHalaman
 * @var string $alamatDasar misalnya "/admin/pengguna"
 * @var array<string, string> $parameterKueri filter aktif (tanpa nomor halaman)
 */
$parameterKueri ??= [];
$bangunAlamat = static fn (int $nomor): string => $alamatDasar . '?' . http_build_query($parameterKueri + ['halaman' => $nomor]);
if ($totalHalaman <= 1) {
    return;
}
?>
<nav class="paginasi" aria-label="Halaman daftar">
    <?php if ($halaman > 1): ?>
        <a class="tombol tombol-sekunder" href="<?= $aman($bangunAlamat($halaman - 1)) ?>">Sebelumnya</a>
    <?php endif; ?>
    <span class="teks-meta">Halaman <?= $aman($halaman) ?> dari <?= $aman($totalHalaman) ?></span>
    <?php if ($halaman < $totalHalaman): ?>
        <a class="tombol tombol-sekunder" href="<?= $aman($bangunAlamat($halaman + 1)) ?>">Berikutnya</a>
    <?php endif; ?>
</nav>
