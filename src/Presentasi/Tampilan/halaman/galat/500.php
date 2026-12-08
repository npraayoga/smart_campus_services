<?php
/** @var callable $aman */
/** @var string|null $pesan */
?>
<div class="tumpukan">
    <h1>Terjadi kesalahan</h1>
    <p class="teks-redup">Maaf, ada gangguan pada sistem. Silakan coba lagi beberapa saat lagi. Jika masih terjadi, hubungi admin kampus.</p>
    <?php if (!empty($pesan)): ?>
        <div class="pemberitahuan pemberitahuan-bahaya" role="alert">Rincian (mode debug): <?= $aman($pesan) ?></div>
    <?php endif; ?>
    <a class="tombol tombol-utama" href="/">Kembali ke beranda</a>
</div>
