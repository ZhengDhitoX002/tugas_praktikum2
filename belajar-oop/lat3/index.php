<?php
include "Mahasiswa.php";
include "MataKuliah.php";

echo "<h1>Latihan 3 - Encapsulation</h1>";
echo "<h2>Data Mahasiswa dengan Umur (Encapsulation)</h2>";
$mahasiswa_1 = new Mahasiswa();
$mahasiswa_1->setData('A11.2023.12345', 'Budi Santoso', 'Teknik Informatika', 'Laki-laki', 'Semarang');

$mahasiswa_1->setUmur(2000);

echo "<h3>Data Mahasiswa:</h3>";
echo "<pre>";
print_r($mahasiswa_1->getData());
echo "</pre>";

