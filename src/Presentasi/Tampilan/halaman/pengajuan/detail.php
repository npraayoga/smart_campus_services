<?php
use Presentasi\Tampilan\FormatUkuranBerkas;
use Presentasi\Tampilan\Penampil;

/** @var callable $aman */
/** @var callable $ikon */
/** @var \Aplikasi\Data\DetailPengajuan $detail */
/** @var list<string> $aksiTersedia */
/** @var list<\Domain\Entitas\Pengguna> $daftarDosen */
/** @var string $alamatKembali */
/** @var bool $bolehCetakBukti */
/** @var int $versi */
/** @var list<array{label: string, keadaan: string}> $langkah */
$pengajuan = $detail->pengajuan;
$status = $pengajuan->ambilStatus();
?>
<div class="tumpukan-besar"
    data-polling-status
    data-url-status="/api/pengajuan/<?= $aman($pengajuan->ambilId()) ?>/status"
    data-versi="<?= $aman($versi) ?>"
    data-final="<?= $status->apakahFinal() ? '1' : '0' ?>">

    <section class="kartu">
        <div class="kepala-halaman" style="margin-bottom: var(--jarak-4);">
            <div>
                <p class="teks-meta">Nomor tiket</p>
                <h2><?= $aman($pengajuan->ambilKodeTiket()) ?></h2>
            </div>
            <div id="badge-status-pengajuan" aria-live="polite"><?= Penampil::komponen('badge_status', ['status' => $status->value]) ?></div>
        </div>
        <h3><?= $aman($pengajuan->ambilJudul()) ?></h3>
        <div id="rincian-pengajuan"><?= Penampil::komponen('rincian_pengajuan', ['pengajuan' => $pengajuan]) ?></div>
    </section>

    <div id="catatan-pengajuan"><?= Penampil::komponen('catatan_pengajuan', ['pengajuan' => $pengajuan]) ?></div>

    <div id="area-tindakan" data-aksi="<?= $aman(implode(',', $aksiTersedia)) ?>">
        <?php if ($aksiTersedia !== []): ?>
            <?= Penampil::komponen('panel_aksi_pengajuan', [
                'idPengajuan' => $pengajuan->ambilId(),
                'aksiTersedia' => $aksiTersedia,
                'daftarDosen' => $daftarDosen,
            ]) ?>
        <?php endif; ?>
    </div>

    <section class="kartu">
        <h2>Tahapan status</h2>
        <div id="stepper-pengajuan"><?= Penampil::komponen('stepper_status', ['langkah' => $langkah]) ?></div>
    </section>

    <div class="grid-dua">
        <section class="kartu">
            <h2>Uraian</h2>
            <p style="white-space: pre-line;"><?= $aman($pengajuan->ambilDeskripsi()) ?></p>

            <h3 style="margin-top: var(--jarak-5);">Lampiran</h3>
            <?php if ($detail->lampiran === []): ?>
                <p class="teks-redup">Tidak ada lampiran.</p>
            <?php else: ?>
                <ul class="daftar-lampiran">
                    <?php foreach ($detail->lampiran as $lampiran): ?>
                        <li>
                            <a href="/pengajuan/<?= $aman($pengajuan->ambilId()) ?>/lampiran/<?= $aman($lampiran->ambilId()) ?>"><?= $aman($lampiran->ambilNamaBerkas()) ?></a>
                            <span class="teks-meta">(<?= $aman(FormatUkuranBerkas::bacaan($lampiran->ambilUkuran())) ?>)</span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>

        <section class="kartu">
            <h2>Riwayat status</h2>
            <div id="riwayat-pengajuan"><?= Penampil::komponen('linimasa_riwayat', ['riwayat' => $detail->riwayat]) ?></div>
        </section>
    </div>

    <div class="baris">
        <a class="tombol tombol-sekunder" href="<?= $aman($alamatKembali) ?>">Kembali</a>
        <?php if ($bolehCetakBukti): ?>
            <a class="tombol tombol-sekunder" href="/pengajuan/<?= $aman($pengajuan->ambilId()) ?>/bukti"><?= $ikon('laporan') ?> Unduh bukti PDF</a>
        <?php endif; ?>
    </div>
</div>
