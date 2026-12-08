<?php
use Presentasi\Tampilan\FormatTanggal;
use Presentasi\Tampilan\FormatUkuranBerkas;
use Presentasi\Tampilan\Penampil;

/** @var callable $aman */
/** @var callable $ikon */
/** @var \Aplikasi\Data\DetailPengajuan $detail */
/** @var bool $bolehBatal */
/** @var list<array{label: string, keadaan: string}> $langkah */
$pengajuan = $detail->pengajuan;
$relasi = $pengajuan->ambilRelasi();
$status = $pengajuan->ambilStatus();
?>
<div class="tumpukan-besar">
    <section class="kartu">
        <div class="kepala-halaman" style="margin-bottom: var(--jarak-4);">
            <div>
                <p class="teks-meta">Nomor tiket</p>
                <h2><?= $aman($pengajuan->ambilKodeTiket()) ?></h2>
            </div>
            <?= Penampil::komponen('badge_status', ['status' => $status->value]) ?>
        </div>
        <h3><?= $aman($pengajuan->ambilJudul()) ?></h3>

        <dl class="daftar-rincian">
            <div><dt>Jenis layanan</dt><dd><?= $aman($relasi?->namaJenisLayanan) ?></dd></div>
            <div><dt>Pengaju</dt><dd><?= $aman($relasi?->namaPengaju) ?></dd></div>
            <div><dt>Tanggal diajukan</dt><dd><?= $aman(FormatTanggal::tanggalWaktu($pengajuan->ambilDibuatPada())) ?></dd></div>
            <div><dt>Terakhir diperbarui</dt><dd><?= $aman(FormatTanggal::tanggalWaktu($pengajuan->ambilDiperbaruiPada())) ?></dd></div>
            <?php if ($relasi?->namaDosenPenyetuju !== null): ?>
                <div><dt>Dosen penyetuju</dt><dd><?= $aman($relasi->namaDosenPenyetuju) ?></dd></div>
            <?php endif; ?>
            <?php if ($relasi?->namaPenangan !== null): ?>
                <div><dt>Ditangani oleh</dt><dd><?= $aman($relasi->namaPenangan) ?></dd></div>
            <?php endif; ?>
        </dl>
    </section>

    <?php if ($pengajuan->ambilCatatanAkhir() !== null && $pengajuan->ambilCatatanAkhir() !== ''): ?>
        <?= Penampil::komponen('pemberitahuan', [
            'jenis' => $status->value === 'ditolak' ? 'bahaya' : 'sukses',
            'judul' => $status->value === 'ditolak' ? 'Alasan penolakan' : 'Catatan penyelesaian',
            'pesan' => $pengajuan->ambilCatatanAkhir(),
        ]) ?>
    <?php elseif ($status->value === 'dibatalkan'): ?>
        <?= Penampil::komponen('pemberitahuan', ['jenis' => 'info', 'judul' => 'Pengajuan dibatalkan.', 'pesan' => 'Pengajuan ini dibatalkan oleh pengaju.']) ?>
    <?php endif; ?>

    <section class="kartu">
        <h2>Tahapan status</h2>
        <?= Penampil::komponen('stepper_status', ['langkah' => $langkah]) ?>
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
            <?= Penampil::komponen('linimasa_riwayat', ['riwayat' => $detail->riwayat]) ?>
        </section>
    </div>

    <div class="baris">
        <?php if ($bolehBatal): ?>
            <form method="post" action="/pengajuan/<?= $aman($pengajuan->ambilId()) ?>/batal">
                <?= Penampil::komponen('kolom_csrf') ?>
                <button type="submit" class="tombol tombol-bahaya"
                    data-konfirmasi="Pengajuan yang dibatalkan tidak dapat dikembalikan."
                    data-judul-konfirmasi="Batalkan pengajuan?" data-label-konfirmasi="Ya, batalkan">Batalkan pengajuan</button>
            </form>
        <?php endif; ?>
        <a class="tombol tombol-sekunder" href="<?= $aman($pengguna['peran'] === 'admin' ? '/dashboard' : '/pengajuan') ?>">Kembali</a>
    </div>
</div>
