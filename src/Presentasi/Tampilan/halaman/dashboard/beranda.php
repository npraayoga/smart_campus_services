<?php
use Presentasi\Tampilan\FormatTanggal;
use Presentasi\Tampilan\MenuNavigasi;
use Presentasi\Tampilan\Penampil;

/** @var callable $aman */
/** @var callable $ikon */
/** @var string $namaPengguna */
/** @var array{nama: string, peran: string} $pengguna */
/** @var \Aplikasi\Data\StatistikDashboard $statistik */
$pintasan = array_filter(
    MenuNavigasi::untukPeran($pengguna['peran']),
    static fn (array $butir): bool => $butir['kunci'] !== 'dashboard',
);
$alamatDaftar = $statistik->untukAdmin ? '/admin/pengajuan' : '/pengajuan';
?>
<div class="tumpukan-besar" id="dashboard" data-url-statistik="/api/dashboard/statistik" data-admin="<?= $statistik->untukAdmin ? '1' : '0' ?>">
    <section class="kartu">
        <h2>Halo, <?= $aman($namaPengguna) ?></h2>
        <p class="teks-redup">Anda masuk sebagai <?= $aman(MenuNavigasi::labelPeran($pengguna['peran'])) ?>.
            <?= $statistik->untukAdmin ? 'Berikut ringkasan seluruh layanan kampus.' : 'Berikut ringkasan pengajuan Anda.' ?></p>
    </section>

    <section aria-label="Ringkasan jumlah pengajuan" id="kartu-statistik">
        <?= Penampil::komponen('kartu_statistik_dashboard', ['statistik' => $statistik]) ?>
    </section>

    <?php if ($statistik->untukAdmin): ?>
        <div class="grid-dua">
            <section class="kartu">
                <h2>Pengajuan per jenis layanan</h2>
                <div class="wadah-grafik">
                    <canvas id="grafik-jenis-layanan" role="img" aria-label="Grafik batang pengajuan per jenis layanan"></canvas>
                </div>
                <p class="teks-redup keterangan-grafik" id="keterangan-jenis-layanan"></p>
            </section>
            <section class="kartu">
                <h2>Tren pengajuan 6 bulan terakhir</h2>
                <div class="wadah-grafik">
                    <canvas id="grafik-tren" role="img" aria-label="Grafik garis jumlah pengajuan per bulan"></canvas>
                </div>
                <p class="teks-redup keterangan-grafik" id="keterangan-tren"></p>
            </section>
        </div>
        <script type="application/json" id="data-awal-grafik"><?= json_encode([
            'perJenisLayanan' => $statistik->perJenisLayanan,
            'tren' => array_map(
                static fn (string $bulan, int $jumlah): array => ['label' => FormatTanggal::bulan($bulan), 'jumlah' => $jumlah],
                array_keys($statistik->trenBulanan ?? []),
                array_values($statistik->trenBulanan ?? []),
            ),
        ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?></script>
    <?php endif; ?>

    <section class="kartu">
        <div class="kepala-halaman kepala-kartu">
            <h2>Pengajuan terbaru</h2>
            <a class="tombol tombol-sekunder" href="<?= $aman($alamatDaftar) ?>">Lihat semua</a>
        </div>
        <div id="pengajuan-terbaru"><?= Penampil::komponen('terbaru_dashboard', ['statistik' => $statistik]) ?></div>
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
