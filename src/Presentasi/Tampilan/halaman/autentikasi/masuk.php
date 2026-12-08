<?php
use Presentasi\Tampilan\Penampil;

/** @var callable $aman */
/** @var array<string, string> $isian */
/** @var array<string, string> $galat */
/** @var string|null $galatUmum */
?>
<div class="tumpukan-besar">
    <div class="tumpukan">
        <h1>Masuk</h1>
        <p class="teks-redup">Masuk dengan email dan kata sandi akun kampus Anda.</p>
    </div>

    <?php if (!empty($galatUmum)): ?>
        <?= Penampil::komponen('pemberitahuan', ['jenis' => 'bahaya', 'judul' => 'Belum bisa masuk.', 'pesan' => $galatUmum]) ?>
    <?php endif; ?>

    <form class="tumpukan" method="post" action="/masuk" data-validasi>
        <?= Penampil::komponen('kolom_csrf') ?>
        <?= Penampil::komponen('kolom_isian', [
            'nama' => 'email', 'label' => 'Email', 'jenis' => 'email',
            'nilai' => $isian['email'] ?? '', 'galat' => $galat['email'] ?? '',
            'atribut' => ['autocomplete' => 'username', 'autofocus' => true],
        ]) ?>
        <?= Penampil::komponen('kolom_isian', [
            'nama' => 'kata_sandi', 'label' => 'Kata sandi', 'jenis' => 'password',
            'galat' => $galat['kata_sandi'] ?? '',
            'atribut' => ['autocomplete' => 'current-password'],
        ]) ?>
        <button type="submit" class="tombol tombol-utama tombol-penuh">Masuk</button>
    </form>

    <p class="teks-redup">Mahasiswa baru? <a href="/daftar">Buat akun mahasiswa</a></p>
</div>
