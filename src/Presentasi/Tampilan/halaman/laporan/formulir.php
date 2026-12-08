<?php
/** @var callable $aman */
/** @var callable $ikon */
/** @var list<\Domain\Entitas\JenisLayanan> $daftarJenis */
/** @var list<\Domain\NilaiEnum\StatusPengajuan> $daftarStatus */
/** @var array<string, string> $saringan */
?>
<div class="tumpukan-besar">
    <section class="kartu">
        <h2>Laporan rekap pengajuan</h2>
        <p class="teks-redup">Pilih periode dan saringan, lalu unduh laporan dalam format PDF. Kosongkan semua isian untuk mencetak seluruh pengajuan.</p>
    </section>

    <form class="kartu tumpukan" method="get" action="/laporan/unduh">
        <div class="grid-saringan">
            <div class="kolom-isian">
                <label for="laporan-tanggal-mulai">Dari tanggal</label>
                <input type="date" id="laporan-tanggal-mulai" name="tanggal_mulai" value="<?= $aman($saringan['tanggal_mulai']) ?>">
            </div>
            <div class="kolom-isian">
                <label for="laporan-tanggal-akhir">Sampai tanggal</label>
                <input type="date" id="laporan-tanggal-akhir" name="tanggal_akhir" value="<?= $aman($saringan['tanggal_akhir']) ?>">
            </div>
            <div class="kolom-isian">
                <label for="laporan-status">Status</label>
                <select id="laporan-status" name="status">
                    <option value="">Semua status</option>
                    <?php foreach ($daftarStatus as $status): ?>
                        <option value="<?= $aman($status->value) ?>"<?= $status->value === $saringan['status'] ? ' selected' : '' ?>><?= $aman($status->label()) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="kolom-isian">
                <label for="laporan-jenis">Jenis layanan</label>
                <select id="laporan-jenis" name="jenis">
                    <option value="">Semua jenis</option>
                    <?php foreach ($daftarJenis as $jenis): ?>
                        <option value="<?= $aman($jenis->ambilId()) ?>"<?= (string) $jenis->ambilId() === $saringan['jenis'] ? ' selected' : '' ?>><?= $aman($jenis->ambilNama()) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="baris">
            <button type="submit" class="tombol tombol-utama"><?= $ikon('laporan') ?> Unduh PDF</button>
        </div>
    </form>
</div>
