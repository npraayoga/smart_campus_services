<?php

declare(strict_types=1);

namespace Aplikasi\Kontrak;

interface PengelolaSesi
{
    /** Membuat ulang id sesi lalu menyimpan id pengguna yang berhasil masuk. */
    public function masukkanPengguna(int $idPengguna): void;

    public function idPenggunaSaatIni(): ?int;

    public function hancurkan(): void;
}
