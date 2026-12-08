<?php
// Pada tata letak aplikasi, judul halaman sudah menjadi h1 di bilah atas; hanya tamu yang memakai h1 di sini.
$tagJudul = ($pengguna ?? null) !== null ? 'h2' : 'h1';
?>
<div class="tumpukan">
    <<?= $tagJudul ?>>Akses ditolak</<?= $tagJudul ?>>
    <p class="teks-redup">Anda tidak memiliki izin untuk membuka halaman ini. Jika Anda merasa ini keliru, hubungi admin kampus.</p>
    <div><a class="tombol tombol-utama" href="/dashboard">Kembali ke dashboard</a></div>
</div>
