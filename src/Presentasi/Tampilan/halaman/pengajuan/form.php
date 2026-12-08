<?php
use Presentasi\Tampilan\Penampil;

/** @var callable $aman */
/** @var list<\Domain\Entitas\JenisLayanan> $daftarJenis */
/** @var array<string, string> $isian */
/** @var array<string, string> $galat */
$jenisTerpilih = $isian['jenis_layanan_id'] ?? '';
$opsiJenis = ['' => 'Pilih jenis layanan'];
foreach ($daftarJenis as $jenis) {
    $opsiJenis[(string) $jenis->ambilId()] = $jenis->ambilKategori()->label() . ' - ' . $jenis->ambilNama();
}
?>
<section class="kartu" style="max-width: 720px;">
    <form class="tumpukan" method="post" action="/pengajuan" enctype="multipart/form-data" data-validasi>
        <?= Penampil::komponen('kolom_csrf') ?>

        <?= Penampil::komponen('kolom_pilihan', [
            'nama' => 'jenis_layanan_id', 'label' => 'Jenis layanan',
            'opsi' => $opsiJenis, 'nilai' => $jenisTerpilih, 'galat' => $galat['jenis_layanan_id'] ?? '',
        ]) ?>

        <?php foreach ($daftarJenis as $jenis): ?>
            <?php if ($jenis->ambilDeskripsi() !== null || $jenis->perluPersetujuanDosen()): ?>
                <p class="teks-meta" data-keterangan-jenis="<?= $aman($jenis->ambilId()) ?>" <?= (string) $jenis->ambilId() === $jenisTerpilih ? '' : 'hidden' ?>>
                    <?= $aman($jenis->ambilDeskripsi() ?? '') ?>
                    <?= $jenis->perluPersetujuanDosen() ? ' Layanan ini memerlukan persetujuan dosen.' : '' ?>
                </p>
            <?php endif; ?>
        <?php endforeach; ?>

        <?= Penampil::komponen('kolom_isian', [
            'nama' => 'judul', 'label' => 'Judul pengajuan',
            'nilai' => $isian['judul'] ?? '', 'galat' => $galat['judul'] ?? '',
            'bantuan' => 'Ringkas dan jelas, 5 sampai 150 karakter.',
            'atribut' => ['minlength' => '5', 'maxlength' => '150'],
        ]) ?>
        <?= Penampil::komponen('kolom_teks_panjang', [
            'nama' => 'deskripsi', 'label' => 'Uraian',
            'nilai' => $isian['deskripsi'] ?? '', 'galat' => $galat['deskripsi'] ?? '',
            'bantuan' => 'Jelaskan kebutuhan atau masalah Anda, minimal 10 karakter.',
            'atribut' => ['minlength' => '10', 'maxlength' => '5000', 'rows' => '6'],
        ]) ?>

        <div class="kolom-isian">
            <label for="isian-lampiran">Lampiran (opsional)</label>
            <input type="file" id="isian-lampiran" name="lampiran[]" multiple accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png"
                data-validasi-lampiran data-maks-berkas="3" data-maks-ukuran="2097152"
                <?= isset($galat['lampiran']) ? 'aria-invalid="true"' : '' ?> aria-describedby="isian-lampiran-bantuan isian-lampiran-galat">
            <span class="teks-bantuan" id="isian-lampiran-bantuan">PDF, JPG, atau PNG. Maksimal 3 berkas, masing-masing 2 MB.</span>
            <p class="pesan-galat" id="isian-lampiran-galat"><?= $aman($galat['lampiran'] ?? '') ?></p>
        </div>

        <div class="baris">
            <button type="submit" class="tombol tombol-utama">Kirim pengajuan</button>
            <a class="tombol tombol-sekunder" href="/pengajuan">Batal</a>
        </div>
    </form>
</section>
