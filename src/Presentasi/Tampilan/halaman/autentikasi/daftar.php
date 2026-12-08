<?php
use Presentasi\Tampilan\Penampil;

/** @var callable $aman */
/** @var array<string, string> $isian */
/** @var array<string, string> $galat */
?>
<div class="tumpukan-besar">
    <div class="tumpukan">
        <h1>Buat akun mahasiswa</h1>
        <p class="teks-redup">Isi data berikut untuk mulai mengajukan layanan kampus. Akun dosen dibuat oleh admin.</p>
    </div>

    <form class="tumpukan" method="post" action="/daftar" data-validasi>
        <?= Penampil::komponen('kolom_csrf') ?>
        <?= Penampil::komponen('kolom_isian', [
            'nama' => 'nama_lengkap', 'label' => 'Nama lengkap',
            'nilai' => $isian['nama_lengkap'] ?? '', 'galat' => $galat['nama_lengkap'] ?? '',
            'atribut' => ['autocomplete' => 'name', 'maxlength' => '100'],
        ]) ?>
        <?= Penampil::komponen('kolom_isian', [
            'nama' => 'nomor_induk', 'label' => 'NIM',
            'nilai' => $isian['nomor_induk'] ?? '', 'galat' => $galat['nomor_induk'] ?? '',
            'bantuan' => 'Huruf dan angka saja, 5 sampai 30 karakter.',
            'atribut' => ['maxlength' => '30'],
        ]) ?>
        <?= Penampil::komponen('kolom_isian', [
            'nama' => 'program_studi', 'label' => 'Program studi',
            'nilai' => $isian['program_studi'] ?? '', 'galat' => $galat['program_studi'] ?? '',
            'atribut' => ['maxlength' => '80'],
        ]) ?>
        <?= Penampil::komponen('kolom_isian', [
            'nama' => 'email', 'label' => 'Email', 'jenis' => 'email',
            'nilai' => $isian['email'] ?? '', 'galat' => $galat['email'] ?? '',
            'atribut' => ['autocomplete' => 'email', 'maxlength' => '120'],
        ]) ?>
        <?= Penampil::komponen('kolom_isian', [
            'nama' => 'kata_sandi', 'label' => 'Kata sandi', 'jenis' => 'password',
            'galat' => $galat['kata_sandi'] ?? '', 'bantuan' => 'Minimal 8 karakter.',
            'atribut' => ['autocomplete' => 'new-password', 'minlength' => '8'],
        ]) ?>
        <?= Penampil::komponen('kolom_isian', [
            'nama' => 'konfirmasi_kata_sandi', 'label' => 'Ulangi kata sandi', 'jenis' => 'password',
            'galat' => $galat['konfirmasi_kata_sandi'] ?? '',
            'atribut' => ['autocomplete' => 'new-password'],
        ]) ?>
        <button type="submit" class="tombol tombol-utama tombol-penuh">Daftar</button>
    </form>

    <p class="teks-redup">Sudah punya akun? <a href="/masuk">Masuk</a></p>
</div>
