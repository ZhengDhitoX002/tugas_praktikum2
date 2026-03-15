<?php
class Mahasiswa
{
    protected $nim;
    protected $nama;
    protected $programStudi;
    protected $jenisKelamin;
    protected $alamat;
    protected $umur;
    protected $tahunLahir;
    protected $status; 

    function __construct()
    {
        $this->status = "Aktif";
    }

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
            'umur' => $this->umur,
            'status' => $this->status
        ];
    }
}
