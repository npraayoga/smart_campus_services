<?php
use Presentasi\Tampilan\MenuNavigasi;
use Presentasi\Tampilan\Penampil;

/** @var callable $aman */
/** @var callable $ikon */
/** @var string $namaAplikasi */
/** @var string $isi */
/** @var string $judulHalaman */
/** @var string $menuAktif kunci menu yang sedang dibuka */
/** @var array{nama: string, peran: string} $pengguna */
/** @var int $jumlahNotifikasi */
$menuAktif ??= '';
$jumlahNotifikasi ??= 0;
require __DIR__ . '/kepala.php';
?>
<body>
    <a class="lompat-ke-konten" href="#konten">Lewati ke konten</a>
    <div class="aplikasi">
        <aside class="sidebar" id="sidebar" aria-label="Menu utama">
            <a class="logo" href="/dashboard">
                <span class="tanda"><?= $ikon('logo') ?></span>
                <span><?= $aman($namaAplikasi) ?></span>
            </a>
            <nav aria-label="Navigasi">
                <ul class="menu">
                    <?php foreach (MenuNavigasi::untukPeran($pengguna['peran']) as $butir): ?>
                        <li>
                            <a href="<?= $aman($butir['alamat']) ?>"<?= $butir['kunci'] === $menuAktif ? ' aria-current="page"' : '' ?>>
                                <?= $ikon($butir['ikon']) ?>
                                <span><?= $aman($butir['label']) ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>
            <div class="profil-sidebar">
                <div>
                    <div class="nama"><?= $aman($pengguna['nama']) ?></div>
                    <div class="peran"><?= $aman(MenuNavigasi::labelPeran($pengguna['peran'])) ?></div>
                </div>
                <div class="baris">
                    <a class="tombol tombol-sekunder" href="/profil"><?= $ikon('profil') ?> Profil</a>
                    <form method="post" action="/keluar">
                        <?= Penampil::komponen('kolom_csrf') ?>
                        <button type="submit" class="tombol tombol-sekunder" data-konfirmasi="Anda akan keluar dari akun ini." data-judul-konfirmasi="Keluar?" data-label-konfirmasi="Ya, keluar">
                            <?= $ikon('keluar') ?> Keluar
                        </button>
                    </form>
                </div>
            </div>
        </aside>
        <div class="sidebar-latar" id="sidebar-latar" hidden></div>

        <div class="area-utama">
            <header class="bilah-atas">
                <button type="button" class="tombol tombol-ikon tombol-menu" data-buka-menu aria-controls="sidebar" aria-expanded="false" aria-label="Buka menu">
                    <?= $ikon('menu', 24) ?>
                </button>
                <h1><?= $aman($judulHalaman) ?></h1>
                <a class="tombol tombol-ikon tombol-lonceng" href="/notifikasi" aria-label="Notifikasi">
                    <?= $ikon('notifikasi', 24) ?>
                    <span class="penghitung-notifikasi" id="penghitung-notifikasi"<?= $jumlahNotifikasi > 0 ? '' : ' hidden' ?>><?= $aman($jumlahNotifikasi) ?></span>
                </a>
            </header>
            <main id="konten" class="konten">
                <?= Penampil::komponen('pesan_kilat') ?>
                <?= $isi ?>
            </main>
        </div>
    </div>
    <div id="wadah-toast" class="wadah-toast" aria-live="polite"></div>
    <script src="/aset/js/laciMenu.js" defer></script>
    <script src="/aset/js/toast.js" defer></script>
    <script src="/aset/js/dialogKonfirmasi.js" defer></script>
    <script src="/aset/js/validasiFormulir.js" defer></script>
    <script src="/aset/js/pollingStatus.js" defer></script>
    <script src="/aset/js/validasiLampiran.js" defer></script>
    <script src="/aset/js/keteranganJenisLayanan.js" defer></script>
    <script src="/aset/js/cegahKirimGanda.js" defer></script>
</body>
</html>
