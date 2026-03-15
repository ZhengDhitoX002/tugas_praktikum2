<?php
class Mahasiswa
{
    private $nim;
    public $nama;
    public $programStudi;
    public $jenisKelamin;
    public $alamat;

    function setData($nim, $nama, $programStudi, $jenisKelamin, $alamat)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
        $this->jenisKelamin = $jenisKelamin;
        $this->alamat = $alamat;
    }

    function getData()
    {
        return [
            'nim' => $this->nim,
            'nama' => $this->nama,
            'programStudi' => $this->programStudi,
            'jenisKelamin' => $this->jenisKelamin,
            'alamat' => $this->alamat
        ];
    }
}
