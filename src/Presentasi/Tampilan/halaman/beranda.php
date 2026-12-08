<?php
/** @var callable $aman */
/** @var array $kesehatan */
$basisData = $kesehatan['basis_data'];
?>
<div class="tumpukan">
    <h1>Kerangka proyek berjalan</h1>
    <ul class="tumpukan" style="margin:0; padding-left: 1.2rem;">
        <li>Versi PHP: <?= $aman($kesehatan['versi_php']) ?></li>
        <li>Basis data: <strong><?= $basisData['tersambung'] ? 'Tersambung' : 'Gagal' ?></strong>
            <span class="teks-meta">(<?= $aman($basisData['pesan']) ?>, <?= $aman($basisData['jumlah_tabel']) ?> tabel)</span></li>
    </ul>
    <a class="tombol tombol-utama" href="/contoh-komponen">Lihat contoh komponen</a>
</div>
