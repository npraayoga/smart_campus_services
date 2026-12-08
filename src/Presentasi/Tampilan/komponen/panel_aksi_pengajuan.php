<?php
use Presentasi\Tampilan\Penampil;

/**
 * Panel tindakan pada halaman detail. Hanya menampilkan tindakan yang tersedia untuk pengguna dan status ini.
 *
 * @var callable $aman
 * @var int $idPengajuan
 * @var list<string> $aksiTersedia nilai AksiPengajuan
 * @var list<\Domain\Entitas\Pengguna> $daftarDosen
 */
$daftarDosen ??= [];
$tersedia = static fn (string $aksi): bool => in_array($aksi, $aksiTersedia, true);
$alamatAdmin = '/admin/pengajuan/' . $idPengajuan;
$alamatDosen = '/persetujuan/' . $idPengajuan;

$opsiDosen = ['' => 'Pilih dosen penyetuju'];
foreach ($daftarDosen as $dosen) {
    $opsiDosen[(string) $dosen->ambilId()] = $dosen->ambilNamaLengkap();
}
?>
<section class="kartu" aria-labelledby="judul-tindakan">
    <h2 id="judul-tindakan">Tindakan</h2>
    <div class="tumpukan-besar">

        <?php if ($tersedia('verifikasi')): ?>
            <form class="tumpukan" method="post" action="<?= $aman($alamatAdmin) ?>/verifikasi">
                <?= Penampil::komponen('kolom_csrf') ?>
                <p class="teks-redup">Periksa kelengkapan pengajuan dan lampirannya, lalu verifikasi agar dapat diteruskan.</p>
                <div><button type="submit" class="tombol tombol-utama">Verifikasi pengajuan</button></div>
            </form>
        <?php endif; ?>

        <?php if ($tersedia('disposisi')): ?>
            <form class="tumpukan" method="post" action="<?= $aman($alamatAdmin) ?>/disposisi" data-validasi>
                <?= Penampil::komponen('kolom_csrf') ?>
                <p class="teks-redup">Layanan ini memerlukan persetujuan dosen. Pilih dosen penyetuju.</p>
                <?= Penampil::komponen('kolom_pilihan', ['nama' => 'dosen_id', 'label' => 'Dosen penyetuju', 'opsi' => $opsiDosen]) ?>
                <div><button type="submit" class="tombol tombol-utama">Disposisikan ke dosen</button></div>
            </form>
        <?php endif; ?>

        <?php if ($tersedia('proses')): ?>
            <form class="tumpukan" method="post" action="<?= $aman($alamatAdmin) ?>/proses">
                <?= Penampil::komponen('kolom_csrf') ?>
                <p class="teks-redup">Layanan ini tidak memerlukan persetujuan dosen. Anda dapat langsung mulai memprosesnya.</p>
                <div><button type="submit" class="tombol tombol-utama">Mulai proses</button></div>
            </form>
        <?php endif; ?>

        <?php if ($tersedia('selesai')): ?>
            <form class="tumpukan" method="post" action="<?= $aman($alamatAdmin) ?>/selesai" data-validasi>
                <?= Penampil::komponen('kolom_csrf') ?>
                <?= Penampil::komponen('kolom_teks_panjang', [
                    'nama' => 'catatan', 'label' => 'Catatan penyelesaian',
                    'bantuan' => 'Catatan ini dapat dibaca pengaju, misalnya cara mengambil surat.',
                    'atribut' => ['maxlength' => '1000', 'rows' => '3'],
                ]) ?>
                <div><button type="submit" class="tombol tombol-utama">Tandai selesai</button></div>
            </form>
        <?php endif; ?>

        <?php if ($tersedia('setujui')): ?>
            <form class="tumpukan" method="post" action="<?= $aman($alamatDosen) ?>/setuju">
                <?= Penampil::komponen('kolom_csrf') ?>
                <?= Penampil::komponen('kolom_teks_panjang', [
                    'nama' => 'catatan', 'label' => 'Catatan persetujuan (opsional)', 'wajib' => false,
                    'atribut' => ['maxlength' => '1000', 'rows' => '2'],
                ]) ?>
                <div><button type="submit" class="tombol tombol-utama">Setujui pengajuan</button></div>
            </form>
        <?php endif; ?>

        <?php if ($tersedia('tolak') || $tersedia('tolak_persetujuan')): ?>
            <form class="tumpukan" method="post" action="<?= $aman($tersedia('tolak') ? $alamatAdmin . '/tolak' : $alamatDosen . '/tolak') ?>" data-validasi>
                <?= Penampil::komponen('kolom_csrf') ?>
                <?= Penampil::komponen('kolom_teks_panjang', [
                    'nama' => 'alasan', 'label' => 'Alasan penolakan',
                    'bantuan' => 'Alasan wajib diisi dan akan dibaca oleh pengaju.',
                    'atribut' => ['maxlength' => '1000', 'rows' => '3'],
                ]) ?>
                <div><button type="submit" class="tombol tombol-bahaya"
                    data-konfirmasi="Pengajuan yang ditolak tidak dapat diproses kembali."
                    data-judul-konfirmasi="Tolak pengajuan?" data-label-konfirmasi="Ya, tolak">Tolak pengajuan</button></div>
            </form>
        <?php endif; ?>

        <?php if ($tersedia('batalkan')): ?>
            <form method="post" action="/pengajuan/<?= $aman($idPengajuan) ?>/batal">
                <?= Penampil::komponen('kolom_csrf') ?>
                <button type="submit" class="tombol tombol-bahaya"
                    data-konfirmasi="Pengajuan yang dibatalkan tidak dapat dikembalikan."
                    data-judul-konfirmasi="Batalkan pengajuan?" data-label-konfirmasi="Ya, batalkan">Batalkan pengajuan</button>
            </form>
        <?php endif; ?>
    </div>
</section>
