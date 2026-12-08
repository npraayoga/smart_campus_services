<?php
use Presentasi\Tampilan\FormatTanggal;
use Presentasi\Tampilan\Penampil;

/**
 * @var callable $aman
 * @var list<\Domain\Entitas\PengajuanLayanan> $daftar
 * @var bool $tampilkanPengaju
 */
$tampilkanPengaju ??= false;
?>
<div class="tabel-gulir">
    <table class="tabel tabel-responsif">
        <thead>
            <tr>
                <th scope="col">Nomor tiket</th>
                <th scope="col">Tanggal</th>
                <?php if ($tampilkanPengaju): ?><th scope="col">Pengaju</th><?php endif; ?>
                <th scope="col">Jenis layanan</th>
                <th scope="col">Judul</th>
                <th scope="col">Status</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($daftar as $pengajuan): ?>
            <tr>
                <td data-label="Nomor tiket"><a href="/pengajuan/<?= $aman($pengajuan->ambilId()) ?>"><?= $aman($pengajuan->ambilKodeTiket()) ?></a></td>
                <td data-label="Tanggal"><?= $aman(FormatTanggal::tanggal($pengajuan->ambilDibuatPada())) ?></td>
                <?php if ($tampilkanPengaju): ?><td data-label="Pengaju"><?= $aman($pengajuan->ambilRelasi()?->namaPengaju) ?></td><?php endif; ?>
                <td data-label="Jenis layanan"><?= $aman($pengajuan->ambilRelasi()?->namaJenisLayanan) ?></td>
                <td data-label="Judul"><?= $aman($pengajuan->ambilJudul()) ?></td>
                <td data-label="Status"><?= Penampil::komponen('badge_status', ['status' => $pengajuan->ambilStatus()->value]) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
