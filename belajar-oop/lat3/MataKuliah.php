<?php
class MataKuliah
{
    public $kodeMK;
    public $namaMK;
    public $sks;
    public $dosen;

    function setData($kodeMK, $namaMK, $sks, $dosen)
    {
        $this->kodeMK = $kodeMK;
        $this->namaMK = $namaMK;
        $this->sks = $sks;
        $this->dosen = $dosen;
    }

    function getData()
    {
        return [
            'kodeMK' => $this->kodeMK,
            'namaMK' => $this->namaMK,
            'sks' => $this->sks,
            'dosen' => $this->dosen
        ];
    }
}
