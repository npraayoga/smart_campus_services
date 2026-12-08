<?php
/** @var callable $aman */
/** @var callable $ikon */
/** @var list<\Domain\Entitas\JenisLayanan> $daftarJenis */
?>
<div class="tumpukan-besar">
    <div class="kepala-halaman">
        <p class="teks-redup"><?= $aman(count($daftarJenis)) ?> jenis layanan terdaftar.</p>
        <a class="tombol tombol-utama" href="/admin/jenis-layanan/tambah"><?= $ikon('jenis-layanan') ?> Tambah Jenis Layanan</a>
    </div>

    <section class="kartu">
        <div class="tabel-gulir">
            <table class="tabel tabel-responsif">
                <thead>
                    <tr><th scope="col">Nama layanan</th><th scope="col">Kategori</th><th scope="col">Persetujuan dosen</th><th scope="col">Status</th><th scope="col">Aksi</th></tr>
                </thead>
                <tbody>
                <?php foreach ($daftarJenis as $jenis): ?>
                    <tr>
                        <td data-label="Nama layanan"><strong><?= $aman($jenis->ambilNama()) ?></strong></td>
                        <td data-label="Kategori"><?= $aman($jenis->ambilKategori()->label()) ?></td>
                        <td data-label="Persetujuan dosen"><?= $jenis->perluPersetujuanDosen() ? 'Perlu' : 'Tidak perlu' ?></td>
                        <td data-label="Status">
                            <span class="badge-status <?= $jenis->apakahAktif() ? 'status-selesai' : 'status-dibatalkan' ?>"><span class="titik" aria-hidden="true"></span><?= $jenis->apakahAktif() ? 'Aktif' : 'Nonaktif' ?></span>
                        </td>
                        <td data-label="Aksi"><div class="aksi-baris"><a class="tombol tombol-sekunder" href="/admin/jenis-layanan/<?= $aman($jenis->ambilId()) ?>/ubah">Ubah</a></div></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
