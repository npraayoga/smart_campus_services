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
/** @var callable|null $ringkasanNotifikasi mengembalikan RingkasanNotifikasi (jumlah belum dibaca dan penanda terakhir) */
$menuAktif ??= '';
$ringkasan = isset($ringkasanNotifikasi) ? $ringkasanNotifikasi() : new \Aplikasi\Data\RingkasanNotifikasi(0, 0);
$jumlahNotifikasi = $ringkasan->belumDibaca;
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
                <div class="menu-notifikasi" id="menu-notifikasi" data-id-terakhir="<?= $aman($ringkasan->idTerakhir) ?>">
                    <a class="tombol tombol-ikon tombol-lonceng" id="tombol-lonceng" href="/notifikasi"
                        aria-haspopup="true" aria-expanded="false" aria-controls="panel-notifikasi"
                        aria-label="Notifikasi, <?= $aman($jumlahNotifikasi) ?> belum dibaca">
                        <?= $ikon('notifikasi', 24) ?>
                        <span class="penghitung-notifikasi" id="penghitung-notifikasi"<?= $jumlahNotifikasi > 0 ? '' : ' hidden' ?>><?= $jumlahNotifikasi > 99 ? '99+' : $aman($jumlahNotifikasi) ?></span>
                    </a>
                    <div class="panel-notifikasi" id="panel-notifikasi" role="region" aria-label="Notifikasi terbaru" hidden>
                        <div class="kepala-panel-notifikasi">
                            <strong>Notifikasi</strong>
                            <button type="button" class="tombol-teks" data-baca-semua>Tandai semua dibaca</button>
                        </div>
                        <div id="isi-panel-notifikasi" class="isi-panel-notifikasi"></div>
                        <a class="lihat-semua-notifikasi" href="/notifikasi">Lihat semua notifikasi</a>
                    </div>
                </div>
            </header>
            <main id="konten" class="konten">
                <?= Penampil::komponen('pesan_kilat') ?>
                <?= $isi ?>
            </main>
        </div>
    </div>
    <div id="wadah-toast" class="wadah-toast" aria-live="polite"></div>
    <script src="/aset/js/klienApi.js" defer></script>
    <script src="/aset/js/laciMenu.js" defer></script>
    <script src="/aset/js/toast.js" defer></script>
    <script src="/aset/js/notifikasi.js" defer></script>
    <script src="/aset/js/panelNotifikasi.js" defer></script>
    <script src="/aset/js/tandaiNotifikasi.js" defer></script>
    <script src="/aset/js/dialogKonfirmasi.js" defer></script>
    <script src="/aset/js/validasiFormulir.js" defer></script>
    <script src="/aset/js/pollingStatus.js" defer></script>
    <script src="/aset/js/validasiLampiran.js" defer></script>
    <script src="/aset/js/keteranganJenisLayanan.js" defer></script>
    <script src="/aset/js/cegahKirimGanda.js" defer></script>
    <?php foreach ($skripTambahan ?? [] as $alamatSkrip): ?>
    <script src="<?= $aman($alamatSkrip) ?>" defer></script>
    <?php endforeach; ?>
</body>
</html>
