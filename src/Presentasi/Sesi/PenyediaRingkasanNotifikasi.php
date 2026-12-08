<?php

declare(strict_types=1);

namespace Presentasi\Sesi;

use Aplikasi\Data\RingkasanNotifikasi;
use Aplikasi\KasusPenggunaan\Notifikasi\AmbilRingkasanNotifikasi;

/**
 * Menyediakan jumlah notifikasi belum dibaca untuk lonceng. Dibuat sebagai objek yang dapat dipanggil
 * (bukan Closure) agar tidak dihitung otomatis; query hanya berjalan saat tata letak benar-benar memintanya.
 */
final class PenyediaRingkasanNotifikasi
{
    private ?RingkasanNotifikasi $hasil = null;

    public function __construct(
        private readonly PenggunaSaatIni $penggunaSaatIni,
        private readonly AmbilRingkasanNotifikasi $ambilRingkasanNotifikasi,
    ) {
    }

    public function __invoke(): RingkasanNotifikasi
    {
        if ($this->hasil === null) {
            $id = $this->penggunaSaatIni->ambil()?->ambilId();
            $this->hasil = $id === null ? new RingkasanNotifikasi(0, 0) : $this->ambilRingkasanNotifikasi->jalankan($id);
        }

        return $this->hasil;
    }
}
