<?php

declare(strict_types=1);

// Nama: Nia Monika Putri | NIM: 24.24.029898

class Pegawai
{
    public function __construct(
        public string $nama,
        public float $gajiPokok,
    ) {
    }

    public function hitungGaji(): float
    {
        return $this->gajiPokok;
    }

    final public function info(): string
    {
        $gaji = number_format($this->hitungGaji(), 0, ',', '.');

        return "Pegawai: {$this->nama} | Gaji: Rp{$gaji}";
    }
}
