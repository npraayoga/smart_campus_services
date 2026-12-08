<?php
use Presentasi\Tampilan\Penampil;

/** @var callable $aman */
/** @var int|null $idJenis */
/** @var array<string, string> $isian */
/** @var array<string, string> $galat */
$sedangUbah = $idJenis !== null;
$aksi = $sedangUbah ? '/admin/jenis-layanan/' . $idJenis : '/admin/jenis-layanan';
?>
<section class="kartu" style="max-width: 640px;">
    <form class="tumpukan" method="post" action="<?= $aman($aksi) ?>" data-validasi>
        <?= Penampil::komponen('kolom_csrf') ?>
        <?= Penampil::komponen('kolom_isian', [
            'nama' => 'nama', 'label' => 'Nama layanan',
            'nilai' => $isian['nama'] ?? '', 'galat' => $galat['nama'] ?? '',
            'atribut' => ['maxlength' => '100'],
        ]) ?>
        <?= Penampil::komponen('kolom_pilihan', [
            'nama' => 'kategori', 'label' => 'Kategori',
            'opsi' => ['akademik' => 'Akademik', 'non_akademik' => 'Non-akademik'],
            'nilai' => $isian['kategori'] ?? 'akademik', 'galat' => $galat['kategori'] ?? '',
        ]) ?>
        <?= Penampil::komponen('kolom_teks_panjang', [
            'nama' => 'deskripsi', 'label' => 'Deskripsi', 'wajib' => false,
            'nilai' => $isian['deskripsi'] ?? '', 'galat' => $galat['deskripsi'] ?? '',
            'bantuan' => 'Ditampilkan kepada pengaju saat memilih jenis layanan.',
            'atribut' => ['maxlength' => '1000', 'rows' => '4'],
        ]) ?>
        <?= Penampil::komponen('kolom_centang', [
            'nama' => 'perlu_persetujuan_dosen', 'label' => 'Perlu persetujuan dosen',
            'tercentang' => ($isian['perlu_persetujuan_dosen'] ?? '') === '1',
            'bantuan' => 'Admin akan memilih dosen penyetuju sebelum layanan diproses.',
        ]) ?>
        <?= Penampil::komponen('kolom_centang', [
            'nama' => 'aktif', 'label' => 'Aktif',
            'tercentang' => ($isian['aktif'] ?? '') === '1',
            'bantuan' => 'Jenis layanan nonaktif tidak muncul pada formulir pengajuan.',
        ]) ?>
        <div class="baris">
            <button type="submit" class="tombol tombol-utama"><?= $sedangUbah ? 'Simpan perubahan' : 'Tambah jenis layanan' ?></button>
            <a class="tombol tombol-sekunder" href="/admin/jenis-layanan">Batal</a>
        </div>
    </form>
</section>
