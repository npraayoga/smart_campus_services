<?php
/** @var callable $aman */
/** @var string $status nilai status pengajuan, misalnya "menunggu_persetujuan" */
$label = [
    'diajukan' => 'Diajukan',
    'diverifikasi' => 'Diverifikasi',
    'menunggu_persetujuan' => 'Menunggu Persetujuan',
    'diproses' => 'Diproses',
    'selesai' => 'Selesai',
    'ditolak' => 'Ditolak',
    'dibatalkan' => 'Dibatalkan',
][$status] ?? $status;
?>
<span class="badge-status status-<?= $aman(str_replace('_', '-', $status)) ?>"><span class="titik" aria-hidden="true"></span><?= $aman($label) ?></span>
