<?php
class Mahasiswa {
    private $nama = "rizki";
    private $nilai = 100;
    public function getNama() { return $this->nama; }
    public function getNilai() { return $this->nilai; }
}
$objek = new Mahasiswa();
echo "Nama : " . $objek->getNama();
echo "<br>";
echo "Nilai : " . $objek->getNilai();

