<?php

declare(strict_types=1);

namespace Aplikasi\Kontrak;

use Aplikasi\Data\DataBuktiPengajuan;
use Aplikasi\Data\DataLaporanRekap;

/** Port pembuat dokumen PDF; implementasinya (FPDF) berada di lapisan Infrastruktur. */
interface PenghasilPdf
{
    /** @return string isi berkas PDF */
    public function laporanRekap(DataLaporanRekap $data): string;

    /** @return string isi berkas PDF */
    public function buktiPengajuan(DataBuktiPengajuan $data): string;
}
