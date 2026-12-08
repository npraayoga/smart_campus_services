<?php
use Presentasi\Tampilan\Penampil;

/** @var callable $aman */
/** @var int|null $idPengguna */
/** @var array<string, string> $isian */
/** @var array<string, string> $galat */
$sedangUbah = $idPengguna !== null;
$aksi = $sedangUbah ? '/admin/pengguna/' . $idPengguna : '/admin/pengguna';
?>
<section class="kartu" style="max-width: 640px;">
    <form class="tumpukan" method="post" action="<?= $aman($aksi) ?>" data-validasi>
        <?= Penampil::komponen('kolom_csrf') ?>
        <?= Penampil::komponen('kolom_isian', [
            'nama' => 'nama_lengkap', 'label' => 'Nama lengkap',
            'nilai' => $isian['nama_lengkap'] ?? '', 'galat' => $galat['nama_lengkap'] ?? '',
            'atribut' => ['maxlength' => '100'],
        ]) ?>
        <?= Penampil::komponen('kolom_isian', [
            'nama' => 'email', 'label' => 'Email', 'jenis' => 'email',
            'nilai' => $isian['email'] ?? '', 'galat' => $galat['email'] ?? '',
            'atribut' => ['maxlength' => '120'],
        ]) ?>
        <?= Penampil::komponen('kolom_pilihan', [
            'nama' => 'peran', 'label' => 'Peran',
            'opsi' => ['dosen' => 'Dosen', 'mahasiswa' => 'Mahasiswa', 'admin' => 'Administrator'],
            'nilai' => $isian['peran'] ?? 'dosen', 'galat' => $galat['peran'] ?? '',
        ]) ?>
        <?= Penampil::komponen('kolom_isian', [
            'nama' => 'nomor_induk', 'label' => 'Nomor induk (NIM atau NIDN)', 'wajib' => false,
            'nilai' => $isian['nomor_induk'] ?? '', 'galat' => $galat['nomor_induk'] ?? '',
            'bantuan' => 'Wajib untuk Dosen dan Mahasiswa. Kosongkan untuk Administrator.',
            'atribut' => ['maxlength' => '30'],
        ]) ?>
        <?= Penampil::komponen('kolom_isian', [
            'nama' => 'program_studi', 'label' => 'Program studi', 'wajib' => false,
            'nilai' => $isian['program_studi'] ?? '', 'galat' => $galat['program_studi'] ?? '',
            'bantuan' => 'Wajib untuk Mahasiswa.',
            'atribut' => ['maxlength' => '80'],
        ]) ?>
        <?= Penampil::komponen('kolom_isian', [
            'nama' => 'no_telepon', 'label' => 'Nomor telepon', 'jenis' => 'tel', 'wajib' => false,
            'nilai' => $isian['no_telepon'] ?? '', 'galat' => $galat['no_telepon'] ?? '',
            'atribut' => ['maxlength' => '20'],
        ]) ?>
        <?php if (!$sedangUbah): ?>
            <?= Penampil::komponen('kolom_isian', [
                'nama' => 'kata_sandi', 'label' => 'Kata sandi awal', 'jenis' => 'password',
                'galat' => $galat['kata_sandi'] ?? '', 'bantuan' => 'Minimal 8 karakter. Sarankan pengguna menggantinya setelah masuk.',
                'atribut' => ['autocomplete' => 'new-password', 'minlength' => '8'],
            ]) ?>
        <?php endif; ?>
        <div class="baris">
            <button type="submit" class="tombol tombol-utama"><?= $sedangUbah ? 'Simpan perubahan' : 'Tambah pengguna' ?></button>
            <a class="tombol tombol-sekunder" href="/admin/pengguna">Batal</a>
        </div>
    </form>
</section>
