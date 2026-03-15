<?php
include "Mahasiswa.php";
include "MataKuliah.php";

echo "<h1>Latihan 1 - Class dan Object</h1>";

echo "<h2>Data Mahasiswa</h2>";
$mahasiswa_1 = new Mahasiswa();
$mahasiswa_1->setData('A11.2023.12345', 'Budi Santoso', 'Teknik Informatika', 'Laki-laki', 'Semarang');
echo "<pre>";
print_r($mahasiswa_1->getData());
echo "</pre>";

echo "<h2>Data Mata Kuliah 1</h2>";
$matkul_1 = new MataKuliah();
$matkul_1->setData('PWL001', 'Pemrograman Web Lanjut', 3, 'Pak Andi');
echo "<pre>";
print_r($matkul_1->getData());
echo "</pre>";

echo "<h2>Data Mata Kuliah 2</h2>";
$matkul_2 = new MataKuliah();
$matkul_2->setData('AI001', 'Kecerdasan Buatan', 3, 'Pak Budi');
echo "<pre>";
print_r($matkul_2->getData());
echo "</pre>";
