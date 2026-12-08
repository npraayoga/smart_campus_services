<?php
use Presentasi\Tampilan\MenuNavigasi;

/** @var callable $aman */
/** @var callable $ikon */
/** @var string $namaPengguna */
/** @var array{nama: string, peran: string} $pengguna */
$pintasan = array_filter(
    MenuNavigasi::untukPeran($pengguna['peran']),
    static fn (array $butir): bool => $butir['kunci'] !== 'dashboard',
);
?>
<div class="tumpukan-besar">
    <section class="kartu">
        <h2>Halo, <?= $aman($namaPengguna) ?></h2>
        <p class="teks-redup">Anda masuk sebagai <?= $aman(MenuNavigasi::labelPeran($pengguna['peran'])) ?>. Ringkasan dan grafik layanan akan tampil di halaman ini.</p>
    </section>

    <section class="kartu">
        <h2>Menu cepat</h2>
        <div class="baris">
            <?php foreach ($pintasan as $butir): ?>
                <a class="tombol tombol-sekunder" href="<?= $aman($butir['alamat']) ?>"><?= $ikon($butir['ikon']) ?> <?= $aman($butir['label']) ?></a>
            <?php endforeach; ?>
        </div>
    </section>
</div>
