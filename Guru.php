<?php

declare(strict_types=1);

// Nama: Nia Monika Putri | NIM: 24.24.029898

require_once __DIR__ . '/Pegawai.php';

class Guru extends Pegawai
{
    public const float TARIF_PER_JAM = 50000.0;

    public function __construct(
        string $nama,
        float $gajiPokok,
        public int $jamMengajar,
    ) {
        parent::__construct($nama, $gajiPokok);
    }

    public function hitungGaji(): float
    {
        return parent::hitungGaji() + ($this->jamMengajar * self::TARIF_PER_JAM);
    }
}
