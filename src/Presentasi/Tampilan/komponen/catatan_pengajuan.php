<?php
use Presentasi\Tampilan\Penampil;

/**
 * Pesan hasil akhir pengajuan: alasan penolakan, catatan penyelesaian, atau info pembatalan.
 *
 * @var callable $aman
 * @var \Domain\Entitas\PengajuanLayanan $pengajuan
 */
$status = $pengajuan->ambilStatus()->value;
$catatan = $pengajuan->ambilCatatanAkhir();
?>
<?php if ($catatan !== null && $catatan !== ''): ?>
    <?= Penampil::komponen('pemberitahuan', [
        'jenis' => $status === 'ditolak' ? 'bahaya' : 'sukses',
        'judul' => $status === 'ditolak' ? 'Alasan penolakan' : 'Catatan penyelesaian',
        'pesan' => $catatan,
    ]) ?>
<?php elseif ($status === 'dibatalkan'): ?>
    <?= Penampil::komponen('pemberitahuan', ['jenis' => 'info', 'judul' => 'Pengajuan dibatalkan.', 'pesan' => 'Pengajuan ini dibatalkan oleh pengaju.']) ?>
<?php endif; ?>
