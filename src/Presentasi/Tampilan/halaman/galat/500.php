<?php
/** @var callable $aman */
// Pada tata letak aplikasi, judul halaman sudah menjadi h1 di bilah atas; hanya tamu yang memakai h1 di sini.
$tagJudul = ($pengguna ?? null) !== null ? 'h2' : 'h1';
/** @var string|null $pesan */
?>
<div class="tumpukan">
    <<?= $tagJudul ?>>Terjadi kesalahan</<?= $tagJudul ?>>
    <p class="teks-redup">Maaf, ada gangguan pada sistem. Silakan coba lagi beberapa saat lagi. Jika masih terjadi, hubungi admin kampus.</p>
    <?php if (!empty($pesan)): ?>
        <div class="pemberitahuan pemberitahuan-bahaya" role="alert">Rincian (mode debug): <?= $aman($pesan) ?></div>
    <?php endif; ?>
    <a class="tombol tombol-utama" href="/">Kembali ke beranda</a>
</div>
