<?php
use Presentasi\Tampilan\MenuNavigasi;
use Presentasi\Tampilan\Penampil;

/** @var callable $aman */
/** @var \Domain\Entitas\Pengguna $profil */
/** @var array<string, string> $isian */
/** @var array<string, string> $galatProfil */
/** @var array<string, string> $galatSandi */
?>
<div class="grid-dua">
    <section class="kartu">
        <h2>Data diri</h2>
        <dl class="tumpukan" style="margin: 0 0 var(--jarak-5);">
            <div><dt class="teks-meta">Email</dt><dd style="margin:0;"><?= $aman($profil->ambilEmail()) ?></dd></div>
            <div><dt class="teks-meta">Peran</dt><dd style="margin:0;"><?= $aman(MenuNavigasi::labelPeran($profil->ambilPeran()->value)) ?></dd></div>
            <?php if ($profil->ambilNomorInduk() !== null): ?>
                <div><dt class="teks-meta"><?= $profil->apakahDosen() ? 'NIDN' : 'NIM' ?></dt><dd style="margin:0;"><?= $aman($profil->ambilNomorInduk()) ?></dd></div>
            <?php endif; ?>
        </dl>
        <form class="tumpukan" method="post" action="/profil" data-validasi>
            <?= Penampil::komponen('kolom_csrf') ?>
            <?= Penampil::komponen('kolom_isian', [
                'nama' => 'nama_lengkap', 'label' => 'Nama lengkap',
                'nilai' => $isian['nama_lengkap'] ?? '', 'galat' => $galatProfil['nama_lengkap'] ?? '',
                'atribut' => ['autocomplete' => 'name', 'maxlength' => '100'],
            ]) ?>
            <?= Penampil::komponen('kolom_isian', [
                'nama' => 'program_studi', 'label' => 'Program studi', 'wajib' => $profil->apakahMahasiswa(),
                'nilai' => $isian['program_studi'] ?? '', 'galat' => $galatProfil['program_studi'] ?? '',
                'atribut' => ['maxlength' => '80'],
            ]) ?>
            <?= Penampil::komponen('kolom_isian', [
                'nama' => 'no_telepon', 'label' => 'Nomor telepon', 'jenis' => 'tel', 'wajib' => false,
                'nilai' => $isian['no_telepon'] ?? '', 'galat' => $galatProfil['no_telepon'] ?? '',
                'atribut' => ['autocomplete' => 'tel', 'maxlength' => '20'],
            ]) ?>
            <button type="submit" class="tombol tombol-utama">Simpan profil</button>
        </form>
    </section>

    <section class="kartu">
        <h2>Ubah kata sandi</h2>
        <form class="tumpukan" method="post" action="/profil/kata-sandi" data-validasi>
            <?= Penampil::komponen('kolom_csrf') ?>
            <?= Penampil::komponen('kolom_isian', [
                'nama' => 'kata_sandi_lama', 'label' => 'Kata sandi lama', 'jenis' => 'password',
                'galat' => $galatSandi['kata_sandi_lama'] ?? '',
                'atribut' => ['autocomplete' => 'current-password'],
            ]) ?>
            <?= Penampil::komponen('kolom_isian', [
                'nama' => 'kata_sandi_baru', 'label' => 'Kata sandi baru', 'jenis' => 'password',
                'galat' => $galatSandi['kata_sandi_baru'] ?? '', 'bantuan' => 'Minimal 8 karakter.',
                'atribut' => ['autocomplete' => 'new-password', 'minlength' => '8'],
            ]) ?>
            <?= Penampil::komponen('kolom_isian', [
                'nama' => 'konfirmasi_kata_sandi', 'label' => 'Ulangi kata sandi baru', 'jenis' => 'password',
                'galat' => $galatSandi['konfirmasi_kata_sandi'] ?? '',
                'atribut' => ['autocomplete' => 'new-password'],
            ]) ?>
            <button type="submit" class="tombol tombol-utama">Ubah kata sandi</button>
        </form>
    </section>
</div>
