<?php
include "Mahasiswa.php";
include "MataKuliah.php";

echo "<h1>Latihan 2 - Access Modifier</h1>";
echo "<h2>Data Mahasiswa</h2>";
$mahasiswa_1 = new Mahasiswa();
$mahasiswa_1->setData('A11.2023.12345', 'Budi Santoso', 'Teknik Informatika', 'Laki-laki', 'Semarang');

echo "<h3>Akses Langsung Property:</h3>";
echo "Nama (public): " . $mahasiswa_1->nama . "<br>";

echo "NIM (private): ";
try {
    echo $mahasiswa_1->nim;
} catch (Error $e) {
    echo "<span style='color:red;'>Error: " . $e->getMessage() . "</span>";
}

echo "<h3>Data Lengkap via getData():</h3>";
echo "<pre>";
print_r($mahasiswa_1->getData());
echo "</pre>";

