<?php
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;
    private $jenisKelamin;
    private $alamat;
    private $umur;
    private $tahunLahir;

    function setData($nim, $nama, $programStudi, $jenisKelamin, $alamat)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
        $this->jenisKelamin = $jenisKelamin;
        $this->alamat = $alamat;
    }

    function setUmur($tahunLahir)
    {
        $this->tahunLahir = $tahunLahir;
        $tahunSekarang = date('Y');
        $this->umur = $tahunSekarang - $tahunLahir;
    }

    function getUmur()
    {
        return $this->umur;
    }

    function getData()
    {
        return [
            'nim' => $this->nim,
            'nama' => $this->nama,
            'programStudi' => $this->programStudi,
            'jenisKelamin' => $this->jenisKelamin,
            'alamat' => $this->alamat,
            'tahunLahir' => $this->tahunLahir,
            'umur' => $this->umur
        ];
    }
}
