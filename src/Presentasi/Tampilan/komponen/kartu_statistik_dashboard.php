<?php
use Domain\NilaiEnum\StatusPengajuan;

/**
 * Kartu angka dashboard. Setiap angka punya data-statistik agar bisa diperbarui JavaScript.
 *
 * @var callable $aman
 * @var \Aplikasi\Data\StatistikDashboard $statistik
 */
$format = static fn (?float $nilai): string => $nilai === null ? '-' : number_format($nilai, 1, ',', '.');
?>
<div class="grid-statistik">
    <div class="kartu-statistik">
        <span class="angka" data-statistik="total"><?= $aman($statistik->total) ?></span>
        <span class="label"><?= $statistik->untukAdmin ? 'Total pengajuan' : 'Total pengajuan saya' ?></span>
    </div>
    <?php if ($statistik->menungguPersetujuan !== null): ?>
        <div class="kartu-statistik kartu-statistik-penting">
            <span class="angka" data-statistik="menungguPersetujuan"><?= $aman($statistik->menungguPersetujuan) ?></span>
            <span class="label"><a href="/persetujuan">Menunggu persetujuan Anda</a></span>
        </div>
    <?php endif; ?>
    <?php foreach (StatusPengajuan::cases() as $status): ?>
        <div class="kartu-statistik">
            <span class="angka" data-statistik="status-<?= $aman($status->value) ?>"><?= $aman($statistik->perStatus[$status->value] ?? 0) ?></span>
            <span class="label"><?= $aman($status->label()) ?></span>
        </div>
    <?php endforeach; ?>
    <?php if ($statistik->untukAdmin): ?>
        <div class="kartu-statistik">
            <span class="angka" data-statistik="rataRataHari"><?= $aman($format($statistik->rataRataHariPenyelesaian)) ?></span>
            <span class="label">Rata-rata penyelesaian (hari)</span>
        </div>
    <?php endif; ?>
</div>
