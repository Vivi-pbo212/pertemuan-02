<?php

declare(strict_types=1);

require_once __DIR__ . '/Mahasiswa.php';
require_once __DIR__ . '/Produk.php';

$mahasiswaList = [
    new Mahasiswa('24.24.032569', 'Novy Astoty', 'Pendidikan Teknologi Informasi', 3.80),
    new Mahasiswa('24.24.032570', 'Rina Kartika', 'Pendidikan Teknologi Informasi', 3.20),
    new Mahasiswa('24.24.032571', 'Dedi Pratama', 'Pendidikan Teknologi Informasi', 2.90),
];

echo "=== Data Mahasiswa ===\n";
foreach ($mahasiswaList as $mhs) {
    echo $mhs->info() . " | Predikat: " . $mhs->predikat() . "\n";
}

echo "\n=== Data Produk ===\n";
$produkList = [
    new Produk('Buku Pemrograman PHP', 5000, 3),
    new Produk('Mouse Wireless', 75000, 4),
    new Produk('Flashdisk 32GB', 60000, 2),
];

foreach ($produkList as $produk) {
    echo $produk->info() . "\n";
}
