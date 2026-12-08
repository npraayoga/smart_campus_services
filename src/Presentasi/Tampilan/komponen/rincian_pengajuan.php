<?php
use Presentasi\Tampilan\FormatTanggal;

/**
 * @var callable $aman
 * @var \Domain\Entitas\PengajuanLayanan $pengajuan
 */
$relasi = $pengajuan->ambilRelasi();
?>
<dl class="daftar-rincian">
    <div><dt>Jenis layanan</dt><dd><?= $aman($relasi?->namaJenisLayanan) ?></dd></div>
    <div><dt>Pengaju</dt><dd><?= $aman($relasi?->namaPengaju) ?></dd></div>
    <div><dt>Tanggal diajukan</dt><dd><?= $aman(FormatTanggal::tanggalWaktu($pengajuan->ambilDibuatPada())) ?></dd></div>
    <div><dt>Terakhir diperbarui</dt><dd><?= $aman(FormatTanggal::tanggalWaktu($pengajuan->ambilDiperbaruiPada())) ?></dd></div>
    <?php if ($relasi?->namaDosenPenyetuju !== null): ?>
        <div><dt>Dosen penyetuju</dt><dd><?= $aman($relasi->namaDosenPenyetuju) ?></dd></div>
    <?php endif; ?>
    <?php if ($relasi?->namaPenangan !== null): ?>
        <div><dt>Ditangani oleh</dt><dd><?= $aman($relasi->namaPenangan) ?></dd></div>
    <?php endif; ?>
</dl>
