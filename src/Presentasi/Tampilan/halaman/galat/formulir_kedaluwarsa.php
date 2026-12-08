<?php
// Pada tata letak aplikasi, judul halaman sudah menjadi h1 di bilah atas; hanya tamu yang memakai h1 di sini.
$tagJudul = ($pengguna ?? null) !== null ? 'h2' : 'h1';
?>
<div class="tumpukan">
    <<?= $tagJudul ?>>Formulir sudah kedaluwarsa</<?= $tagJudul ?>>
    <p class="teks-redup">Halaman formulir terlalu lama terbuka atau sesi Anda berakhir. Muat ulang halaman, lalu kirim kembali formulirnya.</p>
    <div><a class="tombol tombol-utama" href="/">Muat ulang</a></div>
</div>
