<?php
/** @var callable $aman */
/** @var string $namaAplikasi */
/** @var string|null $judulHalaman */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php if (!empty($tokenCsrf)): ?><meta name="token-csrf" content="<?= $aman($tokenCsrf) ?>"><?php endif; ?>
    <title><?= $aman(isset($judulHalaman) ? $judulHalaman . ' - ' . $namaAplikasi : $namaAplikasi) ?></title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="stylesheet" href="/aset/css/dasar.css">
    <link rel="stylesheet" href="/aset/css/komponen.css">
    <link rel="stylesheet" href="/aset/css/halaman.css">
</head>
