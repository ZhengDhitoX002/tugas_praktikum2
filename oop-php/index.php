<?php
include "Mahasiswa.php";

$nim_TI = 'A11.2015.11223';
$nama_TI = 'Dhito';
$prodi_TI = 'Teknik Informatika';

$nim_SI = 'A12.2019.22331';
$nama_SI = 'YogiAmbak';
$prodi_SI = 'Teknik Hukum';

$nim_Baru = 'A11.2024.15669';
$nama_Baru = 'FajarQing';
$prodi_Baru = 'Sastra Mesin';

echo "<h2>Data Mahasiswa TI</h2>";
$mahasiswaTI = new Mahasiswa();
$mahasiswaTI->setData($nim_TI, $nama_TI, $prodi_TI);
echo "<pre>";
print_r($mahasiswaTI->getData());
echo "</pre>";

echo "<h2>Data Mahasiswa SI</h2>";
$mahasiswaSI = new Mahasiswa();
$mahasiswaSI->setData($nim_SI, $nama_SI, $prodi_SI);
echo "<pre>";
print_r($mahasiswaSI->getData());
echo "</pre>";

echo "<h2>Data Mahasiswa Baru</h2>";
$mahasiswaBaru = new Mahasiswa();
$mahasiswaBaru->setData($nim_Baru, $nama_Baru, $prodi_Baru);
echo "<pre>";
print_r($mahasiswaBaru->getData());
echo "</pre>";
