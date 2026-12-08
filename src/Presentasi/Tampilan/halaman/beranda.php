<?php
/** @var callable $aman */
/** @var string $namaAplikasi */
/** @var array $kesehatan */
$basisData = $kesehatan['basis_data'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $aman($namaAplikasi) ?></title>
</head>
<body style="font-family: system-ui, sans-serif; background: #FBF8F6; color: #2A2528; margin: 0; padding: 2rem;">
    <main style="max-width: 560px; margin: 0 auto; background: #fff; border: 1px solid #EBE3E0; border-radius: 12px; padding: 1.5rem;">
        <h1 style="font-size: 1.5rem; margin-top: 0;"><?= $aman($namaAplikasi) ?></h1>
        <p>Kerangka proyek (Fase 0) berjalan.</p>
        <ul>
            <li>Versi PHP: <?= $aman($kesehatan['versi_php']) ?></li>
            <li>Basis data: <strong><?= $basisData['tersambung'] ? 'Tersambung' : 'Gagal' ?></strong>
                (<?= $aman($basisData['pesan']) ?>)</li>
            <li>Jumlah tabel: <?= $aman($basisData['jumlah_tabel']) ?></li>
        </ul>
    </main>
</body>
</html>
