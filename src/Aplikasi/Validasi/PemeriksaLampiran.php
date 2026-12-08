<?php

declare(strict_types=1);

namespace Aplikasi\Validasi;

use Aplikasi\Data\BerkasUnggahan;
use Aplikasi\Kontrak\PenyimpananBerkas;

/**
 * Aturan lampiran: PDF, JPG, atau PNG; maksimal 2 MB per berkas dan 3 berkas per pengajuan.
 * Jenis berkas ditentukan dari isinya, bukan dari nama atau klaim klien.
 */
final class PemeriksaLampiran
{
    public const MAKSIMAL_BERKAS = 3;
    public const MAKSIMAL_UKURAN = 2 * 1024 * 1024;

    private const TIPE_DIIZINKAN = ['application/pdf', 'image/jpeg', 'image/png'];

    public function __construct(private readonly PenyimpananBerkas $penyimpananBerkas)
    {
    }

    /**
     * @param list<BerkasUnggahan> $daftarBerkas
     * @return list<string> tipe MIME terdeteksi, searah dengan urutan berkas
     */
    public function periksa(PemeriksaIsian $pemeriksa, array $daftarBerkas): array
    {
        if (count($daftarBerkas) > self::MAKSIMAL_BERKAS) {
            $pemeriksa->tambahGalat('lampiran', 'Lampiran maksimal ' . self::MAKSIMAL_BERKAS . ' berkas.');

            return [];
        }

        $daftarTipe = [];
        foreach ($daftarBerkas as $berkas) {
            $tipe = $this->periksaSatu($pemeriksa, $berkas);
            if ($tipe === null) {
                return [];
            }
            $daftarTipe[] = $tipe;
        }

        return $daftarTipe;
    }

    private function periksaSatu(PemeriksaIsian $pemeriksa, BerkasUnggahan $berkas): ?string
    {
        if ($berkas->kodeGalat !== 0) {
            $terlaluBesar = in_array($berkas->kodeGalat, [1, 2], true);
            $pemeriksa->tambahGalat('lampiran', $terlaluBesar
                ? "Berkas \"{$berkas->namaAsli}\" terlalu besar. Maksimal 2 MB per berkas."
                : "Berkas \"{$berkas->namaAsli}\" gagal diunggah. Silakan coba lagi.");

            return null;
        }
        if ($berkas->ukuran > self::MAKSIMAL_UKURAN) {
            $pemeriksa->tambahGalat('lampiran', "Berkas \"{$berkas->namaAsli}\" terlalu besar. Maksimal 2 MB per berkas.");

            return null;
        }
        $tipe = $this->penyimpananBerkas->deteksiTipeMime($berkas->jalurSementara);
        if (!in_array($tipe, self::TIPE_DIIZINKAN, true)) {
            $pemeriksa->tambahGalat('lampiran', "Berkas \"{$berkas->namaAsli}\" bukan PDF, JPG, atau PNG.");

            return null;
        }

        return $tipe;
    }
}
