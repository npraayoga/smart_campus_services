<?php
use Presentasi\Tampilan\MenuNavigasi;
use Presentasi\Tampilan\Penampil;

/** @var callable $aman */
/** @var callable $ikon */
/** @var \Aplikasi\Data\HalamanHasil $hasil */
/** @var string $kataKunci */
/** @var string $peranTerpilih */
/** @var int|null $idSaya */
/** @var array<string, string> $parameterKueri */
?>
<div class="tumpukan-besar">
    <div class="kepala-halaman">
        <p class="teks-redup"><?= $aman($hasil->total) ?> pengguna ditemukan.</p>
        <a class="tombol tombol-utama" href="/admin/pengguna/tambah"><?= $ikon('pengguna') ?> Tambah Pengguna</a>
    </div>

    <form class="kartu bilah-filter" method="get" action="/admin/pengguna">
        <div class="kolom-isian">
            <label for="filter-cari">Cari pengguna</label>
            <input type="search" id="filter-cari" name="cari" value="<?= $aman($kataKunci) ?>" placeholder="Nama, email, atau nomor induk">
        </div>
        <div class="kolom-isian">
            <label for="filter-peran">Peran</label>
            <select id="filter-peran" name="peran">
                <?php foreach (['' => 'Semua peran', 'admin' => 'Administrator', 'dosen' => 'Dosen', 'mahasiswa' => 'Mahasiswa'] as $nilai => $teks): ?>
                    <option value="<?= $aman($nilai) ?>"<?= $nilai === $peranTerpilih ? ' selected' : '' ?>><?= $aman($teks) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="tombol tombol-sekunder">Terapkan</button>
    </form>

    <?php if ($hasil->butir === []): ?>
        <section class="kartu keadaan-kosong">
            <?= $ikon('kosong', 40) ?>
            <h2>Pengguna tidak ditemukan</h2>
            <p class="teks-redup">Coba ubah kata kunci atau pilihan peran.</p>
        </section>
    <?php else: ?>
        <section class="kartu">
            <div class="tabel-gulir">
                <table class="tabel tabel-responsif">
                    <thead>
                        <tr><th scope="col">Nama</th><th scope="col">Peran</th><th scope="col">Nomor induk</th><th scope="col">Status</th><th scope="col">Aksi</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($hasil->butir as $pengguna): ?>
                        <?php $sayaSendiri = $pengguna->ambilId() === $idSaya; ?>
                        <tr>
                            <td data-label="Nama">
                                <strong><?= $aman($pengguna->ambilNamaLengkap()) ?></strong><?= $sayaSendiri ? ' (Anda)' : '' ?><br>
                                <span class="teks-meta"><?= $aman($pengguna->ambilEmail()) ?></span>
                            </td>
                            <td data-label="Peran"><?= $aman(MenuNavigasi::labelPeran($pengguna->ambilPeran()->value)) ?></td>
                            <td data-label="Nomor induk"><?= $aman($pengguna->ambilNomorInduk() ?? '-') ?></td>
                            <td data-label="Status">
                                <span class="badge-status <?= $pengguna->apakahAktif() ? 'status-selesai' : 'status-dibatalkan' ?>"><span class="titik" aria-hidden="true"></span><?= $pengguna->apakahAktif() ? 'Aktif' : 'Nonaktif' ?></span>
                            </td>
                            <td data-label="Aksi">
                                <div class="aksi-baris">
                                    <a class="tombol tombol-sekunder" href="/admin/pengguna/<?= $aman($pengguna->ambilId()) ?>/ubah">Ubah</a>
                                    <form method="post" action="/admin/pengguna/<?= $aman($pengguna->ambilId()) ?>/reset-kata-sandi">
                                        <?= Penampil::komponen('kolom_csrf') ?>
                                        <button type="submit" class="tombol tombol-sekunder"
                                            data-konfirmasi="Kata sandi <?= $aman($pengguna->ambilNamaLengkap()) ?> akan diganti dengan kata sandi sementara."
                                            data-judul-konfirmasi="Reset kata sandi?" data-label-konfirmasi="Ya, reset">Reset sandi</button>
                                    </form>
                                    <?php if (!$sayaSendiri): ?>
                                        <form method="post" action="/admin/pengguna/<?= $aman($pengguna->ambilId()) ?>/status">
                                            <?= Penampil::komponen('kolom_csrf') ?>
                                            <input type="hidden" name="aktif" value="<?= $pengguna->apakahAktif() ? '0' : '1' ?>">
                                            <?php if ($pengguna->apakahAktif()): ?>
                                                <button type="submit" class="tombol tombol-bahaya"
                                                    data-konfirmasi="<?= $aman($pengguna->ambilNamaLengkap()) ?> tidak akan bisa masuk sampai diaktifkan kembali."
                                                    data-judul-konfirmasi="Nonaktifkan akun?" data-label-konfirmasi="Ya, nonaktifkan">Nonaktifkan</button>
                                            <?php else: ?>
                                                <button type="submit" class="tombol tombol-utama">Aktifkan</button>
                                            <?php endif; ?>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <?= Penampil::komponen('paginasi', [
            'halaman' => $hasil->halaman,
            'totalHalaman' => $hasil->totalHalaman(),
            'alamatDasar' => '/admin/pengguna',
            'parameterKueri' => $parameterKueri,
        ]) ?>
    <?php endif; ?>
</div>
