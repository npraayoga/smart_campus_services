<?php

declare(strict_types=1);

namespace Infrastruktur\Berkas;

use Aplikasi\Data\BerkasUnggahan;
use Aplikasi\Kontrak\PenyimpananBerkas;
use RuntimeException;

/**
 * Menyimpan lampiran di folder penyimpanan/unggahan (di luar publik/) dengan nama acak.
 * Ekstensi ditentukan dari tipe MIME terverifikasi, bukan dari nama berkas pengguna.
 */
final class PenyimpananBerkasLokal implements PenyimpananBerkas
{
    private const EKSTENSI = ['application/pdf' => 'pdf', 'image/jpeg' => 'jpg', 'image/png' => 'png'];

    public function __construct(private readonly string $folderDasar)
    {
    }

    public function deteksiTipeMime(string $jalurSementara): string
    {
        $tipe = finfo_open(FILEINFO_MIME_TYPE);
        $hasil = $tipe !== false ? finfo_file($tipe, $jalurSementara) : false;

        return $hasil === false ? 'application/octet-stream' : $hasil;
    }

    public function simpan(BerkasUnggahan $berkas, string $tipeMime): string
    {
        $subfolder = date('Y/m');
        $folderTujuan = $this->folderDasar . '/' . $subfolder;
        if (!is_dir($folderTujuan) && !mkdir($folderTujuan, 0755, true) && !is_dir($folderTujuan)) {
            throw new RuntimeException('Folder penyimpanan lampiran tidak dapat dibuat.');
        }

        $jalurRelatif = $subfolder . '/' . bin2hex(random_bytes(16)) . '.' . (self::EKSTENSI[$tipeMime] ?? 'bin');
        if (!is_uploaded_file($berkas->jalurSementara) || !move_uploaded_file($berkas->jalurSementara, $this->folderDasar . '/' . $jalurRelatif)) {
            throw new RuntimeException('Berkas lampiran gagal disimpan.');
        }

        return $jalurRelatif;
    }

    public function hapus(string $jalurRelatif): void
    {
        $jalur = $this->jalurMutlak($jalurRelatif);
        if (is_file($jalur)) {
            unlink($jalur);
        }
    }

    public function jalurMutlak(string $jalurRelatif): string
    {
        // Mencegah jalur keluar dari folder unggahan (../).
        if (str_contains($jalurRelatif, '..')) {
            throw new RuntimeException('Jalur berkas tidak valid.');
        }

        return $this->folderDasar . '/' . ltrim($jalurRelatif, '/');
    }
}
