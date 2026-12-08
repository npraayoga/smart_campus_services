<?php

declare(strict_types=1);

namespace Domain\Pengecualian;

use RuntimeException;

/** Satu atau lebih isian gagal divalidasi. Galat dikelompokkan per nama isian. */
final class DataTidakValid extends RuntimeException
{
    /** @param array<string, string> $galat */
    public function __construct(private readonly array $galat)
    {
        parent::__construct('Data yang dikirim belum valid.');
    }

    /** @return array<string, string> */
    public function ambilGalat(): array
    {
        return $this->galat;
    }
}
