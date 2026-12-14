<?php

declare(strict_types=1);

// Nama: Nia Monika Putri | NIM: 24.24.029898

require_once __DIR__ . '/Guru.php';
require_once __DIR__ . '/Staf.php';
require_once __DIR__ . '/Honorer.php';
require_once __DIR__ . '/Sekolah.php';

$sekolah = new Sekolah('SDN 2 Ketapang');

$sekolah->tambahPegawai(new Guru('Nia Monika Putri', 4000000, 24));
$sekolah->tambahPegawai(new Staf('Budi Santoso', 3500000, 500000));
$sekolah->tambahPegawai(new Honorer('Rina Wijaya', 25000, 80));

echo "=== DAFTAR GAJI PEGAWAI ({$sekolah->namaSekolah}) ===\n";
foreach ($sekolah->getDaftarPegawai() as $pegawai) {
    echo $pegawai->info() . "\n";
}

echo "\nTotal Gaji Seluruh Pegawai: Rp" . number_format($sekolah->totalGaji(), 0, ',', '.') . "\n";

/*
 * Catatan method final:
 * Method info() pada class Pegawai bersifat `final`, sehingga jika class turunan
 * mencoba meng-override info(), PHP akan menolak dengan Fatal error:
 * Cannot override final method Pegawai::info().
 */
