<?php

declare(strict_types=1);

namespace Domain\NilaiEnum;

enum PeranPengguna: string
{
    case ADMIN = 'admin';
    case DOSEN = 'dosen';
    case MAHASISWA = 'mahasiswa';
}
