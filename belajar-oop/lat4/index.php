<?php
include "Mahasiswa.php";
include "MahasiswaTransfer.php";
include "MataKuliah.php";

echo "<h1>Latihan 4 - Inheritance dan Polymorphism</h1>";
echo "<h2>Data Mahasiswa Transfer</h2>";
$daftarNilai = [3.5, 3.8, 3.2, 3.9, 3.7];
$mahasiswa_1 = new MahasiswaTransfer($daftarNilai);

$mahasiswa_1->setData('A11.2023.12345', 'Budi Santoso', 'Teknik Informatika', 'Laki-laki', 'Semarang');

$mahasiswa_1->setUmur(2000);

echo "<h3>Data Mahasiswa Transfer (getData dari child class):</h3>";
echo "<pre>";
print_r($mahasiswa_1->getData());
echo "</pre>";

