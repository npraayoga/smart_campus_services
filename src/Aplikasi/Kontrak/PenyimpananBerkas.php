<?php

declare(strict_types=1);

namespace Aplikasi\Kontrak;

use Aplikasi\Data\BerkasUnggahan;

interface PenyimpananBerkas
{
    /** Tipe MIME sebenarnya menurut isi berkas, bukan menurut klaim klien. */
    public function deteksiTipeMime(string $jalurSementara): string;

    /** Memindahkan berkas unggahan ke penyimpanan permanen. Mengembalikan jalur relatif. */
    public function simpan(BerkasUnggahan $berkas, string $tipeMime): string;

    public function hapus(string $jalurRelatif): void;

    public function jalurMutlak(string $jalurRelatif): string;
}
