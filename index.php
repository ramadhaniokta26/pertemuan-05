<?php

declare(strict_types=1);

require_once __DIR__ . '/Guru.php';
require_once __DIR__ . '/Staf.php';
require_once __DIR__ . '/Honorer.php';
require_once __DIR__ . '/Sekolah.php';

// Nama: Okta Ramadhani | NIM: 24.24.032095

$sekolah = new Sekolah('SDN 2 Ketapang');
$sekolah->tambahPegawai(new Guru('Okta Ramadhani', 4000000, 24));
$sekolah->tambahPegawai(new Staf('Budi', 3500000, 500000));
$sekolah->tambahPegawai(new Honorer('Sari', 25000, 80));

foreach ($sekolah->getDaftarPegawai() as $pegawai) {
    echo $pegawai->info() . "\n";
}

echo "Total Gaji Semua Pegawai: Rp" . number_format($sekolah->totalGaji(), 0, ',', '.') . "\n";

// ------------------------------------------------------------------
// CATATAN ERROR JIKA OVERRIDE METHOD FINAL info() PADA CLASS ANAK:
// ------------------------------------------------------------------
// class GuruNakalan extends Guru {
//     public function info(): string {
//         return 'Override info';
//     }
// }
// Pesan Error PHP:
// Fatal error: Cannot override final method Pegawai::info()
