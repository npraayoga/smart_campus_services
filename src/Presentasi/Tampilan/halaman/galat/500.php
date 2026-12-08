<?php
/** @var callable $aman */
/** @var string|null $pesan */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Terjadi kesalahan</title>
</head>
<body style="font-family: system-ui, sans-serif; background: #FBF8F6; color: #2A2528; padding: 2rem;">
    <main style="max-width: 560px; margin: 0 auto;">
        <h1>Terjadi kesalahan</h1>
        <p>Maaf, ada gangguan pada sistem. Silakan coba lagi beberapa saat lagi.</p>
        <?php if (!empty($pesan)): ?>
            <p style="color: #B42318;">Rincian (mode debug): <?= $aman($pesan) ?></p>
        <?php endif; ?>
    </main>
</body>
</html>
