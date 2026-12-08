<?php
// Pada tata letak aplikasi, judul halaman sudah menjadi h1 di bilah atas; hanya tamu yang memakai h1 di sini.
$tagJudul = ($pengguna ?? null) !== null ? 'h2' : 'h1';
?>
<div class="tumpukan">
    <<?= $tagJudul ?>>Halaman tidak ditemukan</<?= $tagJudul ?>>
    <p class="teks-redup">Alamat yang Anda buka tidak tersedia atau sudah dipindahkan. Periksa kembali alamatnya, atau kembali ke beranda.</p>
    <a class="tombol tombol-utama" href="/">Kembali ke beranda</a>
</div>
