<?php
class MahasiswaTransfer extends Mahasiswa
{
    private $daftarNilai;
    private $ipk;

    function __construct($daftarNilai)
    {
        $this->status = "Tidak Aktif";
        
        $this->daftarNilai = $daftarNilai;
        
        $this->getIPK();
    }

    function getIPK()
    {
        $totalNilai = 0;
        $jumlahMatkul = count($this->daftarNilai);
        
        if ($jumlahMatkul > 0) {
            foreach ($this->daftarNilai as $nilai) {
                $totalNilai += $nilai;
            }
            $this->ipk = $totalNilai / $jumlahMatkul;
        } else {
            $this->ipk = 0;
        }
        
        return $this->ipk;
    }

    function getData()
    {
        $dataParent = parent::getData();
        $dataChild = [
            'daftarNilai' => $this->daftarNilai,
            'ipk' => $this->ipk
        ];
        
        return array_merge($dataParent, $dataChild);
    }
}
